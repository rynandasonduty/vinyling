<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id'
    ];

    // Relationship dengan User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan Vinyl (many-to-many)
    public function vinyls(): BelongsToMany
    {
        return $this->belongsToMany(Vinyl::class, 'cart_vinyl', 'cart_id', 'vinylID')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    // Method untuk menghitung total items di cart
    public function getTotalItemsAttribute()
    {
        return $this->vinyls->sum('pivot.quantity');
    }

    // Method untuk menghitung total harga
    public function getTotalPriceAttribute()
    {
        return $this->vinyls->sum(function ($vinyl) {
            return $vinyl->price * $vinyl->pivot->quantity;
        });
    }

    // Method untuk add item ke cart
    public function addItem($vinylId, $quantity = 1)
    {
        $existing = $this->vinyls()->where('vinylID', $vinylId)->first();
        
        if ($existing) {
            // Update quantity jika item sudah ada
            $newQuantity = $existing->pivot->quantity + $quantity;
            $this->vinyls()->updateExistingPivot($vinylId, ['quantity' => $newQuantity]);
        } else {
            // Tambah item baru
            $this->vinyls()->attach($vinylId, ['quantity' => $quantity]);
        }
    }

    // Method untuk update quantity
    public function updateQuantity($vinylId, $quantity)
    {
        if ($quantity <= 0) {
            $this->vinyls()->detach($vinylId);
        } else {
            $this->vinyls()->updateExistingPivot($vinylId, ['quantity' => $quantity]);
        }
    }

    // Method untuk remove item
    public function removeItem($vinylId)
    {
        $this->vinyls()->detach($vinylId);
    }

    // Method untuk clear cart
    public function clear()
    {
        $this->vinyls()->detach();
    }
}