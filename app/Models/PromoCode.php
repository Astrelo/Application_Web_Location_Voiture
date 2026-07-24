<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model {
    protected $fillable = ['code','type','value','max_uses','used_count','expires_at','active'];
    protected $casts = ['expires_at' => 'date', 'active' => 'boolean'];

    public function isValid(): bool {
        if (!$this->active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if ($this->max_uses && $this->used_count >= $this->max_uses) return false;
        return true;
    }

    public function calculateDiscount(float $amount): float {
        if ($this->type === 'percentage') return $amount * ($this->value / 100);
        return min($this->value, $amount);
    }
}