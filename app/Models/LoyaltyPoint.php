<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LoyaltyPoint extends Model {
    protected $fillable = ['user_id','points','reason','rental_id'];
    public function user()   { return $this->belongsTo(User::class); }
    public function rental() { return $this->belongsTo(Rental::class); }
}