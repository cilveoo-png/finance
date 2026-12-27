<?php
namespace App\Http\Controllers;
use App\Models\Account;
use App\Services\DemoData;
use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function index(Request $r) {
        $accounts = $r->user()->accounts()->with(['transactions' => fn ($q) => $q->latest('date')->latest('id')])->get();
        $all = $accounts->flatMap->transactions->sortByDesc('date')->values();
        return [
            'accounts' => $accounts->map(fn ($a) => [
                ...$a->only('id', 'name', 'slug', 'bank', 'balance'),
                'recent' => $a->transactions->take(5)->values(),
            ]),
            'total' => ['balance' => $accounts->sum('balance'), 'recent' => $all->take(5)->values()],
            'monthly' => $all->groupBy(fn ($t) => $t->date->format('Y-m'))->sortKeys()
                ->map(fn ($g, $month) => [
                    'month' => $month,
                    'income' => round($g->where('amount', '>', 0)->sum('amount'), 2),
                    'expense' => round(-$g->where('amount', '<', 0)->sum('amount'), 2),
                ])->values(),
            'categories' => $all->where('amount', '<', 0)->groupBy('category')
                ->map(fn ($g, $name) => ['name' => $name, 'value' => round(-$g->sum('amount'), 2)])->values(),
            'layout' => $r->user()->layout?->layout ?? [],
        ];
    }
    public function account(Request $r, Account $account) {
        abort_unless($account->user_id === $r->user()->id, 404);
        return $account->load(['transactions' => fn ($q) => $q->latest('date')]);
    }
    public function generate(Request $r, DemoData $demo) {
        $r->user()->accounts->each(fn ($a) => $demo->fill($a));
        return response()->noContent();
    }
    public function saveLayout(Request $r) {
        $data = $r->validate([
            'layout' => 'required|array|max:50',
            'layout.*.i' => 'required|string|max:40',
            'layout.*.x' => 'required|integer|between:0,11',
            'layout.*.y' => 'required|integer|min:0',
            'layout.*.w' => 'required|integer|between:1,12',
            'layout.*.h' => 'required|integer|between:1,20',
        ]);
        $r->user()->layout()->updateOrCreate([], ['layout' => $data['layout']]);
        return ['saved' => true];
    }
}
