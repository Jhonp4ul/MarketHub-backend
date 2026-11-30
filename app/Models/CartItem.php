<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_profile_id',
        'product_id',
        'quantity',
    ];

    public function user()
    {
        return $this->belongsTo(UserProfile::class, 'user_profile_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}