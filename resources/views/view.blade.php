@extends('layout/layout')

@section('content')
@if($posts->count())

<!-- Course Overview Section -->
<section class="my-5" id="courses">
    <div class="section-intro">
        <h2 class="section-title">ข้อมูลทั่วไป</h2>
        <p>หลักสูตรวิศวกรรมซอฟต์แวร์เป็นหลักสูตรที่ออกแบบมาเพื่อผลิตบัณฑิตที่มีความเชี่ยวชาญด้านการพัฒนาซอฟต์แวร์และเทคโนโลยีสารสนเทศ</p>
    </div>
    <div class="row g-4">
        @foreach ($posts as $post)
        @if ($post->main === '1')
        <div class="col-lg-12">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="row">
                        @if($post->image)
                        <div class="col-md-4 mb-3 mb-md-0">
                            <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded">
                        </div>
                        @endif
                        <div class="col-md-8">
                            <h3 class="card-title">{{ $post->title }}</h3>
                            <div class="card-text">
                                {!! nl2br(e($post->content)) !!}
                            </div>
                            @if($post->video_url)
                            <div class="mt-3">
                                <a href="{{ $post->video_url }}" target="_blank" class="btn btn-outline-primary">
                                    <i class="fas fa-play-circle"></i> ดูวิดีโอแนะนำ
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>

    <!-- Course Details -->
    <div class="row g-4 mt-4">
        <div class="col-md-6">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <h4 class="card-title">รายละเอียดหลักสูตร</h4>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-graduation-cap text-primary me-2"></i>
                            <strong>ชื่อปริญญาไทย:</strong> วิทยาศาสตรบัณฑิต (วิศวกรรมซอฟต์แวร์)
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-graduation-cap text-primary me-2"></i>
                            <strong>ชื่อปริญญาอังกฤษ:</strong> Bachelor of Science (Software Engineering)
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-book text-primary me-2"></i>
                            <strong>รูปแบบหลักสูตร:</strong> ระดับปริญญาตรี หลักสูตร 4 ปี
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-credit-card text-primary me-2"></i>
                            <strong>หน่วยกิต:</strong> ไม่น้อยกว่า 128 หน่วยกิต
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-language text-primary me-2"></i>
                            <strong>ภาษาที่ใช้:</strong> ไทย/English
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-money-bill-wave text-primary me-2"></i>
                            <strong>ค่าเรียน:</strong> 11,400 บาท/เทอม
                        </li>
                    </ul>
                    <div class="mt-3">
                        <a href="#" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i> ดาวน์โหลดรายละเอียด
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <h4 class="card-title">สถิติหลักสูตร</h4>
                    <div class="row g-4">
                        <div class="col-md-6 mb-4">
                            <div class="stat-card">
                                <div class="stat-number">4</div>
                                <div class="stat-label">ปีการศึกษา</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="stat-card">
                                <div class="stat-number">128</div>
                                <div class="stat-label">หน่วยกิต</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="stat-card">
                                <div class="stat-number">50+</div>
                                <div class="stat-label">รายวิชา</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <div class="stat-card">
                                <div class="stat-number">95%</div>
                                <div class="stat-label">อัตราการจ้างงาน</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Career Options Section -->
<section class="my-5">
    <div class="section-intro">
        <h2 class="section-title">อาชีพหลังสำเร็จการศึกษา</h2>
        <p>บัณฑิตที่สำเร็จการศึกษาจากหลักสูตรนี้สามารถประกอบอาชีพในหลากหลายตำแหน่ง</p>
    </div>
    <div class="row g-4">
        @foreach ($posts as $post)
        @if ($post->main === '2' && $post->category === 'career')
        <div class="col-md-6">
            <div class="career-option">
                <h4 class="fw-bold">
                    <i class="fas fa-chevron-circle-right"></i> {{ $post->title }}
                </h4>
                <p>{{ $post->content }}</p>
            </div>
        </div>
        @endif
        @endforeach
    </div>
</section>

<!-- Faculty Section -->
<section class="my-5">
    <div class="section-intro">
        <h2 class="section-title">อาจารย์ประจำหลักสูตร</h2>
        <p>ทีมอาจารย์ผู้ทรงคุณวุฒิที่มีประสบการณ์ในวงการวิศวกรรมซอฟต์แวร์</p>
    </div>
    <div class="row g-4">
        @foreach ($posts as $post)
        @if ($post->main === '3' && $post->category !== 'research' && $post->category !== 'publication' && $post->category !== 'guest_speaker')
        <div class="col-sm-6 col-md-4 col-lg-2-4">
            <div class="card card-custom text-center h-100">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="teacher-img">
                @endif
                <div class="card-body d-flex flex-column">
                    <h4 class="card-title fw-bold">{{ $post->title }}</h4>
                    @if($post->position)
                    <p class="text-muted small">{{ $post->position }}</p>
                    @endif
                    <p class="card-text flex-grow-1">{{ Str::limit($post->content, 100) }}</p>
                    <a href="{{ route('public.show', $post) }}" class="btn btn-primary btn-sm mt-auto">ดูรายละเอียด</a>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
</section>

<!-- Special Faculty/Researchers Section -->
<section class="my-5">
    <div class="section-intro">
        <h2 class="section-title">อาจารย์พิเศษและนักวิจัย</h2>
        <p>ผู้เชี่ยวชาญจากอุตสาหกรรมและนักวิจัยที่มีประสบการณ์เฉพาะทาง</p>
    </div>
    <div class="row g-4">
        @foreach ($posts as $post)
        @if ($post->main === '3' && ($post->category === 'guest_speaker' || $post->category === 'research'))
        <div class="col-md-6 col-lg-4">
            <div class="card card-custom h-100">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="card-img-top">
                @endif
                <div class="card-body d-flex flex-column">
                    <h4 class="card-title fw-bold">{{ $post->title }}</h4>
                    @if($post->position)
                    <p class="text-muted small">{{ $post->position }}</p>
                    @endif
                    <p class="card-text flex-grow-1">{{ Str::limit($post->content, 120) }}</p>
                    <a href="{{ route('public.show', $post) }}" class="btn btn-primary btn-sm mt-auto">ดูรายละเอียด</a>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
</section>

<!-- Laboratory Section -->
<section class="my-5">
    <div class="section-intro">
        <h2 class="section-title">ห้องปฏิบัติการ</h2>
        <p>ห้องปฏิบัติการที่ทันสมัยสำหรับการเรียนรู้และพัฒนาโปรเจกต์</p>
    </div>
    <div class="row g-4">
        @foreach ($posts as $post)
        @if ($post->main === '2' && $post->category === 'lab')
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom h-100">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="card-img-top">
                @endif
                <div class="card-body">
                    <h4 class="card-title fw-bold">{{ $post->title }}</h4>
                    <p class="card-text">{{ $post->content }}</p>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
</section>

<!-- Student Highlights Section -->
<section class="my-5">
    <div class="section-intro">
        <h2 class="section-title">กิจกรรมเด่น</h2>
        <p>กิจกรรมที่น่าสนใจของนักศึกษาในสาขา</p>
    </div>
    <div class="row g-4">
        @foreach ($posts as $post)
        @if ($post->main === '4')
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom h-100">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="card-img-top">
                @endif
                <div class="card-body d-flex flex-column">
                    <h4 class="card-title fw-bold">{{ $post->title }}</h4>
                    @if($post->event_date)
                    <p class="text-muted small"><i class="far fa-calendar-alt me-1"></i> {{ $post->event_date }}</p>
                    @endif
                    <p class="card-text flex-grow-1">{{ Str::limit($post->content, 100) }}</p>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
</section>

<!-- Alumni Section -->
<section class="my-5">
    <div class="section-intro">
        <h2 class="section-title">ศิษย์เก่าเด่น</h2>
        <p>ศิษย์เก่าที่ประสบความสำเร็จในสายงานของตนเอง</p>
    </div>
    <div class="row g-4">
        @foreach ($posts as $post)
        @if ($post->main === '5')
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom h-100">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="card-img-top">
                @endif
                <div class="card-body d-flex flex-column">
                    <h4 class="card-title fw-bold">{{ $post->title }}</h4>
                    @if($post->position)
                    <p class="text-muted small">{{ $post->position }}</p>
                    @endif
                    @if($post->role)
                    <p class="small text-accent"><i class="fas fa-user-tag me-1"></i> {{ $post->role }}</p>
                    @endif
                    <p class="card-text flex-grow-1">{{ Str::limit($post->content, 100) }}</p>
                    <a href="{{ route('public.show', $post) }}" class="btn btn-primary btn-sm mt-auto">ดูรายละเอียด</a>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
</section>

<!-- Video Gallery Section -->
<section class="my-5">
    <div class="section-intro">
        <h2 class="section-title">วิดีโอแนะนำหลักสูตร</h2>
        <p>วิดีโอแนะนำหลักสูตรและกิจกรรมที่น่าสนใจ</p>
    </div>
    <div class="row g-4">
        @foreach ($posts as $post)
        @if ($post->video_url && $post->main !== '1')
        <div class="col-md-6 col-lg-4">
            <div class="card card-custom h-100">
                @if($post->image)
                <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="card-img-top">
                @endif
                <div class="card-body d-flex flex-column">
                    <h4 class="card-title fw-bold">{{ $post->title }}</h4>
                    <div class="mt-auto">
                        <a href="{{ $post->video_url }}" target="_blank" class="btn btn-danger btn-sm me-2">
                            <i class="fab fa-youtube"></i> ดูวิดีโอ
                        </a>
                        <a href="{{ route('public.show', $post) }}" class="btn btn-primary btn-sm">
                            ดูรายละเอียด
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
</section>

@else
<div class="alert alert-info text-center">
    <h4>ไม่พบข้อมูล</h4>
    <p>ขณะนี้ยังไม่มีข้อมูลที่แสดงได้</p>
</div>
@endif
@endsection