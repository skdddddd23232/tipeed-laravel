<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->string('ticket_id')->primary();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->string('subject');
            $table->string('category');
            $table->string('priority')->default('medium');
            $table->longText('description');
            $table->string('status')->default('open');
            $table->timestamps();
        });

        Schema::create('ticket_messages', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_id');
            $table->foreign('ticket_id')->references('ticket_id')->on('tickets')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users', 'userid')->nullOnDelete();
            $table->string('sender')->nullable();
            $table->longText('message');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id('report_id');
            $table->string('report_code')->unique();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->foreignId('thread_id')->nullable()->constrained('threads', 'thread_id')->nullOnDelete();
            $table->foreignId('comment_id')->nullable()->constrained('comments', 'comment_id')->nullOnDelete();
            $table->longText('reported_content')->nullable();
            $table->longText('description');
            $table->string('status')->default('pending');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('message');
            $table->string('category')->default('general');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('notification_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained('notifications')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users', 'userid')->cascadeOnDelete();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->unique(['notification_id', 'user_id']);
        });

        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->string('action');
            $table->longText('details')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs');
        Schema::dropIfExists('notification_user');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('ticket_messages');
        Schema::dropIfExists('tickets');
    }
};
