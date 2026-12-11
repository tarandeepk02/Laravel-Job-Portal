<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jobs';

    protected $fillable = [
        'employer_id',
        'category_id',
        'title',
        'slug',
        'job_code',
        'description',
        'responsibilities',
        'requirements',
        'benefits',
        'job_type',
        'workplace_type',
        'experience_level',
        'education_level',
        'min_experience',
        'max_experience',
        'salary_min',
        'salary_max',
        'salary_currency',
        'salary_period',
        'show_salary',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'vacancies',
        'application_email',
        'application_url',
        'application_deadline',
        'status',
        'is_featured',
        'is_urgent',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'views',
        'published_at',
        'expires_at',
    ];

    protected $casts = [
        'min_experience'       => 'integer',
        'max_experience'       => 'integer',
        'vacancies'            => 'integer',
        'views'                => 'integer',
        'salary_min'           => 'decimal:2',
        'salary_max'           => 'decimal:2',
        'show_salary'          => 'boolean',
        'is_featured'          => 'boolean',
        'is_urgent'            => 'boolean',
        'application_deadline' => 'date',
        'approved_at'          => 'datetime',
        'published_at'         => 'datetime',
        'expires_at'           => 'datetime',
    ];

    /**
     * Job belongs to a category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Job was approved by an admin.
     */
    public function approvedBy()
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }

    /**
     * Scope: Published jobs.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'Published')
            ->where(function ($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Scope: Featured jobs.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Pending jobs.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }
	
	public function employer()
	{
		return $this->belongsTo(\App\Models\User::class, 'employer_id');
	}
	
	public function applications()
	{
		return $this->hasMany(\App\Models\JobApplication::class, 'job_id');
	}
}
