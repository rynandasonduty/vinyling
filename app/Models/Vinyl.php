<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vinyl extends Model
{
    protected $table = 'vinyl';

    /**
     * The attributes that are mass assignable.
     * Ini adalah daftar kolom yang diizinkan untuk diisi secara massal.
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'artist',
        'genre',
        'description',
        'releaseYear',
        'price',
        'stockQuantity',
        'coverImage',
        'trackList',
        'label',
    ];
    public function reviews()
{
    return $this->hasMany(Review::class);
}
}
