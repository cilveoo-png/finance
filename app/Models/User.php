<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    protected $fillable = ['name', 'email', 'password']; // is_admin нельзя задать из запроса
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'is_admin' => 'boolean'];
    public function accounts() { return $this->hasMany(Account::class); }
    public function layout() { return $this->hasOne(DashboardLayout::class); }
}
