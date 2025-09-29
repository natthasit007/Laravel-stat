@extends('layout/layout')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            <i class="fas fa-file-alt me-2"></i>Post Details
        </h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Posts
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card card-custom shadow-sm">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="card-img-top post-image">
                @endif
                <div class="card-body">
                    <h1 class="card-title fw-bold text-primary mb-3">{{ $post->title }}</h1>

                    @php
                    $categories = [
                    '1' => 'ภาพรวมหลักสูตร',
                    '2' => 'กิจกรรมที่น่าสนใจ',
                    '3' => 'อาจารย์ผู้สอน',
                    '4' => 'ผลงานนักศึกษา',
                    '5' => 'ศิษย์เก่าเด่น'
                    ];
                    $category = $categories[$post->main] ?? 'ไม่ระบุ';
                    @endphp

                    <div class="mb-4">
                        <span class="badge bg-primary">
                            <i class="fas fa-folder me-1"></i>{{ $category }}
                        </span>
                    </div>

                    <div class="row mb-4">
                        @if($post->position)
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Position/Role</label>
                            <p class="fw-bold">{{ $post->position }}</p>
                        </div>
                        @endif

                        @if($post->role)
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Role</label>
                            <p class="fw-bold">{{ $post->role }}</p>
                        </div>
                        @endif

                        @if($post->category)
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Specific Category</label>
                            <p class="fw-bold">
                                <span class="badge bg-info">{{ $post->category }}</span>
                            </p>
                        </div>
                        @endif

                        @if($post->event_date)
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Event Date</label>
                            <p class="fw-bold">{{ $post->event_date }}</p>
                        </div>
                        @endif

                        @if($post->video_url)
                        <div class="col-md-12 mb-3">
                            <label class="text-muted">Video URL</label>
                            <p class="fw-bold">
                                <a href="{{ $post->video_url }}" target="_blank" class="text-decoration-none">
                                    <i class="fas fa-external-link-alt me-1"></i>{{ $post->video_url }}
                                </a>
                            </p>
                        </div>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label class="text-muted">Content</label>
                        <div class="content-section">
                            {!! nl2br(e($post->content)) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-custom {
        border-radius: 15px;
        border: none;
        overflow: hidden;
    }

    .post-image {
        height: 400px;
        object-fit: cover;
    }

    .content-section {
        font-size: 1.1rem;
        line-height: 1.8;
        padding: 1rem;
        background-color: #f8f9fa;
        border-radius: 8px;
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