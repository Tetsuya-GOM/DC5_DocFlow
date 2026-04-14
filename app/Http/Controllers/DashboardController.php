<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $user = auth()->user();

        // Stats passed as props to Vue
        $stats = [
            'totalDocuments'   => Document::count(),
            'pendingApprovals' => Document::whereIn('status', ['pending', 'under_review'])->count(),
            'approvedToday'    => Document::where('status', 'approved')
                                    ->whereDate('updated_at', today())->count(),
            'rejectedTotal'    => Document::where('status', 'rejected')->count(),
            'myDocuments'      => Document::where('submitted_by', $user->id)->count(),
            'myPending'        => $user->pending_approvals_count,
        ];

        $recentDocuments = Document::with('submitter')
            ->when(!$user->isAdmin(), fn($q) => $q->where(function ($inner) use ($user) {
                $inner->where('submitted_by', $user->id)
                      ->orWhereHas('approvalAssignments', fn($a) => $a->where('approver_id', $user->id));
            }))
            ->latest()
            ->limit(5)
            ->get();

        $recentActivity = \App\Models\ApprovalLog::with(['document', 'approver'])
            ->latest()
            ->limit(8)
            ->get();

        return Inertia::render('Dashboard', [
            'stats'          => $stats,
            'recentDocuments' => $recentDocuments,
            'recentActivity' => $recentActivity,
        ]);
    }
}
