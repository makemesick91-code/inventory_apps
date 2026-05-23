<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model {
    protected $fillable = ['name', 'slug', 'description'];

    public function users(): HasMany {
        return $this->hasMany(User::class);
    }

    public function isSuperAdmin(): bool { return $this->slug === 'super-admin'; }
    public function isAdminGudang(): bool { return $this->slug === 'admin-gudang'; }
    public function isStaffKlinik(): bool { return $this->slug === 'staff-klinik'; }
}
