@extends('layout/layout')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            <i class="fas fa-edit me-2"></i>Edit Course
        </h1>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Courses
        </a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i><strong>Whoops!</strong> There were some problems with your input.
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card card-custom shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">
                <i class="fas fa-graduation-cap me-2"></i>Edit Course Information
            </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.courses.update', $course) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name_th" class="form-label">
                            <i class="fas fa-language me-1"></i>Thai Name
                        </label>
                        <input type="text" name="name_th" id="name_th" class="form-control form-control-lg" value="{{ old('name_th', $course->name_th) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="name_en" class="form-label">
                            <i class="fas fa-globe-americas me-1"></i>English Name
                        </label>
                        <input type="text" name="name_en" id="name_en" class="form-control form-control-lg" value="{{ old('name_en', $course->name_en) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="credits" class="form-label">
                            <i class="fas fa-graduation-cap me-1"></i>Credits
                        </label>
                        <input type="number" name="credits" id="credits" class="form-control form-control-lg" value="{{ old('credits', $course->credits) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="tuition" class="form-label">
                            <i class="fas fa-money-bill-wave me-1"></i>Tuition (THB)
                        </label>
                        <input type="number" step="0.01" name="tuition" id="tuition" class="form-control form-control-lg" value="{{ old('tuition', $course->tuition) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="course_year" class="form-label">
                            <i class="fas fa-calendar-alt me-1"></i>Course Year
                        </label>
                        <input type="number" name="course_year" id="course_year" class="form-control form-control-lg" value="{{ old('course_year', $course->course_year) }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="language" class="form-label">
                        <i class="fas fa-comments me-1"></i>Language
                    </label>
                    <input type="text" name="language" id="language" class="form-control form-control-lg" value="{{ old('language', $course->language) }}" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Update Course
                    </button>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary btn-lg">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .card-custom {
        border-radius: 10px;
        border: none;
    }

    .form-control-lg {
        padding: 12px 15px;
    }

    .form-label {
        font-weight: 500;
    }
</style>
@endsection