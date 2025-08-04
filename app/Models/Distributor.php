<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Distributor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email'];

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function bonuses()
    {
        return $this->hasMany(Bonus::class);
    }

    public function hasBonusForMonth($month = null)
    {
        $month = $month ?? now()->format('Y-m'); // Mặc định lấy tháng hiện tại (YYYY-MM)

        return $this->bonuses()
            ->where('month', $month)
            ->exists();
    }
}
