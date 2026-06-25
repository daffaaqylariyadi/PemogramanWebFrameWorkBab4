<?php
// app/Models/Coupon.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'discount_type', 'discount_value',
        'min_order', 'expires_at', 'usage_limit', 'used_count',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_order'       => 'decimal:2',
        'expires_at'      => 'datetime',
    ];

    // Scope: kupon masih aktif (belum expired & belum mencapai limit)
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit');
            });
    }

    // Scope: kupon sudah kadaluarsa (lewat tanggal ATAU limit habis)
    public function scopeExpired($query)
    {
        return $query->where(function ($q) {
            $q->where('expires_at', '<', now())
              ->orWhere(function ($q2) {
                  $q2->whereNotNull('usage_limit')->whereColumn('used_count', '>=', 'usage_limit');
              });
        });
    }
}
