<?php
namespace Database\Seeders;
use App\Models\User;
use App\Services\DemoData;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(DemoData $demo): void {
        foreach ([['admin@example.com', true], ['user@example.com', false]] as [$email, $admin]) {
            $user = User::create(['name' => strtok($email, '@'), 'email' => $email, 'password' => 'password123']);
            $user->is_admin = $admin;
            $user->save();
            $demo->createFor($user);
        }
    }
}
