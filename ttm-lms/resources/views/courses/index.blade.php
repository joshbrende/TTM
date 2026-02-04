@extends('layouts.app')

@section('title', 'All Courses - TTM Group LMS')

@section('description', 'Browse all available AI training courses at TTM Group')

@section('content')
<!-- Begin page header -->
<section class="tt-page-header">
    <div class="tt-page-header-inner">
        <div class="tt-page-header-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="tt-page-header-title">All Courses</h1>
                        <p class="tt-page-header-text">Explore our comprehensive AI training programs</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End page header -->

<!-- Begin courses section -->
<section class="tt-section">
    <div class="container">
        <!-- Search and filter -->
        <div class="row mb-5">
            <div class="col-md-12">
                <form method="GET" action="{{ route('courses.index') }}" class="tt-search-form">
                    <div class="row">
                        <div class="col-md-8">
                            <input type="text" name="search" class="form-control" placeholder="Search courses..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Courses grid -->
        <div class="row">
            @forelse($courses as $course)
                <div class="col-md-4 mb-4">
                    <div class="tt-card">
                        <div class="tt-card-image">
                            @if($course->featured_image)
                                <img src="{{ asset('storage/' . $course->featured_image) }}" alt="{{ $course->title }}">
                            @else
                                <img src="{{ asset('../assets/img/portfolio/img2.jpg') }}" alt="{{ $course->title }}">
                            @endif
                            @if($course->isFree())
                                <span class="tt-badge tt-badge-free">Free</span>
                            @else
                                <span class="tt-badge tt-badge-paid">R{{ number_format($course->price, 2) }}</span>
                            @endif
                        </div>
                        <div class="tt-card-content">
                            <h3 class="tt-card-title">
                                <a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a>
                            </h3>
                            <p class="tt-card-text">{{ Str::limit($course->short_description ?? $course->description, 100) }}</p>
                            <div class="tt-card-meta">
                                <span><i class="fas fa-user"></i> {{ $course->instructor->name }}</span>
                                <span><i class="fas fa-users"></i> {{ $course->enrollment_count }} students</span>
                                @if($course->rating > 0)
                                    <span><i class="fas fa-star"></i> {{ number_format($course->rating, 1) }}</span>
                                @endif
                            </div>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-primary btn-sm mt-3">View Course</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-12">
                    <div class="alert alert-info">
                        <p>No courses found. Check back soon!</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="row mt-5">
            <div class="col-md-12">
                {{ $courses->links() }}
            </div>
        </div>
    </div>
</section>
<!-- End courses section -->
@endsection
