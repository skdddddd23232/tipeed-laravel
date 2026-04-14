<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('userid');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('student_id')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('student');
            $table->unsignedInteger('year_level')->nullable();
            $table->boolean('is_temp_password')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('profile_image')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('users'); }
};
