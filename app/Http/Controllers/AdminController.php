<?php
namespace App\Http\Controllers;
use App\Models\{Account, Transaction, User};
use Illuminate\Http\Request;

class AdminController extends Controller {
    public function index() {
        return [
            'stats' => ['users' => User::count(), 'accounts' => Account::count(), 'transactions' => Transaction::count()],
            'users' => User::withCount('accounts')->orderBy('id')->get(),
        ];
    }
    public function toggle(Request $r, User $user) {
        abort_if($user->is($r->user()), 422, 'Нельзя изменить свою роль');
        $user->is_admin = !$user->is_admin;
        $user->save();
        return $user;
    }
    public function destroy(Request $r, User $user) {
        abort_if($user->is($r->user()), 422, 'Нельзя удалить себя');
        $user->delete();
        return response()->noContent();
    }
}
