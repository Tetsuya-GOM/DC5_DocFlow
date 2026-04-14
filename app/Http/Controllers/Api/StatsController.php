<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\JsonResponse;

/**
 * Public API endpoint consumed by the landing page via Axios.
 * No authentication required.
 */
class StatsController extends Controller
{
    /**
     * GET /api/documents/stats
     * Returns aggregate statistics about the system.
     */
    public function index(): JsonResponse
    {
        $stats = [
            'total_documents'   => Document::count(),
            'approved'          => Document::where('status', 'approved')->count(),
            'pending'           => Document::whereIn('status', ['pending', 'under_review'])->count(),
            'rejected'          => Document::where('status', 'rejected')->count(),
            'total_users'       => User::count(),
            'approvers'         => User::whereIn('role', ['approver', 'admin'])->count(),
            'documents_by_type' => Document::selectRaw('type, count(*) as count')
                                    ->groupBy('type')
                                    ->pluck('count', 'type'),
            'documents_by_status' => Document::selectRaw('status, count(*) as count')
                                      ->groupBy('status')
                                      ->pluck('count', 'status'),
        ];

        return response()->json([
            'success' => true,
            'data'    => $stats,
            'message' => 'DocFlow system statistics',
        ]);
    }

    /**
     * GET /api/documents/recent
     * Returns recently approved documents (public).
     */
    public function recent(): JsonResponse
    {
        $documents = Document::with('submitter:id,name,department')
            ->where('status', 'approved')
            ->select('id', 'title', 'document_number', 'type', 'priority', 'updated_at', 'submitted_by')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $documents,
        ]);
    }
}
