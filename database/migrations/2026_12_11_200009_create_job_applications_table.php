<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->id();
            $table->unsignedBigInteger('job_id');
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30);
            $table->text('cover_letter');
            $table->string('resume');
            $table->enum('status', ['Pending', 'Reviewed', 'Shortlisted', 'Interview', 'Accepted', 'Rejected'])->default('Pending');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->unique(['job_id', 'user_id'], 'unique_job_application');
            $table->index(['user_id'], 'fk_application_user');
            $table->index(['status'], 'idx_application_status');
            $table->foreign('job_id', 'fk_application_job')->references('id')->on('jobs')->onDelete('cascade');
            $table->foreign('user_id', 'fk_application_user')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
