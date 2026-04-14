<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\ApprovalAssignment;
use App\Models\ApprovalLog;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    /**
     * Display the documents listing.
     * Passes documents, stats, and filter options as props to Vue.
     */
    public function index(Request $request): Response
    {
        $user = auth()->user();

        $query = Document::with(['submitter', 'approvalAssignments.approver'])
            ->when(!$user->isAdmin(), function ($q) use ($user) {
                // Non-admins see only their own docs or docs assigned to them
                $q->where(function ($inner) use ($user) {
                    $inner->where('submitted_by', $user->id)
                          ->orWhereHas('approvalAssignments', fn($a) => $a->where('approver_id', $user->id));
                });
            })
            ->when($request->search, fn($q, $s) => $q->where('title', 'like', "%{$s}%")
                ->orWhere('document_number', 'like', "%{$s}%"))
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->type,   fn($q, $t) => $q->where('type', $t))
            ->when($request->priority, fn($q, $p) => $q->where('priority', $p))
            ->latest();

        $documents = $query->paginate(10)->withQueryString();

        // Stats for dashboard cards
        $stats = [
            'total'       => Document::count(),
            'pending'     => Document::whereIn('status', ['pending', 'under_review'])->count(),
            'approved'    => Document::where('status', 'approved')->count(),
            'rejected'    => Document::where('status', 'rejected')->count(),
        ];

        return Inertia::render('Documents/Index', [
            'documents' => $documents,
            'stats'     => $stats,
            'filters'   => $request->only(['search', 'status', 'type', 'priority']),
        ]);
    }

    /**
     * Show the form for creating a new document.
     */
    public function create(): Response
    {
        $approvers = User::whereIn('role', ['approver', 'admin'])
            ->select('id', 'name', 'department', 'role')
            ->orderBy('name')
            ->get();

        return Inertia::render('Documents/Create', [
            'approvers' => $approvers,
        ]);
    }

    /**
     * Store a newly created document.
     */
    public function store(StoreDocumentRequest $request)
    {
        $validated = $request->validated();

        // Handle file upload
        $filePath = null;
        $fileName = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('documents', 'public');
        }

        $document = Document::create([
            'title'           => $validated['title'],
            'document_number' => Document::generateDocumentNumber($validated['type']),
            'description'     => $validated['description'] ?? null,
            'type'            => $validated['type'],
            'priority'        => $validated['priority'],
            'status'          => 'draft',
            'required_levels' => $validated['required_levels'],
            'submitted_by'    => auth()->id(),
            'file_path'       => $filePath,
            'file_name'       => $fileName,
        ]);

        // Create approval assignments
        foreach ($validated['approvers'] as $index => $approverId) {
            ApprovalAssignment::create([
                'document_id' => $document->id,
                'approver_id' => $approverId,
                'level'       => $index + 1,
                'status'      => 'pending',
            ]);
        }

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document created successfully!');
    }

    /**
     * Display the specified document with full approval history.
     */
    public function show(Document $document): Response
    {
        $document->load([
            'submitter',
            'approvalAssignments.approver',
            'approvalLogs.approver',
        ]);

        return Inertia::render('Documents/Show', [
            'document' => $document,
            'canApprove' => $this->canApprove($document),
            'canEdit'    => auth()->id() === $document->submitted_by && $document->isDraft(),
            'canSubmit'  => auth()->id() === $document->submitted_by && $document->isDraft(),
            'canRecall'  => auth()->id() === $document->submitted_by
                            && in_array($document->status, ['pending', 'under_review']),
        ]);
    }

    /**
     * Show the edit form.
     */
    public function edit(Document $document): Response
    {
        $this->authorize('update', $document);

        $document->load('approvalAssignments.approver');

        $approvers = User::whereIn('role', ['approver', 'admin'])
            ->select('id', 'name', 'department', 'role')
            ->orderBy('name')
            ->get();

        return Inertia::render('Documents/Edit', [
            'document'  => $document,
            'approvers' => $approvers,
        ]);
    }

    /**
     * Update the document (only possible in draft status).
     */
    public function update(UpdateDocumentRequest $request, Document $document)
    {
        $validated = $request->validated();

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $document->file_name = $file->getClientOriginalName();
            $document->file_path = $file->store('documents', 'public');
        }

        $document->update([
            'title'           => $validated['title'],
            'description'     => $validated['description'] ?? null,
            'type'            => $validated['type'],
            'priority'        => $validated['priority'],
            'required_levels' => $validated['required_levels'],
        ]);

        // Sync approvers
        $document->approvalAssignments()->delete();
        foreach ($validated['approvers'] as $index => $approverId) {
            ApprovalAssignment::create([
                'document_id' => $document->id,
                'approver_id' => $approverId,
                'level'       => $index + 1,
                'status'      => 'pending',
            ]);
        }

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document updated successfully!');
    }

    /**
     * Soft delete the document.
     */
    public function destroy(Document $document)
    {
        $this->authorize('delete', $document);

        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', 'Document deleted successfully.');
    }

    /**
     * Submit document for approval (changes status from draft → pending).
     */
    public function submit(Document $document)
    {
        abort_unless(auth()->id() === $document->submitted_by, 403);
        abort_unless($document->isDraft(), 422, 'Document is not in draft state.');

        $document->update([
            'status'       => 'pending',
            'current_level' => 1,
            'submitted_at' => now(),
        ]);

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document submitted for approval!');
    }

    /**
     * Recall a submitted document back to draft.
     */
    public function recall(Document $document)
    {
        abort_unless(auth()->id() === $document->submitted_by, 403);
        abort_unless(in_array($document->status, ['pending', 'under_review']), 422);

        $document->update([
            'status'        => 'recalled',
            'current_level' => 0,
        ]);

        ApprovalLog::create([
            'document_id' => $document->id,
            'approver_id' => auth()->id(),
            'level'       => $document->current_level,
            'action'      => 'recalled',
            'remarks'     => 'Recalled by submitter.',
        ]);

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document recalled successfully.');
    }

    /**
     * Check if the current user can approve the document at the current level.
     */
    private function canApprove(Document $document): bool
    {
        if (!in_array($document->status, ['pending', 'under_review'])) {
            return false;
        }

        return $document->approvalAssignments()
            ->where('approver_id', auth()->id())
            ->where('level', $document->current_level)
            ->where('status', 'pending')
            ->exists();
    }
}
