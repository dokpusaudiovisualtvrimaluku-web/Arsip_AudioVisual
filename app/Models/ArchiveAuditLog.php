<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArchiveAuditLog extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'module',
        'user_id',
        'user_name',
        'user_role',
        'action',
        'target_type',
        'target_id',
        'target_label',
        'security_classification',
        'details',
        'ip_address',
        'user_agent',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        Request $request,
        string $module,
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        ?string $targetLabel = null,
        ?string $details = null,
        ?string $securityClassification = null,
    ): self {
        $user = Auth::user();

        return self::create([
            'module' => $module,
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Guest / System',
            'user_role' => $user?->role_label ?? 'Guest',
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'target_label' => $targetLabel,
            'security_classification' => $securityClassification,
            'details' => $details,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'module' => $this->module,
            'user_name' => $this->user_name,
            'user_role' => $this->user_role,
            'action' => $this->action,
            'target_type' => $this->target_type,
            'target_id' => $this->target_id,
            'target_label' => $this->target_label,
            'security_classification' => $this->security_classification,
            'details' => $this->details,
            'ip_address' => $this->ip_address,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
