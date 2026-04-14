<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id('announcement_id');
            $table->string('title');
            $table->longText('content');
            $table->string('type')->nullable();
            $table->foreignId('created_by')->constrained('users', 'userid')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id('event_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('event_date');
            $table->foreignId('created_by')->constrained('users', 'userid')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('communities', function (Blueprint $table) {
            $table->id('communities_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->enum('privacy', ['public', 'private'])->default('public');
            $table->string('access_code')->nullable();
            $table->string('cover_path')->nullable();
            $table->foreignId('created_by')->constrained('users', 'userid')->cascadeOnDelete();
            $table->string('status')->default('approved');
            $table->string('approval_status')->default('approved');
            $table->foreignId('approved_by')->nullable()->constrained('users', 'userid')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('community_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_id')->constrained('communities', 'communities_id')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->string('role')->default('member');
            $table->timestamps();
            $table->unique(['community_id', 'user_id']);
        });

        Schema::create('community_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_id')->constrained('communities', 'communities_id')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->longText('message')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('threads', function (Blueprint $table) {
            $table->id('thread_id');
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->string('title');
            $table->longText('content');
            $table->string('image_path')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id('comment_id');
            $table->foreignId('thread_id')->constrained('threads', 'thread_id')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->longText('content');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('thread_vote', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->foreignId('thread_id')->constrained('threads', 'thread_id')->cascadeOnDelete();
            $table->enum('vote', ['up', 'down']);
            $table->timestamp('created_at')->nullable();
            $table->unique(['user_id', 'thread_id']);
        });

        Schema::create('comment_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comment_id')->constrained('comments', 'comment_id')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->unique(['comment_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comment_likes');
        Schema::dropIfExists('thread_vote');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('threads');
        Schema::dropIfExists('community_messages');
        Schema::dropIfExists('community_members');
        Schema::dropIfExists('communities');
        Schema::dropIfExists('calendar_events');
        Schema::dropIfExists('announcements');
    }
};
