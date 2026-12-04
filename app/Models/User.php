<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = [
        'super_admin' => 'Super Admin',
        'kabid_program' => 'Kepala Bidang Program',
        'ketua_tim' => 'Ketua Tim Program',
        'produser' => 'Produser',
        'editor' => 'Editor',
        'operator_penayangan' => 'Operator Penayangan',
    ];

    public const NEWS_ROLES = [
        'super_admin' => 'Super Admin',
        'kepala_berita' => 'Kepala Unit Kerja Berita',
        'admin_redaksi' => 'Admin Redaksi',
        'admin_arsip' => 'Admin Arsip',
        'koordinator_liputan' => 'Koordinator Liputan',
        'reporter' => 'Reporter',
        'kamerawan' => 'Kamerawan',
        'editor_berita' => 'Editor Berita',
        'pengguna' => 'Pengguna',
    ];

    public const KMB_ROLES = [
        'super_admin' => 'Super Admin',
        'kabid_kmb' => 'Kepala Bidang KMB',
        'koordinator_kmb' => 'Koordinator KMB',
        'produser_kmb' => 'Produser KMB',
        'tim_produksi_kmb' => 'Tim Produksi KMB',
        'kamerawan_kmb' => 'Kamerawan KMB',
        'editor_kmb' => 'Editor KMB',
        'dokumentasi_kmb' => 'Petugas Dokumentasi KMB',
    ];

    public const PROMO_ROLES = [
        'super_admin' => 'Super Admin',
        'kabid_promo' => 'Kepala Bidang Promo',
        'koordinator_promo' => 'Koordinator Promo',
        'tim_kreatif_promo' => 'Tim Kreatif Promo',
        'produser_promo' => 'Produser Promo',
        'kamerawan_promo' => 'Kamerawan Promo',
        'editor_promo' => 'Editor Promo',
        'desainer_grafis' => 'Desainer Grafis',
        'dokumentasi_promo' => 'Petugas Dokumentasi Promo',
    ];

    public const ROLE_PERMISSIONS = [
        'manage_planning' => ['super_admin', 'kabid_program', 'ketua_tim', 'produser'],
        'manage_production' => ['super_admin', 'kabid_program', 'ketua_tim', 'produser'],
        'manage_qc' => ['super_admin', 'kabid_program', 'ketua_tim', 'editor'],
        'manage_schedule' => ['super_admin', 'kabid_program', 'ketua_tim', 'operator_penayangan'],
        'manage_evaluation' => ['super_admin', 'kabid_program', 'ketua_tim'],
        'upload_document' => ['super_admin', 'kabid_program', 'ketua_tim', 'produser', 'editor', 'operator_penayangan'],
        'delete_records' => ['super_admin', 'kabid_program', 'ketua_tim'],
        'manage_users' => ['super_admin'],
    ];

    public const NEWS_PERMISSIONS = [
        'view_restricted' => ['super_admin', 'kepala_berita', 'admin_redaksi', 'admin_arsip'],
        'upload_archive' => ['super_admin', 'admin_redaksi', 'admin_arsip', 'koordinator_liputan', 'reporter', 'kamerawan', 'editor_berita'],
        'edit_any_archive' => ['super_admin', 'admin_redaksi', 'admin_arsip', 'editor_berita', 'koordinator_liputan'],
        'edit_own_archive' => ['super_admin', 'admin_redaksi', 'admin_arsip', 'koordinator_liputan', 'reporter', 'kamerawan', 'editor_berita'],
        'delete_archive' => ['super_admin', 'admin_redaksi', 'admin_arsip'],
        'manage_categories' => ['super_admin', 'admin_redaksi', 'admin_arsip'],
        'manage_folders' => ['super_admin', 'admin_redaksi', 'admin_arsip'],
        'manage_loans' => ['super_admin', 'admin_arsip', 'admin_redaksi', 'kepala_berita'],
        'view_reports' => ['super_admin', 'kepala_berita', 'admin_redaksi', 'admin_arsip', 'koordinator_liputan'],
        'manage_users' => ['super_admin'],
        'backup_data' => ['super_admin', 'admin_arsip'],
    ];

    public const KMB_PERMISSIONS = [
        'upload_archive' => ['super_admin', 'kabid_kmb', 'koordinator_kmb', 'produser_kmb', 'tim_produksi_kmb', 'kamerawan_kmb', 'editor_kmb', 'dokumentasi_kmb'],
        'delete_archive' => ['super_admin', 'kabid_kmb', 'koordinator_kmb', 'dokumentasi_kmb'],
        'manage_categories' => ['super_admin', 'kabid_kmb', 'koordinator_kmb', 'dokumentasi_kmb'],
        'manage_folders' => ['super_admin', 'kabid_kmb', 'koordinator_kmb', 'dokumentasi_kmb'],
        'manage_loans' => ['super_admin', 'kabid_kmb', 'koordinator_kmb', 'dokumentasi_kmb'],
        'backup_data' => ['super_admin', 'kabid_kmb', 'dokumentasi_kmb'],
        'manage_users' => ['super_admin'],
    ];

    public const PROMO_PERMISSIONS = [
        'upload_archive' => ['super_admin', 'kabid_promo', 'koordinator_promo', 'tim_kreatif_promo', 'produser_promo', 'kamerawan_promo', 'editor_promo', 'desainer_grafis', 'dokumentasi_promo'],
        'delete_archive' => ['super_admin', 'kabid_promo', 'koordinator_promo', 'dokumentasi_promo'],
        'manage_categories' => ['super_admin', 'kabid_promo', 'koordinator_promo', 'dokumentasi_promo'],
        'manage_folders' => ['super_admin', 'kabid_promo', 'koordinator_promo', 'dokumentasi_promo'],
        'manage_loans' => ['super_admin', 'kabid_promo', 'koordinator_promo', 'dokumentasi_promo'],
        'backup_data' => ['super_admin', 'kabid_promo', 'dokumentasi_promo'],
        'manage_users' => ['super_admin'],
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'role',
        'jabatan',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getRoleLabelAttribute(): string
    {
        $role = $this->role ?: 'super_admin';

        return self::ROLES[$role]
            ?? self::NEWS_ROLES[$role]
            ?? self::KMB_ROLES[$role]
            ?? self::PROMO_ROLES[$role]
            ?? $this->jabatan
            ?? 'Super Admin';
    }

    public function getPromoRoleAttribute(): string
    {
        $role = $this->role ?: 'super_admin';

        return array_key_exists($role, self::PROMO_ROLES) ? $role : 'tim_kreatif_promo';
    }

    public function canPromoAction(string $action): bool
    {
        $role = $this->promo_role;
        $allowed = self::PROMO_PERMISSIONS[$action] ?? ['super_admin'];

        return in_array($role, $allowed, true);
    }

    public function promoPermissions(): array
    {
        $result = [];
        foreach (array_keys(self::PROMO_PERMISSIONS) as $action) {
            $result[$action] = $this->canPromoAction($action);
        }

        return $result;
    }

    public function getKmbRoleAttribute(): string
    {
        $role = $this->role ?: 'super_admin';

        return array_key_exists($role, self::KMB_ROLES) ? $role : 'tim_produksi_kmb';
    }

    public function canKmbAction(string $action): bool
    {
        $role = $this->kmb_role;
        $allowed = self::KMB_PERMISSIONS[$action] ?? ['super_admin'];

        return in_array($role, $allowed, true);
    }

    public function kmbPermissions(): array
    {
        $result = [];
        foreach (array_keys(self::KMB_PERMISSIONS) as $action) {
            $result[$action] = $this->canKmbAction($action);
        }

        return $result;
    }

    public function getNewsRoleAttribute(): string
    {
        $role = $this->role ?: 'super_admin';

        return array_key_exists($role, self::NEWS_ROLES) ? $role : 'pengguna';
    }

    public function canProgramAction(string $action): bool
    {
        $role = $this->role ?: 'super_admin';
        $allowed = self::ROLE_PERMISSIONS[$action] ?? ['super_admin'];

        return in_array($role, $allowed, true);
    }

    public function programPermissions(): array
    {
        $result = [];
        foreach (array_keys(self::ROLE_PERMISSIONS) as $action) {
            $result[$action] = $this->canProgramAction($action);
        }

        return $result;
    }

    public function canNewsAction(string $action): bool
    {
        $role = $this->news_role;
        $allowed = self::NEWS_PERMISSIONS[$action] ?? ['super_admin'];

        return in_array($role, $allowed, true);
    }

    public function newsPermissions(): array
    {
        $result = [];
        foreach (array_keys(self::NEWS_PERMISSIONS) as $action) {
            $result[$action] = $this->canNewsAction($action);
        }

        return $result;
    }

    public function bookmarkedArchives(): BelongsToMany
    {
        return $this->belongsToMany(Archive::class, 'bookmarks')
            ->withTimestamps()
            ->orderByPivot('created_at', 'desc');
    }

    public function liveChats(): HasMany
    {
        return $this->hasMany(LiveChat::class);
    }

    public function broadcastPrograms(): HasMany
    {
        return $this->hasMany(BroadcastProgram::class, 'created_by');
    }

    public function programDocuments(): HasMany
    {
        return $this->hasMany(ProgramDocument::class, 'uploaded_by');
    }

    public function newsArchives(): HasMany
    {
        return $this->hasMany(NewsArchive::class, 'uploaded_by');
    }
}
