<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'buyer_id', 'offered_price', 'status', 'parent_offer_id', 'is_read', 'offered_by',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function parentOffer()
    {
        return $this->belongsTo(Offer::class, 'parent_offer_id');
    }

    public function childOffer()
    {
        return $this->hasOne(Offer::class, 'parent_offer_id');
    }

    /**
     * Apakah user yang diberikan berhak merespons (accept/reject/counter) offer ini sekarang.
     * offered_by = 'buyer' -> giliran seller merespons.
     * offered_by = 'seller' -> giliran buyer merespons.
     */
    public function isRespondableBy(User $user): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        $isSeller = $user->id === $this->product->user_id;
        $isBuyer  = $user->id === $this->buyer_id;

        return $this->offered_by === 'buyer' ? $isSeller : $isBuyer;
    }
}