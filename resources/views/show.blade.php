@extends('layout/layout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card card-custom shadow-sm">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="card-img-top post-image">
                @endif
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h1 class="card-title fw-bold text-primary">{{ $post->title }}</h1>
                        <a href="{{ route('home') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-1"></i> กลับหน้าหลัก
                        </a>
                    </div>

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

                    <div class="mb-3">
                        <span class="badge bg-primary">
                            <i class="fas fa-folder me-1"></i>{{ $category }}
                        </span>
                    </div>

                    <div class="row mb-3">
                        @if($post->position)
                        <div class="col-md-6 mb-2">
                            <p class="text-muted mb-1">
                                <i class="fas fa-briefcase me-2"></i><strong>ตำแหน่ง:</strong> {{ $post->position }}
                            </p>
                        </div>
                        @endif

                        @if($post->role)
                        <div class="col-md-6 mb-2">
                            <p class="text-muted mb-1">
                                <i class="fas fa-user-tag me-2"></i><strong>บทบาท:</strong> {{ $post->role }}
                            </p>
                        </div>
                        @endif

                        @if($post->category)
                        <div class="col-md-6 mb-2">
                            <p class="text-muted mb-1">
                                <i class="fas fa-tag me-2"></i><strong>หมวดหมู่ย่อย:</strong> {{ $post->category }}
                            </p>
                        </div>
                        @endif

                        @if($post->event_date)
                        <div class="col-md-6 mb-2">
                            <p class="text-muted mb-1">
                                <i class="far fa-calendar-alt me-2"></i><strong>วันที่:</strong> {{ $post->event_date }}
                            </p>
                        </div>
                        @endif
                    </div>

                    <div class="card-text content-section">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    @if($post->video_url)
                    <div class="mt-5">
                        <h4 class="fw-bold mb-3">
                            <i class="fas fa-video me-2 text-danger"></i>วิดีโอ
                        </h4>
                        <div class="ratio ratio-16x9">
                            <iframe src="{{ $post->video_url }}" title="{{ $post->title }}" allowfullscreen class="rounded"></iframe>
                        </div>
                    </div>
                    @endif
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
    }

    .badge {
        font-size: 1rem;
    }
</style>
@endsection