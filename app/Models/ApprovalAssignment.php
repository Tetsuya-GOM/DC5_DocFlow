<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalAssignment extends Model
{
    protected $fillable = [
        'document_id',
        'approver_id',
        'level',
        'status',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
