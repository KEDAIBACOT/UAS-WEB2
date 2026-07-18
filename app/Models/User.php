<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_admin', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class, 'buyer_id');
    }

    public function sentMessages()
    {
    return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
    return $this->hasMany(Message::class, 'receiver_id');
    }

    public function reviewsGiven()
    {
    return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function reviewsReceived()
    {
    return $this->hasMany(Review::class, 'reviewee_id');
    }

    public function averageRating()
    {
    return $this->reviewsReceived()->avg('rating');
    }

    public function reviewsCount()
    {
    return $this->reviewsReceived()->count();
    }

    public function unreadOffersCount()
    {
    return \App\Models\Offer::whereHas('product', function ($query) {
            $query->where('user_id', $this->id);
        })
        ->where('status', 'pending')
        ->where('is_read', false)
        ->count();
    }

    public function unreadMessagesCount()
    {
    return $this->receivedMessages()->where('is_read', false)->count();
    }

    public function avatarUrl()
    {
    return $this->avatar
        ? asset('storage/' . $this->avatar)
        : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=4f46e5&color=fff';
    }
}
