<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DashboardLayout extends Model {
    protected $fillable = ['layout'];
    protected $casts = ['layout' => 'array'];
}
