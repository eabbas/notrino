<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{
    protected $fillable = [
        'title',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function oldStatusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class, 'from_status_id');
    }

    public function newStatusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class, 'to_status_id');
    }
}
