<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'action',
        'details',
    ];

    /**
     * Get the order that owns the order log.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
