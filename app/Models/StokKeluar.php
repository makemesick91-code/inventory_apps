<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokKeluar extends Model {
    protected $table = 'stok_keluar';
    protected $fillable = [
        'nomor_transaksi', 'barang_id', 'user_id',
        'jumlah', 'tanggal', 'tujuan', 'keterangan'
    ];
    protected $casts = [
        'jumlah' => 'decimal:2',
        'tanggal' => 'date',
    ];

    public function barang(): BelongsTo { return $this->belongsTo(Barang::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public static function generateNomor(): string {
        $today = now()->format('Ymd');
        $count = static::whereDate('created_at', today())->count() + 1;
        return 'SK-' . $today . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }
}
