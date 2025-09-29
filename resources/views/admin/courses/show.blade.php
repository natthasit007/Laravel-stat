@extends('layout/layout')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            <i class="fas fa-graduation-cap me-2"></i>Course Details
        </h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Courses
            </a>
        </div>
    </div>

    <div class="card card-custom shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="fas fa-info-circle me-2"></i>Course Information
            </h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted">Thai Name</label>
                    <h5>{{ $course->name_th }}</h5>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted">English Name</label>
                    <h5>{{ $course->name_en }}</h5>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="text-muted">Credits</label>
                    <h5>
                        <span class="badge bg-primary">{{ $course->credits }} Credits</span>
                    </h5>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted">Tuition</label>
                    <h5>{{ number_format($course->tuition) }} THB</h5>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted">Course Year</label>
                    <h5>{{ $course->course_year }}</h5>
                </div>
            </div>

            <div class="mb-3">
                <label class="text-muted">Language</label>
                <h5>
                    <span class="badge bg-info">{{ $course->language }}</span>
                </h5>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-lg" onclick="return confirm('Are you sure you want to delete this course?\nThis action cannot be undone.')">
                <i class="fas fa-trash-alt me-2"></i>Delete Course
            </button>
        </form>
    </div>
</div>

<style>
    .card-custom {
        border-radius: 10px;
        border: none;
    }

    .badge {
        font-size: 1rem;
    }

    label {
        font-weight: 600;
        font-size: 0.9rem;
    }
</style>
@endsection