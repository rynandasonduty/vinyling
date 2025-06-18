<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['user_id', 'vinyl_id', 'rating', 'comment'];

    // Relasi: Sebuah review dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Sebuah review dimiliki oleh satu Vinyl
    public function vinyl()
    {
        return $this->belongsTo(Vinyl::class);
    }
}

