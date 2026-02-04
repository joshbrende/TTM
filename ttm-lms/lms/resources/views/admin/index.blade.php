@extends('layouts.app')

@section('title', 'Admin Dashboard - Course Code Management')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
@endpush

@section('content')
<!-- =======================
///// Begin tt-page-header /////
============================ -->
<div class="tt-page-header tt-page-header-style-01">
    <div class="tt-section-inner">
        <div class="tt-page-header-content">
            <h1 class="tt-page-header-title">Admin Dashboard</h1>
            <div class="tt-page-header-description">
                <p>Manage course verification codes</p>
            </div>
        </div>
    </div>
</div>
<!-- End tt-page-header -->

<!-- =======================
///// Begin tt-section /////
============================ -->
<div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120">
    <div class="tt-section-inner tt-wrap">
        
        <!-- Statistics Cards -->
        <div class="tt-row margin-bottom-60">
            <div class="tt-col-md-3">
                <div class="tt-dashboard-stat-card">
                    <div class="tt-dashboard-stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="tt-dashboard-stat-content">
                        <h3>{{ $courses->count() }}</h3>
                        <p>Total Courses</p>
                    </div>
                </div>
            </div>
            <div class="tt-col-md-3">
                <div class="tt-dashboard-stat-card">
                    <div class="tt-dashboard-stat-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="tt-dashboard-stat-content">
                        <h3>{{ $totalCodes }}</h3>
                        <p>Total Codes</p>
                    </div>
                </div>
            </div>
            <div class="tt-col-md-3">
                <div class="tt-dashboard-stat-card">
                    <div class="tt-dashboard-stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="tt-dashboard-stat-content">
                        <h3>{{ $usedCodes }}</h3>
                        <p>Used Codes</p>
                    </div>
                </div>
            </div>
            <div class="tt-col-md-3">
                <div class="tt-dashboard-stat-card">
                    <div class="tt-dashboard-stat-icon">
                        <i class="fas fa-unlock"></i>
                    </div>
                    <div class="tt-dashboard-stat-content">
                        <h3>{{ $activeCodes }}</h3>
                        <p>Active Codes</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses List -->
        <div class="tt-box tt-box-border">
            <div class="tt-box-content">
                <h2 class="margin-bottom-30">Courses</h2>
                
                @if(session('success'))
                    <div class="alert alert-success margin-bottom-20">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if($courses->count() > 0)
                    <div class="tt-table-responsive">
                        <table class="tt-table">
                            <thead>
                                <tr>
                                    <th>Course Title</th>
                                    <th>Codes Generated</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courses as $course)
                                    <tr>
                                        <td>
                                            <strong>{{ $course->title }}</strong>
                                        </td>
                                        <td>{{ $course->codes_count ?? 0 }}</td>
                                        <td>
                                            @if($course->status === 'published')
                                                <span class="badge badge-success">Published</span>
                                            @else
                                                <span class="badge badge-secondary">Draft</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.codes', $course) }}" class="tt-btn tt-btn-primary tt-btn-sm">
                                                <span>Manage Codes</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="tt-empty-state">
                        <i class="fas fa-book-open"></i>
                        <h3>No Courses Found</h3>
                        <p>Create a course first to generate verification codes.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
<!-- End tt-section -->
@endsection
