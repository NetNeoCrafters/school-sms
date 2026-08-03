<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // only if student login is enabled
            $table->string('admission_no')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->enum('gender', ['male', 'female']);
            $table->date('date_of_birth')->nullable();
            $table->foreignId('school_class_id')->constrained();
            $table->foreignId('stream_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['active', 'suspended', 'transferred', 'graduated'])->default('active');
            $table->date('admission_date');
            $table->text('medical_info')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
 
