<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'job_code' => 'nullable|max:255|unique:jobs,job_code',
            'category_id' => 'nullable|integer|exists:categories,id',
            'description' => 'required|string',
            'responsibilities' => 'nullable|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'job_type' => ['required', Rule::in(['Full Time', 'Part Time', 'Contract', 'Temporary', 'Internship', 'Freelance'])],
            'workplace_type' => ['required', Rule::in(['On Site', 'Remote', 'Hybrid'])],
            'experience_level' => 'nullable|string|max:255',
            'education_level' => 'nullable|string|max:255',
            'min_experience' => 'nullable|integer|min:0|max:255',
            'max_experience' => 'nullable|integer|min:0|max:255|gte:min_experience',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'salary_currency' => 'required|size:3',
            'salary_period' => 'required|in:Hourly,Monthly,Yearly',
            'show_salary' => 'required|boolean',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:255',
            'vacancies' => 'required|integer|min:1',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:published_at',
        ];
    }
}
