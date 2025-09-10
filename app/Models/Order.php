<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'session_id',
        'email',
        'first_name',
        'last_name',
        'address',
        'address2',
        'city',
        'state',
        'postcode',
        'phone',
        'tracking_number', // Added
        'note',            // Added
        'payment_method',
        'subtotal',
        'total',
        'status',
    ];

    /**
     * Get the order items for the order.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}