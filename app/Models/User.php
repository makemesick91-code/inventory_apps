<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    protected $fillable = ['role_id', 'name', 'email', 'password', 'telepon', 'foto', 'is_active'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean'];
    }

    public function role(): BelongsTo { return $this->belongsTo(Role::class); }
    public function stokMasuk(): HasMany { return $this->hasMany(StokMasuk::class); }
    public function stokKeluar(): HasMany { return $this->hasMany(StokKeluar::class); }
    public function mutasiStok(): HasMany { return $this->hasMany(MutasiStok::class); }
    public function activityLogs(): HasMany { return $this->hasMany(ActivityLog::class); }

    public function isSuperAdmin(): bool { return $this->role?->slug === 'super-admin'; }
    public function isAdminGudang(): bool { return $this->role?->slug === 'admin-gudang'; }
    public function isStaffKlinik(): bool { return $this->role?->slug === 'staff-klinik'; }
    public function hasRole(string $slug): bool { return $this->role?->slug === $slug; }
    public function hasAnyRole(array $slugs): bool { return in_array($this->role?->slug, $slugs); }
}
