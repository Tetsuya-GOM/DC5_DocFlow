<?php

namespace App\Http\Controllers;

use App\Models\ApprovalAssignment;
use App\Models\ApprovalLog;
use App\Models\Document;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ApprovalController extends Controller
{
    /**
     * Show all documents awaiting the current approver's action.
     * Passes data as props to Vue via Inertia.
     */
    public function index()
    {
        $user = auth()->user();

        $pendingApprovals = Document::with(['submitter', 'approvalAssignments.approver', 'approvalLogs.approver'])
            ->whereIn('status', ['pending', 'under_review'])
            ->whereHas('approvalAssignments', function ($q) use ($user) {
                $q->where('approver_id', $user->id)
                  ->where('status', 'pending');
            })
            ->whereHas('approvalAssignments', function ($q) use ($user) {
                // Only show where it's currently this user's turn (level matches)
                $q->where('approver_id', $user->id)
                  ->whereColumn('level', 'documents.current_level');
            })
            ->latest()
            ->get();

        $completedApprovals = ApprovalLog::with(['document.submitter', 'document.approvalAssignments'])
            ->where('approver_id', $user->id)
            ->latest()
            ->limit(20)
            ->get();

        return Inertia::render('Approvals/Index', [
            'pendingApprovals'   => $pendingApprovals,
            'completedApprovals' => $completedApprovals,
        ]);
    }

    /**
     * Approve a document at the current level.
     * Advances to next level or marks as fully approved.
     */
    public function approve(Request $request, Document $document)
    {
        $request->validate([
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = auth()->user();

        // Verify this user is the correct approver at current level
        $assignment = ApprovalAssignment::where('document_id', $document->id)
            ->where('approver_id', $user->id)
            ->where('level', $document->current_level)
            ->where('status', 'pending')
            ->firstOrFail();

        // Mark this assignment as approved
        $assignment->update(['status' => 'approved']);

        // Log the action
        ApprovalLog::create([
            'document_id' => $document->id,
            'approver_id' => $user->id,
            'level'       => $document->current_level,
            'action'      => 'approved',
            'remarks'     => $request->remarks,
        ]);

        // Check if there are more levels
        $nextLevel = $document->current_level + 1;
        $nextAssignment = ApprovalAssignment::where('document_id', $document->id)
            ->where('level', $nextLevel)
            ->first();

        if ($nextAssignment) {
            // Move to next approval level
            $document->update([
                'current_level' => $nextLevel,
                'status'        => 'under_review',
            ]);
            $message = "Document approved at Level {$document->current_level}. Forwarded to next approver.";
        } else {
            // All levels approved — fully approved
            $document->update([
                'status' => 'approved',
            ]);
            $message = 'Document has been fully approved!';
        }

        return redirect()->route('approvals.index')->with('success', $message);
    }

    /**
     * Reject a document, stopping the approval chain.
     */
    public function reject(Request $request, Document $document)
    {
        $request->validate([
            'remarks' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $user = auth()->user();

        $assignment = ApprovalAssignment::where('document_id', $document->id)
            ->where('approver_id', $user->id)
            ->where('level', $document->current_level)
            ->where('status', 'pending')
            ->firstOrFail();

        $assignment->update(['status' => 'rejected']);

        ApprovalLog::create([
            'document_id' => $document->id,
            'approver_id' => $user->id,
            'level'       => $document->current_level,
            'action'      => 'rejected',
            'remarks'     => $request->remarks,
        ]);

        $document->update(['status' => 'rejected']);

        return redirect()->route('approvals.index')
            ->with('success', 'Document has been rejected.');
    }
}
