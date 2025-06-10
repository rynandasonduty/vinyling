<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'total_amount',
        'shipping_address',
        'phone',
        'notes',
        'shipped_at',
        'delivered_at'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    // Auto generate order number
    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . date('Ymd') . '-' . str_pad(static::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    // Relationship dengan User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan OrderItems
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relationship dengan Vinyl melalui OrderItems
    public function vinyls(): BelongsToMany
    {
        return $this->belongsToMany(Vinyl::class, 'order_items', 'order_id', 'vinylID')
                    ->withPivot('quantity', 'price_at_time')
                    ->withTimestamps();
    }

    // Scope untuk filter berdasarkan status
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Scope untuk order hari ini
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Method untuk menghitung total items
    public function getTotalItemsAttribute()
    {
        return $this->orderItems->sum('quantity');
    }

    // Method untuk format total amount
    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    // Method untuk update status
    public function updateStatus($status)
    {
        $this->status = $status;
        
        if ($status === 'shipped') {
            $this->shipped_at = now();
        } elseif ($status === 'delivered') {
            $this->delivered_at = now();
        }
        
        $this->save();
    }

    // Method untuk check apakah bisa dicancel
    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'processing']);
    }
}