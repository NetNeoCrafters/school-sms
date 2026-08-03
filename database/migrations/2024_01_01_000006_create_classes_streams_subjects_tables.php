<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. Standard 1
            $table->unsignedTinyInteger('level_order')->default(1); // for sorting: 1..7
            $table->timestamps();
        });
 
        Schema::create('streams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g. Stream A
            $table->timestamps();
        });
 
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->timestamps();
        });
 
        // Subject allocation per class (which subjects are taught in which class)
        Schema::create('school_class_subject', function (Blueprint $table) {
            $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->primary(['school_class_id', 'subject_id']);
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('school_class_subject');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('streams');
        Schema::dropIfExists('school_classes');
    }
};
 
