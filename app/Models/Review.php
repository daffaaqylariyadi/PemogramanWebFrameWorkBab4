<?php
// app/Models/Review.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'product_id', 'rating', 'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scope untuk kategori sentimen (dipakai di Challenge 3)
    public function scopePositive($query)
    {
        return $query->whereBetween('rating', [4, 5]);
    }

    public function scopeNeutral($query)
    {
        return $query->where('rating', 3);
    }

    public function scopeNegative($query)
    {
        return $query->whereBetween('rating', [1, 2]);
    }
}
