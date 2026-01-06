@extends('layouts.app')

@section('title', 'Add New Project')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Add New Project</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ url('/projects') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">
                                Project Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" id="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}"
                                   placeholder="e.g. Build a Social Network">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" id="description" rows="6"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Describe your project idea, goals, tech stack...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="skills_required" class="form-label fw-bold">
                                Required Skills <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="skills_required" id="skills_required"
                                   class="form-control @error('skills_required') is-invalid @enderror"
                                   value="{{ old('skills_required') }}"
                                   placeholder="e.g. Laravel, Vue.js, Tailwind, MySQL">
                            @error('skills_required')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Separate skills with commas (optional)</div>
                        </div>

                        <div class="mb-4">
                            <label for="max_members" class="form-label fw-bold">
                                Max Team Members <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="max_members" id="max_members"
                                   min="1" max="50"
                                   class="form-control @error('max_members') is-invalid @enderror"
                                   value="{{ old('max_members') }}">
                            @error('max_members')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid d-md-flex justify-content-md-end gap-2">
                            <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-lg">Create Project</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection