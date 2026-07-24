<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model {
    protected $fillable = ['user_id','action','model','model_id','old_values','new_values','ip_address'];
    protected $casts = ['old_values' => 'array', 'new_values' => 'array'];
    public function user() { return $this->belongsTo(User::class); }

    public static function log(string $action, $model = null, $old = null, $new = null): void {
        static::create([
            'user_id'    => auth()->id(),
            'action'     => $action,
            'model'      => $model ? class_basename($model) : null,
            'model_id'   => $model?->id,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
        ]);
    }
}