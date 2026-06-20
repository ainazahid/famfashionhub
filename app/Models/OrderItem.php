<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name', // Yeh line zaroori hai controller se data lene ke liye
        'quantity',
        'price',
        'total',
    ];

    // Order ke sath relationship
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Product ke sath relationship
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
