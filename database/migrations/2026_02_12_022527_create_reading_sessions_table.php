<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('book_title');
            $table->unsignedSmallInteger('pages_read');
            $table->unsignedSmallInteger('duration_minutes');
            $table->unsignedTinyInteger('comprehension'); // 1–10
            $table->unsignedTinyInteger('fluency');        // 1–10
            $table->text('notes')->nullable();
            $table->date('session_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_sessions');
    }
};