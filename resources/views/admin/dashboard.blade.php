@extends('layout/layout')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
        </h1>
        <div>
            <a href="{{ route('home') }}" class="btn btn-outline-primary">
                <i class="fas fa-home me-1"></i> กลับหน้าเว็บไซต์
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card border-primary h-100 card-hover">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>Courses
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Add, edit, and delete course information.</p>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-primary w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-success h-100 card-hover">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-briefcase me-2"></i>Careers
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Manage post-course career information.</p>
                    <a href="{{ route('admin.careers.index') }}" class="btn btn-success w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-info h-100 card-hover">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Instructors
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Add, edit, and delete instructor information.</p>
                    <a href="{{ route('admin.instructors.index') }}" class="btn btn-info w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning h-100 card-hover">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-flask me-2"></i>Laboratories
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Manage laboratory information and photos.</p>
                    <a href="{{ route('admin.laboratories.index') }}" class="btn btn-warning w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-3">
            <div class="card border-danger h-100 card-hover">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-trophy me-2"></i>Activities
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Manage student highlights and activities.</p>
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-danger w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-secondary h-100 card-hover">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-tie me-2"></i>Instructor Portfolio
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Manage instructor contributions and work.</p>
                    <a href="{{ route('admin.instructor-portfolios.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-dark h-100 card-hover">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-graduate me-2"></i>Student Portfolio
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Manage student portfolios and projects.</p>
                    <a href="{{ route('admin.student-portfolios.index') }}" class="btn btn-dark w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-primary h-100 card-hover">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>Alumni
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Manage alumni information and roles.</p>
                    <a href="{{ route('admin.alumnis.index') }}" class="btn btn-primary w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-3">
            <div class="card border-success h-100 card-hover">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-video me-2"></i>Featured Videos
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Manage featured video links and settings.</p>
                    <a href="{{ route('admin.featured-videos.index') }}" class="btn btn-success w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-info h-100 card-hover">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-newspaper me-2"></i>Posts
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Manage existing posts and content.</p>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-info w-100">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-hover {
        transition: all 0.3s ease;
        border-radius: 10px;
        overflow: hidden;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .card-header {
        font-weight: 600;
    }
</style>
@endsection