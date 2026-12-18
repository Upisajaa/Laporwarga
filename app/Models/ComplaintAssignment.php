<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class ComplaintAssignment extends Model
{
    public const ACTIVE_STATUSES = [
        'ditugaskan',
        'diterima',
        'sedang_dikerjakan',
        'menunggu_validasi',
    ];

    protected $fillable = [
        'complaint_id',
        'admin_id',
        'officer_id',
        'instruction',
        'due_date',
        'status',
        'assigned_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'assigned_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(WorkDocument::class, 'assignment_id');
    }
}
