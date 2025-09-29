@extends('layout/layout')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            <i class="fas fa-tachometer-alt me-2"></i>User Dashboard
        </h1>
        <div>
            <a href="{{ route('home') }}" class="btn btn-outline-primary">
                <i class="fas fa-home me-1"></i> กลับหน้าเว็บไซต์
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-user me-2"></i>Welcome, {{ Auth::user()->name }}!
                    </h4>
                </div>
                <div class="card-body">
                    <p class="lead">You are successfully logged in as a general user.</p>
                    <p>This is a sample dashboard page that is only accessible to authenticated users.</p>

                    <div class="mt-4">
                        <h5>Available Actions:</h5>
                        <ul>
                            <li>Browse course information</li>
                            <li>View instructor profiles</li>
                            <li>See student work and alumni success stories</li>
                            <li>Watch course-related videos</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-custom {
        border-radius: 10px;
        border: none;
    }
</style>
@endsection