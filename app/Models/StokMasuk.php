<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokMasuk extends Model {
    protected $table = 'stok_masuk';
    protected $fillable = [
        'nomor_transaksi', 'barang_id', 'supplier_id', 'user_id',
        'jumlah', 'harga_satuan', 'total_harga', 'tanggal', 'no_faktur', 'keterangan'
    ];
    protected $casts = [
        'jumlah' => 'decimal:2',
        'harga_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'tanggal' => 'date',
    ];

    public function barang(): BelongsTo { return $this->belongsTo(Barang::class); }
    public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public static function generateNomor(): string {
        $today = now()->format('Ymd');
        $count = static::whereDate('created_at', today())->count() + 1;
        return 'SM-' . $today . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }
}
