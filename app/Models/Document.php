<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'document_number',
        'description',
        'type',
        'priority',
        'status',
        'file_path',
        'file_name',
        'submitted_by',
        'current_level',
        'required_levels',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    // Relationships
    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approvalAssignments()
    {
        return $this->hasMany(ApprovalAssignment::class)->orderBy('level');
    }

    public function approvalLogs()
    {
        return $this->hasMany(ApprovalLog::class)->latest();
    }

    public function currentApprover()
    {
        return $this->approvalAssignments()
            ->where('level', $this->current_level)
            ->with('approver')
            ->first()?->approver;
    }

    // Status helpers
    public function isDraft(): bool     { return $this->status === 'draft'; }
    public function isPending(): bool   { return $this->status === 'pending'; }
    public function isUnderReview(): bool { return $this->status === 'under_review'; }
    public function isApproved(): bool  { return $this->status === 'approved'; }
    public function isRejected(): bool  { return $this->status === 'rejected'; }

    // Generate unique document number
    public static function generateDocumentNumber(string $type): string
    {
        $prefix = strtoupper(substr($type, 0, 3));
        $year = date('Y');
        $count = self::whereYear('created_at', $year)->count() + 1;
        return "{$prefix}-{$year}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    // Priority badge color
    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'urgent' => 'red',
            'high'   => 'orange',
            'normal' => 'blue',
            'low'    => 'gray',
            default  => 'gray',
        };
    }

    // Status badge color
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft'        => 'gray',
            'pending'      => 'yellow',
            'under_review' => 'blue',
            'approved'     => 'green',
            'rejected'     => 'red',
            'recalled'     => 'purple',
            default        => 'gray',
        };
    }
}
