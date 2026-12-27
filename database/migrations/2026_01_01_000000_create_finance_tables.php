<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        Schema::create('accounts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('bank');
            $t->decimal('balance', 14, 2)->default(0);
            $t->timestamps();
        });
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('account_id')->constrained()->cascadeOnDelete();
            $t->string('category');
            $t->decimal('amount', 14, 2); // >0 доход, <0 расход
            $t->date('date')->index();
            $t->timestamps();
        });
        Schema::create('dashboard_layouts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->json('layout');
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('dashboard_layouts');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('accounts');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
