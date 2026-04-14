<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalLog extends Model
{
    protected $fillable = [
        'document_id',
        'approver_id',
        'level',
        'action',
        'remarks',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function getActionLabelAttribute(): string
    {
        return match($this->action) {
            'approved'           => 'Approved',
            'rejected'           => 'Rejected',
            'recalled'           => 'Recalled',
            'requested_revision' => 'Requested Revision',
            default              => ucfirst($this->action),
        };
    }

    public function getActionColorAttribute(): string
    {
        return match($this->action) {
            'approved'           => 'green',
            'rejected'           => 'red',
            'recalled'           => 'purple',
            'requested_revision' => 'yellow',
            default              => 'gray',
        };
    }
}
