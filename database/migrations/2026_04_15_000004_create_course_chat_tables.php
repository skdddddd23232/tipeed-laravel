<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id('course_id');
            $table->string('course_code')->unique();
            $table->string('course_name');
            $table->timestamps();
        });

        Schema::create('faculty_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses', 'course_id')->cascadeOnDelete();
            $table->unique(['faculty_id', 'course_id']);
        });

        Schema::create('course_chats', function (Blueprint $table) {
            $table->id('chat_id');
            $table->foreignId('course_id')->constrained('courses', 'course_id')->cascadeOnDelete();
            $table->foreignId('faculty_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->string('group_name');
            $table->string('class_section')->nullable();
            $table->text('description')->nullable();
            $table->string('invite_code')->nullable();
            $table->boolean('is_coadmin_allowed')->default(true);
            $table->boolean('is_approval_allowed')->default(true);
            $table->boolean('is_student_addition_allowed')->default(true);
            $table->timestamps();
        });

        Schema::create('course_chat_members', function (Blueprint $table) {
            $table->id('member_id');
            $table->foreignId('chat_id')->constrained('course_chats', 'chat_id')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->string('role')->default('student');
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();
            $table->unique(['chat_id', 'user_id']);
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id('message_id');
            $table->foreignId('chat_id')->constrained('course_chats', 'chat_id')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->longText('message')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('course_chat_members');
        Schema::dropIfExists('course_chats');
        Schema::dropIfExists('faculty_courses');
        Schema::dropIfExists('courses');
    }
};
