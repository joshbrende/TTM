@extends('layouts.app')

@section('title', 'TTM Group - AI Training Excellence')

@section('content')
<!-- Begin hero section -->
<section class="tt-page-header" style="min-height: 70vh; display: flex; align-items: center;">
    <div class="tt-page-header-inner">
        <div class="tt-page-header-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h1 class="tt-page-header-title" style="font-size: 3.5rem; margin-bottom: 1rem;">
                            Welcome to TTM Group LMS
                        </h1>
                        <p class="tt-page-header-text" style="font-size: 1.25rem; margin-bottom: 2rem;">
                            Transform your career with cutting-edge AI education
                        </p>
                        <div class="tt-hero-buttons">
                            <a href="{{ route('courses.index') }}" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-graduation-cap"></i> Browse Courses
                            </a>
                            @guest
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                                    <i class="fas fa-user-plus"></i> Get Started
                                </a>
                            @else
                                <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-lg">
                                    <i class="fas fa-book"></i> My Courses
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End hero section -->

<!-- Begin features section -->
<section class="tt-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2>Why Choose TTM Group?</h2>
                <p class="lead">Premier AI training institution in Johannesburg, South Africa</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="tt-feature-card text-center">
                    <div class="tt-feature-icon mb-3">
                        <i class="fas fa-brain fa-3x text-primary"></i>
                    </div>
                    <h4>Expert Instructors</h4>
                    <p>Learn from industry-leading AI experts with real-world experience</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="tt-feature-card text-center">
                    <div class="tt-feature-icon mb-3">
                        <i class="fas fa-certificate fa-3x text-primary"></i>
                    </div>
                    <h4>Certified Courses</h4>
                    <p>Earn certificates upon completion of our comprehensive courses</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="tt-feature-card text-center">
                    <div class="tt-feature-icon mb-3">
                        <i class="fas fa-users fa-3x text-primary"></i>
                    </div>
                    <h4>Interactive Learning</h4>
                    <p>Engage with quizzes, assignments, and hands-on projects</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End features section -->
@endsection
