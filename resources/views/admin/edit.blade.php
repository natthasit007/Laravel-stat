@extends('layout/layout')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-primary">
            <i class="fas fa-edit me-2"></i>Edit Post
        </h1>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Posts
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
                <i class="fas fa-file-alt me-2"></i>Edit Post Information
            </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                <i class="fas fa-heading me-1"></i>Title
                            </label>
                            <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" class="form-control form-control-lg" required>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">
                                <i class="fas fa-align-left me-1"></i>Content
                            </label>
                            <textarea name="content" id="content" class="form-control" rows="8" required>{{ old('content', $post->content) }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-4">
                        @if($post->image)
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-image me-1"></i>Current Image
                            </label>
                            <div>
                                <img src="{{ asset($post->image) }}" alt="Current image" class="img-thumbnail w-100" style="height: 200px; object-fit: cover;">
                            </div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-file-upload me-1"></i>Upload New Image
                            </label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <div class="form-text">Leave empty to keep current image. Upload a new image file (JPG, PNG, GIF, etc.) to replace.</div>
                        </div>

                        <div class="mb-3">
                            <label for="main" class="form-label">
                                <i class="fas fa-folder me-1"></i>Category
                            </label>
                            <select name="main" id="main" class="form-select form-select-lg" required>
                                <option value="">Select Category</option>
                                <option value="1" {{ old('main', $post->main) == '1' ? 'selected' : '' }}>ภาพรวมหลักสูตร</option>
                                <option value="2" {{ old('main', $post->main) == '2' ? 'selected' : '' }}>กิจกรรมล่าสุด</option>
                                <option value="3" {{ old('main', $post->main) == '3' ? 'selected' : '' }}>อาจารย์ผู้สอน</option>
                                <option value="4" {{ old('main', $post->main) == '4' ? 'selected' : '' }}>ผลงานนักศึกษา</option>
                                <option value="5" {{ old('main', $post->main) == '5' ? 'selected' : '' }}>ศิษย์เก่าเด่น</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">
                                <i class="fas fa-tags me-1"></i>Specific Category
                            </label>
                            <input type="text" name="category" id="category" class="form-control" value="{{ old('category', $post->category) }}">
                            <div class="form-text">For instructors: research, publication, etc. For activities: specific type.</div>
                        </div>

                        <div class="mb-3">
                            <label for="position" class="form-label">
                                <i class="fas fa-briefcase me-1"></i>Position/Role
                            </label>
                            <input type="text" name="position" id="position" class="form-control" value="{{ old('position', $post->position) }}">
                            <div class="form-text">For instructors: their position. For alumni: their role.</div>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">
                                <i class="fas fa-user-tag me-1"></i>Role
                            </label>
                            <input type="text" name="role" id="role" class="form-control" value="{{ old('role', $post->role) }}">
                            <div class="form-text">For alumni: their role in activities.</div>
                        </div>

                        <div class="mb-3">
                            <label for="event_date" class="form-label">
                                <i class="far fa-calendar-alt me-1"></i>Event Date
                            </label>
                            <input type="date" name="event_date" id="event_date" class="form-control" value="{{ old('event_date', $post->event_date) }}">
                            <div class="form-text">Date of the event or activity.</div>
                        </div>

                        <div class="mb-3">
                            <label for="video_url" class="form-label">
                                <i class="fas fa-video me-1"></i>Video URL
                            </label>
                            <input type="url" name="video_url" id="video_url" class="form-control" value="{{ old('video_url', $post->video_url) }}">
                            <div class="form-text">Embed YouTube or other video platform URLs.</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Update Post
                    </button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary btn-lg">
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