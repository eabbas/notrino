<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'city_id',
        'address',
        'postal_code',
        'is_default',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function city()
    // {
    //     return $this->belongsTo(province_cities::class, 'city_id');
    // }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
