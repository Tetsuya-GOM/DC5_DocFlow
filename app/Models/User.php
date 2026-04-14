<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function submittedDocuments()
    {
        return $this->hasMany(Document::class, 'submitted_by');
    }

    public function approvalAssignments()
    {
        return $this->hasMany(ApprovalAssignment::class, 'approver_id');
    }

    public function approvalLogs()
    {
        return $this->hasMany(ApprovalLog::class, 'approver_id');
    }

    // Role helpers
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isApprover(): bool
    {
        return $this->role === 'approver' || $this->role === 'admin';
    }

    public function isSubmitter(): bool
    {
        return $this->role === 'submitter';
    }

    // Stats
    public function getPendingApprovalsCountAttribute(): int
    {
        return $this->approvalAssignments()
            ->where('status', 'pending')
            ->whereHas('document', fn($q) => $q->where('status', 'under_review'))
            ->count();
    }
}
