<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['distributor_id', 'branch_id', 'amount'];

    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
