<?php
namespace App\Services;
use App\Models\{Account, User};
use Illuminate\Support\Str;

class DemoData {
    private array $banks = ['СберБанк' => 'Зарплатный', 'Россельхоз' => 'Корпоративный', 'Альфа-Банк' => 'Резервный'];
    private array $expenses = ['Продукты', 'Аренда', 'Транспорт', 'Связь', 'Налоги'];

    public function createFor(User $user): void {
        foreach ($this->banks as $bank => $name) {
            $account = $user->accounts()->create([
                'name' => $name, 'bank' => $bank, 'balance' => random_int(2000, 9000),
                'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            ]);
            for ($m = 5; $m >= 0; $m--) $this->fill($account, $m, 10);
        }
    }

    public function fill(Account $account, int $monthsAgo = 0, int $count = 3): void {
        $start = now()->subMonthsNoOverflow($monthsAgo)->startOfMonth();
        $lastDay = $monthsAgo ? $start->daysInMonth : now()->day;
        for ($i = 0; $i < $count; $i++) {
            $income = random_int(1, 100) <= 25;
            $amount = $income ? random_int(800, 2500) : -random_int(30, 600);
            $account->transactions()->create([
                'category' => $income ? 'Поступление' : $this->expenses[array_rand($this->expenses)],
                'amount' => $amount,
                'date' => $start->copy()->addDays(random_int(0, $lastDay - 1)),
            ]);
            $account->increment('balance', $amount);
        }
    }
}
