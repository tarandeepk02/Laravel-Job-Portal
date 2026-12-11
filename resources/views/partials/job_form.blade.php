@php
    $isAdmin = $isAdmin ?? false;
    $isEdit = isset($job) && $job !== null;
    $job = $job ?? null;

    $formAction = $isAdmin
        ? ($isEdit
            ? route('admin.job.update', $job->id)
            : route('admin.job.store'))
        : ($isEdit
            ? route('employer.job.update', $job->id)
            : route('employer.job.store'));

    $categories = \App\Models\Category::orderBy('id', 'asc')->get();
    $employers = $isAdmin ? \App\Models\User::where('role', 'employer')->orderBy('id', 'asc')->get() : collect();
@endphp
    <form action="{{ $formAction }}" method="POST">
    @csrf
    @if ($isEdit)
    @method('PUT')
    @endif
    <div class="row g-4">
            <!-- Main Form -->
            <div class="col-lg-8">
            <!-- Basic Information -->
            <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0"> <i class="bi bi-briefcase me-2 text-primary"></i> Basic Job Information </h5>
                </div>
                    <div class="card-body">
                    <div class="row g-3">
                            <div class="col-md-12">
                            <label for="title" class="form-label"> Job Title <span class="text-danger">*</span> </label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $job->title ?? '') }}">
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror </div>
                            @if ($isAdmin)
                            <div class="col-md-6">
                            <label for="job_code" class="form-label"> Job Code </label>
                            <input type="text" name="job_code" id="job_code" class="form-control @error('job_code') is-invalid @enderror" value="{{ old('job_code', $job->job_code ?? '') }}">
                            @error('job_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror </div>
                            @endif
                            <div class="col-md-6">
                            <label for="category_id" class="form-label"> Job Category </label>
                            <select name="category_id" id="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">Select Category</option>
                                @foreach ($categories ?? [] as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $job->category_id ?? '') == $category->id)>{{ $category->name }} </option>
                                @endforeach
                                </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror </div>
                            @if ($isAdmin)
                            <div class="col-md-6">
                            <label for="employer_id" class="form-label"> Employer </label>
                            <select name="employer_id" id="employer_id"
                                    class="form-select @error('employer_id') is-invalid @enderror">
                                    <option value="">Select Employer</option>
                                    @foreach ($employers ?? [] as $employer)
                                    <option value="{{ $employer->id }}" @selected(old('employer_id', $job->employer_id ?? '') == $employer->id)>{{ $employer->company_name ?? $employer->name }} </option>
                                    @endforeach
                                </select>
                            @error('employer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror </div>
                            @endif
                            <div class="col-md-6">
                            <label for="vacancies" class="form-label"> Number of Vacancies </label>
                            <input type="number" name="vacancies" id="vacancies" class="form-control" value="{{ old('vacancies', $job->vacancies ?? 1) }}" min="1">
                        </div>
                        </div>
                </div>
                </div>
            <!-- Job Description -->
            <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0"> <i class="bi bi-file-text me-2 text-primary"></i> Job Description </h5>
                </div>
                    <div class="card-body">
                    <div class="mb-3">
                            <label for="description" class="form-label"> Job Description <span class="text-danger">*</span> </label>
                            <textarea name="description" id="description" rows="9"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Describe the job position, company and responsibilities...">{{ old('description', $job->description ?? '') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror </div>
                </div>
                </div>
            <!-- Employment Details -->
            <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0"> <i class="bi bi-person-workspace me-2 text-primary"></i> Employment
                            Details </h5>
                </div>
                    <div class="card-body">
                    <div class="row g-3">
                            <div class="col-md-6">
                            <label for="job_type" class="form-label"> Job Type <span class="text-danger">*</span> </label>
                            <select name="job_type" id="job_type" class="form-select" required>
                                    

                                @foreach (['Full Time', 'Part Time', 'Contract', 'Temporary', 'Internship', 'Freelance'] as $type)
                                    
                                    <option value="{{ $type }}" @selected(old('job_type', $job->job_type ?? 'Full Time') === $type)>
                                {{ $type }} </option>
                                    
                                @endforeach

                            
                                </select>
                        </div>
                            <div class="col-md-6">
                            <label for="workplace_type" class="form-label"> Workplace Type </label>
                            <select name="workplace_type" id="workplace_type" class="form-select">
                                    

                                @foreach (['On Site', 'Remote', 'Hybrid'] as $type)
                                    
                                    <option value="{{ $type }}" @selected(old('workplace_type', $job->workplace_type ?? 'On Site') === $type)>
                                {{ $type }} </option>
                                    
                                @endforeach

                            
                                </select>
                        </div>
                            <div class="col-md-6">
                            <label for="experience_level" class="form-label"> Experience Level </label>
                            <select name="experience_level" id="experience_level" class="form-select">
                                    <option value="">Select Experience Level</option>
                                    

                                @foreach (['Entry Level', 'Junior', 'Mid Level', 'Senior', 'Manager', 'Director'] as $level)
                                    
                                    <option value="{{ $level }}" @selected(old('experience_level', $job->experience_level ?? '') === $level)>
                                {{ $level }} </option>
                                    
                                @endforeach

                            
                                </select>
                        </div>
                            <div class="col-md-6">
                            <label for="education_level" class="form-label"> Education Level </label>
                            <select name="education_level" id="education_level" class="form-select">
                                    <option value="">Select Education Level</option>
                                    

                                @foreach (['High School', 'Diploma', 'Bachelor Degree', 'Master Degree', 'PhD', 'Not Required'] as $level)
                                    
                                    <option value="{{ $level }}" @selected(old('education_level', $job->education_level ?? '') === $level)>
                                {{ $level }} </option>
                                    
                                @endforeach

                            
                                </select>
                        </div>
                            <div class="col-md-6">
                            <label for="min_experience" class="form-label"> Minimum Experience (Years) </label>
                            <input type="number" name="min_experience" id="min_experience" class="form-control"
                                min="0" max="255"
                                value="{{ old('min_experience', $job->min_experience ?? '') }}">
                        </div>
                            <div class="col-md-6">
                            <label for="max_experience" class="form-label"> Maximum Experience (Years) </label>
                            <input type="number" name="max_experience" id="max_experience" class="form-control"
                                min="0" max="255"
                                value="{{ old('max_experience', $job->max_experience ?? '') }}">
                        </div>
                        </div>
                </div>
                </div>
        </div>
            <!-- Right Sidebar -->
            <div class="col-lg-4">
            <!-- Salary Details -->
            <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0"> <i class="bi bi-cash-stack me-2 text-primary"></i> Salary Information </h5>
                </div>
                    <div class="card-body">
                    <div class="row g-3">
                            <div class="col-md-6">
                            <label for="salary_min" class="form-label">Minimum Salary</label>
                            <input type="number" name="salary_min" id="salary_min" class="form-control"
                                min="0" step="0.01"
                                value="{{ old('salary_min', $job->salary_min ?? '') }}">
                        </div>
                            <div class="col-md-6">
                            <label for="salary_max" class="form-label">Maximum Salary</label>
                            <input type="number" name="salary_max" id="salary_max" class="form-control"
                                min="0" step="0.01"
                                value="{{ old('salary_max', $job->salary_max ?? '') }}">
                        </div>
                            <div class="col-md-6">
                            <label for="salary_currency" class="form-label">Currency</label>
                            <select name="salary_currency" id="salary_currency" class="form-select">
                                    

                                @foreach (['CAD', 'USD', 'INR', 'GBP', 'EUR', 'AUD'] as $currency)
                                    
                                    <option value="{{ $currency }}" @selected(old('salary_currency', $job->salary_currency ?? 'CAD') === $currency)>
                                {{ $currency }} </option>
                                    
                                @endforeach

                            
                                </select>
                        </div>
                            <div class="col-md-6">
                            <label for="salary_period" class="form-label">Salary Period</label>
                            <select name="salary_period" id="salary_period" class="form-select">
                                    

                                @foreach (['Hourly', 'Monthly', 'Yearly'] as $period)
                                    
                                    <option value="{{ $period }}" @selected(old('salary_period', $job->salary_period ?? 'Yearly') === $period)>
                                {{ $period }} </option>
                                    
                                @endforeach

                            
                                </select>
                        </div>
                            <div class="col-12">
                            <div class="form-check form-switch">
                                    <input type="hidden" name="show_salary" value="0">
                                    <input class="form-check-input" type="checkbox" name="show_salary" value="1"
                                    id="show_salary" @checked(old('show_salary', $job->
                                    show_salary ?? 1))>
                                    <label class="form-check-label" for="show_salary"> Display salary on job listing </label>
                                </div>
                        </div>
                        </div>
                </div>
                </div>
            <!-- Location -->
            <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0"> <i class="bi bi-geo-alt me-2 text-primary"></i> Job Location </h5>
                </div>
                    <div class="card-body">
                    <div class="row g-3">
                            <div class="col-12">
                            <label for="address" class="form-label">Street Address</label>
                            <input type="text" name="address" id="address" class="form-control"
                                value="{{ old('address', $job->address ?? '') }}">
                        </div>
                            <div class="col-md-6">
                            <label for="city" class="form-label">City</label>
                            <input type="text" name="city" id="city" class="form-control"
                                value="{{ old('city', $job->city ?? '') }}">
                        </div>
                            <div class="col-md-6">
                            <label for="state" class="form-label">Province</label>
                            <input type="text" name="state" id="state" class="form-control"
                                value="{{ old('state', $job->state ?? '') }}">
                        </div>
                            <div class="col-md-6">
                            <label for="country" class="form-label">Country</label>
                            <input type="text" name="country" id="country" class="form-control"
                                value="{{ old('country', $job->country ?? '') }}">
                        </div>
                            <div class="col-md-6">
                            <label for="postal_code" class="form-label">Postal Code</label>
                            <input type="text" name="postal_code" id="postal_code" class="form-control"
                                value="{{ old('postal_code', $job->postal_code ?? '') }}">
                        </div>
                        </div>
                </div>
                </div>
            @if ($isAdmin)
            <!-- Publishing Settings -->
            <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0"> <i class="bi bi-send me-2 text-primary"></i> Publishing Settings </h5>
                </div>
                    <div class="card-body">
                    <div class="mb-3">
                            <label for="status" class="form-label"> Job Status </label>
                            <select name="status" id="status" class="form-select">
                            

                                @foreach (['Draft', 'Pending', 'Published', 'Rejected', 'Closed', 'Expired'] as $status)
                                    
                            <option value="{{ $status }}" @selected(old('status', $job->status ?? 'Pending') === $status)>
                                {{ $status }} </option>
                            
                                @endforeach

                            
                        </select>
                        </div>
                    <div class="row g-3">
                            <div class="col-md-6">
                            <label for="published_at" class="form-label"> Publish Date </label>
                            <input type="datetime-local" name="published_at" id="published_at"
                                    class="form-control"
                                    value="{{ old('published_at', $isEdit && $job->published_at ? \Carbon\Carbon::parse($job->published_at)->format('Y-m-d\TH:i') : '') }}">
                        </div>
                            <div class="col-md-6">
                            <label for="expires_at" class="form-label"> Expiry Date </label>
                            <input type="datetime-local" name="expires_at" id="expires_at" class="form-control"
                                    value="{{ old('expires_at', $isEdit && $job->expires_at ? \Carbon\Carbon::parse($job->expires_at)->format('Y-m-d\TH:i') : '') }}">
                        </div>
                        </div>
                    <hr>
                    <div class="form-check form-switch mb-3">
                            <input type="hidden" name="is_featured" value="0">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                                id="is_featured" @checked(old('is_featured', $job->
                            is_featured ?? 0))>
                            <label class="form-check-label" for="is_featured"> Featured Job </label>
                        </div>
                    <div class="form-check form-switch mb-3">
                            <input type="hidden" name="is_urgent" value="0">
                            <input class="form-check-input" type="checkbox" name="is_urgent" value="1"
                                id="is_urgent" @checked(old('is_urgent', $job->
                            is_urgent ?? 0))>
                            <label class="form-check-label" for="is_urgent"> Urgent Hiring </label>
                        </div>
                    <hr>
                    <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"> <i class="bi bi-check-circle me-2"></i> {{ $isEdit ? 'Update Job' : 'Save Job' }} </button>
                        </div>
                </div>
                </div>
            @else
            <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                    <p class="text-muted small">Your job will be submitted for admin approval.</p>
                    <button type="submit" class="btn btn-primary w-100"> <i class="bi bi-check-circle me-2"></i> {{ $isEdit ? 'Update Job' : 'Submit Job for Approval' }} </button>
                </div>
                </div>
            @endif </div>
        </div>
</form>
