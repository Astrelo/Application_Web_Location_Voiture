<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Review;
use App\Models\Favorite;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand', 'model', 'year', 'transmission', 'fuel', 'seats',
        'price_per_day', 'deposit', 'description', 'image', 'available',
        'horsepower', 'category', 'acceleration', 'drive_type', 'featured',
    ];

    protected $appends = [
        'full_name',
        'average_rating',
        'is_favorited'
    ];

    protected $casts = [
        'available'     => 'boolean',
        'featured'      => 'boolean',
        'price_per_day' => 'decimal:2',
        'deposit'       => 'decimal:2',
        'acceleration'  => 'decimal:1',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->brand} {$this->model}";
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

    public function getAverageRatingAttribute(): float
    {
        return round(
            $this->reviews()
                ->where('approved', true)
                ->avg('rating') ?? 0,
            1
        );
    }

    public function getIsFavoritedAttribute(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        return $this->favorites()
            ->where('user_id', auth()->id())
            ->exists();
    }

    public function scopeAvailable($query)
    {
        return $query->where('available', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeShowcase($query)
    {
        return $query->where('category', 'sport')
                     ->orderByDesc('horsepower');
    }
}