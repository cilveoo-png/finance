<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Account extends Model {
    protected $fillable = ['name', 'slug', 'bank', 'balance'];
    protected $casts = ['balance' => 'float'];
    public function transactions() { return $this->hasMany(Transaction::class); }
    public function getRouteKeyName(): string { return 'slug'; }
}
