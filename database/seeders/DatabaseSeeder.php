<?php

namespace Database\Seeders;

use App\Models\ApprovalAssignment;
use App\Models\ApprovalLog;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@docflow.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'department' => 'IT Administration',
            ]
        );

        $approver1 = User::updateOrCreate(
            ['email' => 'approver1@docflow.test'],
            [
                'name' => 'Maria Santos',
                'password' => Hash::make('password'),
                'role' => 'approver',
                'department' => 'Finance',
            ]
        );

        $approver2 = User::updateOrCreate(
            ['email' => 'approver2@docflow.test'],
            [
                'name' => 'Juan dela Cruz',
                'password' => Hash::make('password'),
                'role' => 'approver',
                'department' => 'Operations',
            ]
        );

        $submitter1 = User::updateOrCreate(
            ['email' => 'submitter1@docflow.test'],
            [
                'name' => 'Ana Reyes',
                'password' => Hash::make('password'),
                'role' => 'submitter',
                'department' => 'Marketing',
            ]
        );

        $submitter2 = User::updateOrCreate(
            ['email' => 'submitter2@docflow.test'],
            [
                'name' => 'Carlo Bautista',
                'password' => Hash::make('password'),
                'role' => 'submitter',
                'department' => 'HR',
            ]
        );

        $seedDocument = function (array $attributes, array $values, array $assignments = [], array $logs = []): Document {
            $document = Document::withTrashed()->updateOrCreate($attributes, $values);

            if ($document->trashed()) {
                $document->restore();
            }

            ApprovalAssignment::where('document_id', $document->id)->delete();
            ApprovalLog::where('document_id', $document->id)->delete();

            foreach ($assignments as $assignment) {
                ApprovalAssignment::create($assignment + ['document_id' => $document->id]);
            }

            foreach ($logs as $log) {
                ApprovalLog::create($log + ['document_id' => $document->id]);
            }

            return $document;
        };

        $seedDocument(
            ['document_number' => 'REP-2025-0001'],
            [
                'title' => 'Q1 Budget Allocation Report',
                'description' => 'Quarterly budget allocation report for all departments.',
                'type' => 'report',
                'priority' => 'high',
                'status' => 'approved',
                'submitted_by' => $submitter1->id,
                'current_level' => 2,
                'required_levels' => 2,
                'submitted_at' => now()->subDays(5),
            ],
            [
                ['approver_id' => $approver1->id, 'level' => 1, 'status' => 'approved'],
                ['approver_id' => $approver2->id, 'level' => 2, 'status' => 'approved'],
            ],
            [
                ['approver_id' => $approver1->id, 'level' => 1, 'action' => 'approved', 'remarks' => 'Budget figures look accurate.'],
                ['approver_id' => $approver2->id, 'level' => 2, 'action' => 'approved', 'remarks' => 'Final approval granted.'],
            ]
        );

        $seedDocument(
            ['document_number' => 'REQ-2025-0002'],
            [
                'title' => 'New Office Equipment Purchase Request',
                'description' => 'Request for new laptops and monitors for the HR department.',
                'type' => 'request',
                'priority' => 'normal',
                'status' => 'under_review',
                'submitted_by' => $submitter2->id,
                'current_level' => 2,
                'required_levels' => 2,
                'submitted_at' => now()->subDays(2),
            ],
            [
                ['approver_id' => $approver1->id, 'level' => 1, 'status' => 'approved'],
                ['approver_id' => $approver2->id, 'level' => 2, 'status' => 'pending'],
            ],
            [
                ['approver_id' => $approver1->id, 'level' => 1, 'action' => 'approved', 'remarks' => 'Approved at Level 1.'],
            ]
        );

        $seedDocument(
            ['document_number' => 'POL-2025-0003'],
            [
                'title' => 'Remote Work Policy Update 2025',
                'description' => 'Updated remote work guidelines and policies.',
                'type' => 'policy',
                'priority' => 'high',
                'status' => 'pending',
                'submitted_by' => $submitter1->id,
                'current_level' => 1,
                'required_levels' => 3,
                'submitted_at' => now()->subDay(),
            ],
            [
                ['approver_id' => $approver1->id, 'level' => 1, 'status' => 'pending'],
                ['approver_id' => $approver2->id, 'level' => 2, 'status' => 'pending'],
                ['approver_id' => $admin->id, 'level' => 3, 'status' => 'pending'],
            ]
        );

        $seedDocument(
            ['document_number' => 'CON-2025-0004'],
            [
                'title' => 'Unauthorized Vendor Contract',
                'description' => 'Contract with external vendor for services.',
                'type' => 'contract',
                'priority' => 'urgent',
                'status' => 'rejected',
                'submitted_by' => $submitter2->id,
                'current_level' => 1,
                'required_levels' => 2,
                'submitted_at' => now()->subDays(3),
            ],
            [
                ['approver_id' => $approver1->id, 'level' => 1, 'status' => 'rejected'],
            ],
            [
                ['approver_id' => $approver1->id, 'level' => 1, 'action' => 'rejected', 'remarks' => 'Vendor not in approved vendor list. Please resubmit with an approved vendor.'],
            ]
        );

        $seedDocument(
            ['document_number' => 'MEM-2025-0005'],
            [
                'title' => 'Internal Training Plan Q2 2025',
                'description' => 'Training schedule and plan for all departments in Q2.',
                'type' => 'memo',
                'priority' => 'low',
                'status' => 'draft',
                'submitted_by' => $submitter1->id,
                'current_level' => 0,
                'required_levels' => 2,
                'submitted_at' => null,
            ]
        );

        $this->command->info('DocFlow database seeded successfully.');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin', 'admin@docflow.test', 'password'],
                ['Approver', 'approver1@docflow.test', 'password'],
                ['Approver', 'approver2@docflow.test', 'password'],
                ['Submitter', 'submitter1@docflow.test', 'password'],
                ['Submitter', 'submitter2@docflow.test', 'password'],
            ]
        );
    }
}
