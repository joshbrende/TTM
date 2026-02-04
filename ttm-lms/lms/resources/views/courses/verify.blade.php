@extends('layouts.app')

@section('title', 'Verify Course Access - ' . $course->title)

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
@endpush

@section('content')
<!-- =======================
///// Begin tt-page-header /////
============================ -->
<div class="tt-page-header tt-page-header-style-01">
    <div class="tt-section-inner">
        <div class="tt-page-header-content">
            <h1 class="tt-page-header-title">Verify Course Access</h1>
            <div class="tt-page-header-description">
                <p>Enter your verification code to start this course</p>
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
        <div class="tt-row">
            <div class="tt-col-lg-6 tt-col-md-8 mx-auto">
                <div class="tt-box tt-box-border tt-anim-fadeinup">
                    <div class="tt-box-content">
                        <!-- Course Info -->
                        <div class="margin-bottom-40 text-center">
                            <h3 class="margin-bottom-10">{{ $course->title }}</h3>
                            <p class="text-muted">{{ $course->short_description }}</p>
                        </div>

                        <!-- Verification Form -->
                        <form method="POST" action="{{ route('courses.verify-code', $course) }}">
                            @csrf
                            
                            @if(session('error'))
                                <div class="alert alert-danger margin-bottom-20">
                                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                                </div>
                            @endif

                            @if(session('success'))
                                <div class="alert alert-success margin-bottom-20">
                                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                                </div>
                            @endif

                            <div class="tt-form-group margin-bottom-30">
                                <label for="code" class="tt-form-label">Verification Code</label>
                                <input 
                                    type="text" 
                                    id="code" 
                                    name="code" 
                                    class="tt-form-input @error('code') is-invalid @enderror" 
                                    placeholder="Enter your 8-character code"
                                    value="{{ old('code') }}"
                                    required
                                    autofocus
                                    maxlength="20"
                                    style="text-transform: uppercase; letter-spacing: 2px; font-size: 18px; text-align: center; font-weight: 600;"
                                >
                                @error('code')
                                    <div class="tt-form-error">{{ $message }}</div>
                                @enderror
                                <small class="tt-form-help">Enter the verification code provided by your administrator</small>
                            </div>

                            <button type="submit" class="tt-btn tt-btn-primary tt-btn-full tt-magnetic-item">
                                <span data-hover="Verify & Start Course">Verify & Start Course</span>
                            </button>
                        </form>

                        <div class="margin-top-30 text-center">
                            <p class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Don't have a code? Contact your administrator.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End tt-section -->
@endsection

@push('scripts')
<script>
    // Auto-uppercase and format code input
    document.getElementById('code').addEventListener('input', function(e) {
        e.target.value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    });
</script>
@endpush
