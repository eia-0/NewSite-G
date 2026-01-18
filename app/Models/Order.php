<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'date', 'time', 'status_id', 'quantity', 'total', 'payment', 'user_id'
    ];

    protected $casts = [
        'date' => 'date',
        'total' => 'decimal:2'
    ];

    public function furniture()
    {
        return $this->belongsTo(FurniturePrice::class, 'status_id');
    }


    protected static function boot()
    {
        parent::boot();

        static::saving(function ($order) {
            if ($order->furniture && $order->quantity) {
                $order->total = $order->furniture->price * $order->quantity;
            }
        });
    }
}