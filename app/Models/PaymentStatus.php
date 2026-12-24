<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentStatus extends Model
{
    protected $fillable = [
        'title',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
