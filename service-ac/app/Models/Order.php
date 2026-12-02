<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const SERVICE_TYPES = [
        'cuci_ac' => 'Cuci AC',
        'isi_freon' => 'Isi Freon',
        'perbaikan' => 'Perbaikan',
    ];

    public const AC_TYPES = [
        'split' => 'Split',
        'cassette' => 'Cassette',
        'standing' => 'Standing',
    ];

    protected $fillable = [
        'order_code',
        'user_id',
        'service_type',
        'tipe_ac',
        'ac_brand',
        'ac_unit_count',
        'problem_description',
        'service_address',
        'scheduled_at',
        'ac_photo',
        'estimated_cost',
        'status',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'estimated_cost' => 'decimal:2',
            'ac_unit_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-warning text-dark',
            self::STATUS_APPROVED => 'bg-info',
            self::STATUS_REJECTED => 'bg-danger',
            self::STATUS_IN_PROGRESS => 'bg-primary',
            self::STATUS_COMPLETED => 'bg-success',
            default => 'bg-secondary',
        };
    }

    public function serviceTypeLabel(): string
    {
        return self::SERVICE_TYPES[$this->service_type]
            ?? ucfirst(str_replace('_', ' ', $this->service_type));
    }

    public function acTypeLabel(): string
    {
        return self::AC_TYPES[$this->tipe_ac] ?? '-';
    }
}
