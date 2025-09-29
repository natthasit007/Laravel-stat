@extends('layout/layout')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            <i class="fas fa-newspaper me-2"></i>All Posts
        </h1>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus-circle me-2"></i>Create New Post
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($posts->count())
    <div class="card card-custom shadow-sm mb-4">
        <div class="card-header bg-white">
            <h4 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filter Posts
            </h4>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-primary {{ !request()->main ? 'active' : '' }}">
                    <i class="fas fa-list me-1"></i>All Posts
                </a>
                <a href="{{ route('admin.posts.index', ['main' => '1']) }}" class="btn btn-outline-primary {{ request()->main == '1' ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap me-1"></i>Course Overview
                </a>
                <a href="{{ route('admin.posts.index', ['main' => '2']) }}" class="btn btn-outline-primary {{ request()->main == '2' ? 'active' : '' }}">
                    <i class="fas fa-star me-1"></i>Activities
                </a>
                <a href="{{ route('admin.posts.index', ['main' => '3']) }}" class="btn btn-outline-primary {{ request()->main == '3' ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher me-1"></i>Instructors
                </a>
                <a href="{{ route('admin.posts.index', ['main' => '4']) }}" class="btn btn-outline-primary {{ request()->main == '4' ? 'active' : '' }}">
                    <i class="fas fa-trophy me-1"></i>Student Work
                </a>
                <a href="{{ route('admin.posts.index', ['main' => '5']) }}" class="btn btn-outline-primary {{ request()->main == '5' ? 'active' : '' }}">
                    <i class="fas fa-users me-1"></i>Alumni
                </a>
            </div>
        </div>
    </div>

    @php
    $filteredPosts = $posts;
    if(request()->main) {
    $filteredPosts = $posts->where('main', request()->main);
    }
    @endphp

    @if(request()->main)
    @php
    $sectionTitles = [
    '1' => 'ภาพรวมหลักสูตร',
    '2' => 'กิจกรรมที่น่าสนใจ',
    '3' => 'อาจารย์ผู้สอน',
    '4' => 'ผลงานนักศึกษา',
    '5' => 'ศิษย์เก่าเด่น'
    ];
    $sectionTitle = $sectionTitles[request()->main] ?? 'Posts';
    @endphp
    <h2 class="section-title mb-4">{{ $sectionTitle }}</h2>
    @else
    <h2 class="section-title mb-4">All Posts</h2>
    @endif

    @if($filteredPosts->count())
    <div class="row g-4">
        @foreach ($filteredPosts as $post)
        <div class="col-md-6 col-lg-4">
            <div class="card card-custom h-100">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="card-img-top">
                @endif
                <div class="card-body d-flex flex-column">
                    <h4 class="card-title fw-bold">{{ $post->title }}</h4>

                    @if($post->position)
                    <p class="text-muted small mb-1"><i class="fas fa-briefcase me-1"></i> {{ $post->position }}</p>
                    @endif

                    @if($post->role)
                    <p class="text-muted small mb-1"><i class="fas fa-user-tag me-1"></i> {{ $post->role }}</p>
                    @endif

                    @if($post->category)
                    <span class="badge bg-primary mb-2">{{ $post->category }}</span>
                    @endif

                    @if($post->event_date)
                    <p class="text-muted small mb-2"><i class="far fa-calendar-alt me-1"></i> {{ $post->event_date }}</p>
                    @endif

                    <p class="card-text flex-grow-1">{{ Str::limit($post->content, 100) }}</p>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('admin.posts.show', $post) }}" class="btn btn-info btn-sm" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this post?\nThis action cannot be undone.')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
        <h4 class="text-muted">No posts found</h4>
        <p class="text-muted">Create your first post by clicking the "Create New Post" button above.</p>
    </div>
    @endif

    @else
    <div class="text-center py-5">
        <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
        <h4 class="text-muted">No posts in system</h4>
        <p class="text-muted">Create your first post by clicking the "Create New Post" button above.</p>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-lg mt-3">
            <i class="fas fa-plus-circle me-2"></i>Create New Post
        </a>
    </div>
    @endif
</div>

<style>
    .card-custom {
        border-radius: 10px;
        border: none;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .card-img-top {
        height: 200px;
        object-fit: cover;
    }

    .teacher-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--secondary-color);
        margin: 0 auto 1rem;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .section-title {
        font-weight: 700;
        border-bottom: 3px solid var(--primary-color);
        padding-bottom: 0.75rem;
        position: relative;
    }

    .section-title::after {
        content: "";
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100px;
        height: 3px;
        background-color: var(--accent-color);
    }

    .btn-sm {
        padding: 5px 10px;
    }

    .btn-outline-primary.active {
        background-color: var(--primary-color);
        color: white;
    }
</style>
@endsection