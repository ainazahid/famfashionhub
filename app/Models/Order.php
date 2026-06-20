<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'country',
        'total_amount',
        'commission_rate',
        'commission_amount',
        'vendor_payout',
        'payment_method',
        'payment_status',
        'status',
        'notes',
        'tracking_number',
        'tracking_company',
        'estimated_delivery',
        'delivered_at',
        'safepay_token',
        'payout_status',
        'payout_released_at',
    ];

    protected $casts = [
        'estimated_delivery' => 'datetime',
        'delivered_at'       => 'datetime',
        'payout_released_at' => 'datetime',
        'total_amount'       => 'decimal:2',
        'commission_rate'    => 'decimal:2',
        'commission_amount'  => 'decimal:2',
        'vendor_payout'      => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
