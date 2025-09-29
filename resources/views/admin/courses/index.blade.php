@extends('layout/layout')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            <i class="fas fa-graduation-cap me-2"></i>Course Management
        </h1>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus-circle me-2"></i>Add New Course
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card card-custom shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">
                <i class="fas fa-list me-2"></i>Course List
            </h4>
        </div>
        <div class="card-body">
            @if($courses->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Thai Name</th>
                            <th>English Name</th>
                            <th>Credits</th>
                            <th>Tuition</th>
                            <th>Language</th>
                            <th>Course Year</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name_th }}</td>
                            <td>{{ $course->name_en }}</td>
                            <td>{{ $course->credits }}</td>
                            <td>{{ number_format($course->tuition) }} THB</td>
                            <td>
                                <span class="badge bg-primary">{{ $course->language }}</span>
                            </td>
                            <td>{{ $course->course_year }}</td>
                            <td>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-info btn-sm" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this course?\nThis action cannot be undone.')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No courses found</h4>
                <p class="text-muted">Create your first course by clicking the "Add New Course" button above.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .card-custom {
        border-radius: 10px;
        border: none;
    }

    .table th {
        font-weight: 600;
    }

    .btn-sm {
        padding: 5px 10px;
    }
</style>
@endsection