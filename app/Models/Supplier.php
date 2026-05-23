<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model {
    protected $table = 'supplier';
    protected $fillable = ['kode', 'nama', 'kontak_person', 'telepon', 'email', 'alamat', 'is_active', 'keterangan'];
    protected $casts = ['is_active' => 'boolean'];

    public function barang(): HasMany { return $this->hasMany(Barang::class); }
    public function stokMasuk(): HasMany { return $this->hasMany(StokMasuk::class); }
}
