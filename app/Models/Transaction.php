<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model {
    protected $fillable = ['category', 'amount', 'date'];
    protected $casts = ['amount' => 'float', 'date' => 'date:Y-m-d'];
}
