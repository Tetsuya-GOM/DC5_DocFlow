<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Approval logs track each approval action taken
        Schema::create('approval_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('approver_id')->constrained('users')->cascadeOnDelete();
            $table->integer('level'); // which approval level this action belongs to
            $table->enum('action', ['approved', 'rejected', 'recalled', 'requested_revision']);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        // Approval assignments define who approves at which level for each document
        Schema::create('approval_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('approver_id')->constrained('users')->cascadeOnDelete();
            $table->integer('level'); // 1, 2, or 3
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            $table->unique(['document_id', 'level']); // one approver per level per document
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_assignments');
        Schema::dropIfExists('approval_logs');
    }
};
