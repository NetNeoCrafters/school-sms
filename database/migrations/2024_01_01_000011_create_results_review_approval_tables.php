<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        // One aggregated result record per student per term
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('term_id')->constrained()->cascadeOnDelete();
            $table->decimal('total', 7, 2)->nullable();
            $table->decimal('average', 5, 2)->nullable();
            $table->unsignedInteger('position')->nullable();
            $table->string('grade', 5)->nullable();
            $table->text('remarks')->nullable();
            $table->enum('status', ['draft', 'under_review', 'returned', 'ready_for_approval', 'approved', 'published'])
                ->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'term_id']);
        });
 
        // Teacher review workflow, with mandatory comment
        Schema::create('result_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('result_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewed_by')->constrained('users');
            $table->text('comment'); // mandatory review comment
            $table->enum('status', ['approved', 'returned'])->default('returned');
            $table->timestamps();
        });
 
        // Multi-level approval workflow (Class Teacher -> Assistant Head -> Head Teacher)
        Schema::create('approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('result_id')->constrained()->cascadeOnDelete();
            $table->foreignId('approver_id')->constrained('users');
            $table->unsignedTinyInteger('level'); // 1 = Class Teacher, 2 = Assistant Head, 3 = Head Teacher
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('approvals');
        Schema::dropIfExists('result_reviews');
        Schema::dropIfExists('results');
    }
};
 
