<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Favorite;
use App\Models\LoyaltyPoint;
use App\Models\ChatMessage;
use App\Models\Review;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'loyalty_level',
        'total_points',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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

    protected $appends = [
        'loyalty_level_label',
    ];

    // =========================
    // Relations
    // =========================

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function drivingLicense()
    {
        return $this->hasOne(DrivingLicense::class);
    }

    public function paymentMethods()
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function notificationsPref()
    {
        return $this->hasOne(NotificationPreference::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function loyaltyPoints()
    {
        return $this->hasMany(LoyaltyPoint::class);
    }

    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    // =========================
    // Accessors
    // =========================

    public function getLoyaltyLevelLabelAttribute(): string
    {
        return match ($this->loyalty_level) {
            'silver'   => '🥈 Silver',
            'gold'     => '🥇 Gold',
            'platinum' => '💎 Platinum',
            default    => '🥉 Bronze',
        };
    }

    // =========================
    // Methods
    // =========================

    public function updateLoyaltyLevel(): void
    {
        $total = $this->total_points;

        $level = match (true) {
            $total >= 5000 => 'platinum',
            $total >= 2000 => 'gold',
            $total >= 500  => 'silver',
            default        => 'bronze',
        };

        $this->update([
            'loyalty_level' => $level
        ]);
    }
}