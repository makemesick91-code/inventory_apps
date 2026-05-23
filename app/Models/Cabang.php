<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabang extends Model {
    protected $table = 'cabang';
    protected $fillable = ['kode', 'nama', 'alamat', 'telepon', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function ruangDental(): HasMany {
        return $this->hasMany(RuangDental::class);
    }

    public static function generateKode(): string {
        $maxNum = static::selectRaw('MAX(CAST(SUBSTRING(kode, 5) AS UNSIGNED)) as max_num')
            ->value('max_num') ?? 0;
        return 'CAB-' . str_pad((int)$maxNum + 1, 3, '0', STR_PAD_LEFT);
    }
}
