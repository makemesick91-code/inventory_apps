<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model {
    use SoftDeletes;

    protected $table = 'barang';
    protected $fillable = [
        'kode', 'barcode', 'nama', 'kategori_id', 'satuan_id', 'supplier_id', 'ruang_dental_id',
        'deskripsi', 'foto', 'stok', 'stok_minimum', 'harga_beli', 'harga_jual',
        'lokasi_rak', 'tanggal_kadaluarsa', 'is_active'
    ];
    protected $casts = [
        'stok' => 'decimal:2',
        'stok_minimum' => 'decimal:2',
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'tanggal_kadaluarsa' => 'date',
        'is_active' => 'boolean',
    ];

    public function kategori(): BelongsTo { return $this->belongsTo(KategoriBarang::class, 'kategori_id'); }
    public function satuan(): BelongsTo { return $this->belongsTo(Satuan::class); }
    public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
    public function ruangDental(): BelongsTo { return $this->belongsTo(RuangDental::class); }
    public function stokMasuk(): HasMany { return $this->hasMany(StokMasuk::class); }
    public function stokKeluar(): HasMany { return $this->hasMany(StokKeluar::class); }
    public function mutasiStok(): HasMany { return $this->hasMany(MutasiStok::class); }

    public function isStokMenipis(): bool { return $this->stok <= $this->stok_minimum; }
    public function isStokHabis(): bool { return $this->stok <= 0; }

    public static function generateKode(): string {
        $maxNum = static::withTrashed()
            ->selectRaw('MAX(CAST(SUBSTRING(kode, 5) AS UNSIGNED)) as max_num')
            ->value('max_num') ?? 0;
        return 'BRG-' . str_pad((int)$maxNum + 1, 4, '0', STR_PAD_LEFT);
    }
}
