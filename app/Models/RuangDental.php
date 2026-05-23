<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RuangDental extends Model {
    protected $table = 'ruang_dental';
    protected $fillable = ['kode', 'nama', 'cabang_id', 'deskripsi', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function cabang(): BelongsTo {
        return $this->belongsTo(Cabang::class);
    }

    public function barang(): HasMany {
        return $this->hasMany(Barang::class);
    }

    public static function generateKode(): string {
        $maxNum = static::selectRaw('MAX(CAST(SUBSTRING(kode, 5) AS UNSIGNED)) as max_num')
            ->value('max_num') ?? 0;
        return 'RDN-' . str_pad((int)$maxNum + 1, 3, '0', STR_PAD_LEFT);
    }
}
