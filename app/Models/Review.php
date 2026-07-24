<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Review extends Model {
    protected $fillable = ['user_id','car_id','rental_id','rating','comment','approved'];

    public function user()   { return $this->belongsTo(User::class); }
    public function car()    { return $this->belongsTo(Car::class); }
    public function rental() { return $this->belongsTo(Rental::class); }
}