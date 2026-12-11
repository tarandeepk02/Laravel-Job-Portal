<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->id();
            $table->unsignedBigInteger('employer_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('title');
            $table->string('slug');
            $table->string('job_code')->nullable();
            $table->longText('description');
            $table->longText('responsibilities')->nullable();
            $table->longText('requirements')->nullable();
            $table->longText('benefits')->nullable();
            $table->enum('job_type', ['Full Time', 'Part Time', 'Contract', 'Temporary', 'Internship', 'Freelance'])->default('Full Time');
            $table->enum('workplace_type', ['On Site', 'Remote', 'Hybrid'])->default('On Site');
            $table->string('experience_level')->nullable();
            $table->string('education_level')->nullable();
            $table->unsignedTinyInteger('min_experience')->nullable();
            $table->unsignedTinyInteger('max_experience')->nullable();
            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->string('salary_currency', 3)->default('CAD');
            $table->enum('salary_period', ['Hourly', 'Monthly', 'Yearly'])->default('Yearly');
            $table->boolean('show_salary')->default(1);
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('postal_code')->nullable();
            $table->unsignedInteger('vacancies')->default(1);
            $table->string('application_email')->nullable();
            $table->string('application_url')->nullable();
            $table->date('application_deadline')->nullable();
            $table->enum('status', ['Draft', 'Pending', 'Published', 'Rejected', 'Closed', 'Expired'])->default('Pending');
            $table->boolean('is_featured')->default(0);
            $table->boolean('is_urgent')->default(0);
            $table->unsignedInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->unique(['slug'], 'jobs_slug_unique');
            $table->unique(['job_code'], 'jobs_job_code_unique');
            $table->index(['status', 'published_at'], 'jobs_status_published_at_index');
            $table->index(['city', 'job_type'], 'jobs_city_job_type_index');
            $table->index(['employer_id'], 'jobs_employer_id_index');
            $table->index(['category_id'], 'jobs_category_id_index');
            $table->index(['approved_by'], 'jobs_approved_by_index');
            $table->foreign('approved_by', 'fk_jobs_approved_by')->references('id')->on('admins')->onDelete('set null');
            $table->foreign('category_id', 'fk_jobs_category')->references('id')->on('categories')->onDelete('set null');
            $table->foreign('employer_id', 'fk_jobs_employer')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
