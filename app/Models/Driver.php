<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model {
    protected $fillable = ['name','phone','photo','rate_per_day','rating','available'];
    public function rentals() { return $this->hasMany(Rental::class); }
}