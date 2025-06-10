<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'vinylID',
        'quantity',
        'price_at_time'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price_at_time' => 'decimal:2',
    ];

    // Relationship dengan Order
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Relationship dengan Vinyl
    public function vinyl(): BelongsTo
    {
        return $this->belongsTo(Vinyl::class, 'vinylID', 'vinylID');
    }

    // Method untuk menghitung subtotal
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price_at_time;
    }

    // Method untuk format subtotal
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }
}