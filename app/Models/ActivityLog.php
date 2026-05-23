<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model {
    protected $table = 'activity_logs';
    protected $fillable = [
        'user_id', 'aksi', 'model', 'model_id',
        'data_lama', 'data_baru', 'ip_address', 'user_agent'
    ];
    protected $casts = ['data_lama' => 'array', 'data_baru' => 'array'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public static function catat(string $aksi, ?Model $model = null, array $dataLama = [], array $dataBaru = []): void {
        static::create([
            'user_id' => auth()->id(),
            'aksi' => $aksi,
            'model' => $model ? class_basename($model) : null,
            'model_id' => $model?->id,
            'data_lama' => $dataLama ?: null,
            'data_baru' => $dataBaru ?: null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
