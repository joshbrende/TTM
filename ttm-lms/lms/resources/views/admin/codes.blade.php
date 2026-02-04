@extends('layouts.app')

@section('title', 'Manage Codes - ' . $course->title)

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
<style>
    .code-generator-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    .code-stat-card {
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        transition: all 0.3s ease;
    }
    .code-stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--tt-main-color, #bf4a1a);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
    }
    .code-stat-number {
        font-size: 36px;
        font-weight: 700;
        color: var(--tt-main-color, #bf4a1a);
        line-height: 1.2;
        margin-bottom: 8px;
        font-family: var(--tt-alter-font, "Big Shoulders Display", sans-serif);
    }
    .code-stat-label {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--tt-text-muted-color, #8f8f8f);
        font-weight: 500;
    }
    .code-generator-form {
        background: var(--tt-dark-color, #121212);
        border: 2px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 12px;
        padding: 40px;
        margin-bottom: 40px;
    }
    .code-generator-form:hover {
        border-color: var(--tt-main-color, #bf4a1a);
    }
    .number-input-wrapper {
        position: relative;
        margin-bottom: 30px;
    }
    .number-input-label {
        display: block;
        font-size: 16px;
        font-weight: 600;
        color: var(--tt-text-color, #efedea);
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .number-input-container {
        display: flex;
        align-items: center;
        gap: 15px;
        background: var(--tt-bg-color, #0a0a0a);
        border: 2px solid var(--tt-border-color, rgba(133, 133, 133, 0.5));
        border-radius: 10px;
        padding: 5px;
        transition: all 0.3s ease;
    }
    .number-input-container:focus-within {
        border-color: var(--tt-main-color, #bf4a1a);
        box-shadow: 0 0 0 3px rgba(191, 74, 26, 0.1);
    }
    .number-input-btn {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--tt-main-color, #bf4a1a);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 20px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .number-input-btn:hover {
        background: #a03d1a;
        transform: scale(1.05);
    }
    .number-input-btn:active {
        transform: scale(0.95);
    }
    .number-input-field {
        flex: 1;
        background: transparent;
        border: none;
        color: var(--tt-text-color, #efedea);
        font-size: 32px;
        font-weight: 700;
        text-align: center;
        font-family: var(--tt-alter-font, "Big Shoulders Display", sans-serif);
        padding: 10px;
        outline: none;
        -moz-appearance: textfield;
    }
    .number-input-field::-webkit-outer-spin-button,
    .number-input-field::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .number-input-help {
        display: block;
        margin-top: 10px;
        font-size: 13px;
        color: var(--tt-text-muted-color, #8f8f8f);
        text-align: center;
    }
    .code-item {
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }
    .code-item:hover {
        border-color: var(--tt-main-color, #bf4a1a);
        transform: translateX(5px);
    }
    .code-item.used {
        opacity: 0.6;
    }
    .code-value {
        font-family: 'Courier New', monospace;
        font-size: 20px;
        font-weight: 700;
        color: var(--tt-main-color, #bf4a1a);
        letter-spacing: 3px;
        padding: 10px 20px;
        background: var(--tt-bg-color, #0a0a0a);
        border-radius: 6px;
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
    }
    .code-info {
        flex: 1;
        margin-left: 20px;
    }
    .code-actions {
        display: flex;
        gap: 10px;
    }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
    }
    .section-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--tt-text-color, #efedea);
        margin: 0;
    }
    .section-subtitle {
        font-size: 14px;
        color: var(--tt-text-muted-color, #8f8f8f);
        margin-top: 5px;
    }
</style>
@endpush

@section('content')
<!-- =======================
///// Begin tt-page-header /////
============================ -->
<div class="tt-page-header tt-page-header-style-01">
    <div class="tt-section-inner">
        <div class="tt-page-header-content">
            <h1 class="tt-page-header-title">Manage Verification Codes</h1>
            <div class="tt-page-header-description">
                <p>{{ $course->title }}</p>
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
        <div class="code-generator-stats">
            <div class="code-stat-card cursor-alter tt-anim-fadeinup">
                <div class="code-stat-number">{{ $codes->total() }}</div>
                <div class="code-stat-label">Total Codes</div>
            </div>
            <div class="code-stat-card cursor-alter tt-anim-fadeinup">
                <div class="code-stat-number">{{ $codes->where('is_active', true)->whereNull('used_at')->count() }}</div>
                <div class="code-stat-label">Active Codes</div>
            </div>
            <div class="code-stat-card cursor-alter tt-anim-fadeinup">
                <div class="code-stat-number">{{ $codes->whereNotNull('used_at')->count() }}</div>
                <div class="code-stat-label">Used Codes</div>
            </div>
            <div class="code-stat-card cursor-alter tt-anim-fadeinup">
                <div class="code-stat-number">{{ $codes->where('is_active', false)->whereNull('used_at')->count() }}</div>
                <div class="code-stat-label">Inactive Codes</div>
            </div>
        </div>

        <div class="tt-row">
            <div class="tt-col-lg-8">
                <!-- Generate Codes Form -->
                <div class="code-generator-form tt-anim-fadeinup">
                    <div class="section-header">
                        <div>
                            <h2 class="section-title">
                                <i class="fas fa-key"></i> Generate New Codes
                            </h2>
                            <p class="section-subtitle">Create verification codes for course enrollment</p>
                        </div>
                    </div>
                    
                    @if(session('success'))
                        <div class="alert alert-success margin-bottom-30" style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #22c55e; padding: 15px; border-radius: 8px;">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger margin-bottom-30" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 15px; border-radius: 8px;">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.codes.generate', $course) }}" id="codeGeneratorForm">
                        @csrf
                        
                        <div class="number-input-wrapper">
                            <label for="quantity" class="number-input-label">
                                <i class="fas fa-hashtag"></i> Number of Codes to Generate
                            </label>
                            <div class="number-input-container">
                                <button type="button" class="number-input-btn" id="decreaseBtn" onclick="decreaseQuantity()">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input 
                                    type="number" 
                                    id="quantity" 
                                    name="quantity" 
                                    class="number-input-field" 
                                    min="1" 
                                    max="100" 
                                    value="1" 
                                    required
                                    readonly
                                >
                                <button type="button" class="number-input-btn" id="increaseBtn" onclick="increaseQuantity()">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <span class="number-input-help">
                                <i class="fas fa-info-circle"></i> You can generate between 1 and 100 codes at once
                            </span>
                        </div>

                        <div class="tt-form-group margin-bottom-30">
                            <label for="notes" class="tt-form-label" style="color: var(--tt-text-color, #efedea);">
                                <i class="fas fa-sticky-note"></i> Notes (Optional)
                            </label>
                            <textarea 
                                id="notes" 
                                name="notes" 
                                class="tt-form-input" 
                                rows="3"
                                placeholder="Add any notes about these codes (e.g., 'Batch for January 2026', 'Corporate training group')..."
                                style="background: var(--tt-bg-color, #0a0a0a); border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.5)); color: var(--tt-text-color, #efedea);"
                            ></textarea>
                        </div>

                        <button type="submit" class="tt-btn tt-btn-primary tt-btn-full tt-magnetic-item" style="height: 60px; font-size: 18px; font-weight: 700;">
                            <i class="fas fa-magic"></i> <span data-hover="Generate {{ $codes->total() > 0 ? $codes->total() : '' }} Codes">Generate Codes</span>
                        </button>
                    </form>
                </div>

                <!-- Codes List -->
                <div class="tt-box tt-box-border">
                    <div class="tt-box-content">
                        <div class="section-header">
                            <div>
                                <h2 class="section-title">
                                    <i class="fas fa-list"></i> Generated Codes
                                </h2>
                                <p class="section-subtitle">{{ $codes->total() }} code{{ $codes->total() !== 1 ? 's' : '' }} total</p>
                            </div>
                            @if($codes->count() > 0)
                                <a href="{{ route('admin.codes.export', $course) }}" class="tt-btn tt-btn-secondary">
                                    <i class="fas fa-download"></i> <span>Export CSV</span>
                                </a>
                            @endif
                        </div>

                        @if($codes->count() > 0)
                            <div class="tt-codes-list">
                                @foreach($codes as $code)
                                    <div class="code-item {{ $code->isUsed() ? 'used' : '' }}">
                                        <div class="code-value">{{ $code->code }}</div>
                                        <div class="code-info">
                                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 8px;">
                                                <strong style="color: var(--tt-text-color, #efedea);">Status:</strong> 
                                                @if($code->isUsed())
                                                    <span class="badge badge-warning" style="background: rgba(251, 191, 36, 0.2); color: #fbbf24; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                                        <i class="fas fa-check-circle"></i> Used
                                                    </span>
                                                    @if($code->user)
                                                        <span style="color: var(--tt-text-muted-color, #8f8f8f); font-size: 13px;">by {{ $code->user->name }}</span>
                                                    @endif
                                                @elseif($code->is_active)
                                                    <span class="badge badge-success" style="background: rgba(34, 197, 94, 0.2); color: #22c55e; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                                        <i class="fas fa-check"></i> Active
                                                    </span>
                                                @else
                                                    <span class="badge badge-secondary" style="background: rgba(133, 133, 133, 0.2); color: #858585; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                                        <i class="fas fa-pause"></i> Inactive
                                                    </span>
                                                @endif
                                            </div>
                                            <div style="font-size: 12px; color: #8f8f8f; display: flex; gap: 15px; flex-wrap: wrap;">
                                                <span><i class="far fa-calendar"></i> Created: {{ $code->created_at->format('M d, Y H:i') }}</span>
                                                @if($code->isUsed())
                                                    <span><i class="far fa-clock"></i> Used: {{ $code->used_at->format('M d, Y H:i') }}</span>
                                                @endif
                                                @if($code->notes)
                                                    <span><i class="far fa-sticky-note"></i> {{ $code->notes }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="code-actions">
                                            @if(!$code->isUsed())
                                                <form method="POST" action="{{ route('admin.codes.toggle', $code) }}" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="tt-btn tt-btn-secondary tt-btn-sm">
                                                        <span>{{ $code->is_active ? 'Deactivate' : 'Activate' }}</span>
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.codes.delete', $code) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this code?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="tt-btn tt-btn-outline tt-btn-sm">
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            @if($codes->hasPages())
                                <div class="margin-top-40">
                                    {{ $codes->links() }}
                                </div>
                            @endif
                        @else
                            <div class="tt-empty-state" style="padding: 60px 20px; text-align: center;">
                                <div style="width: 80px; height: 80px; margin: 0 auto 20px; background: rgba(191, 74, 26, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-key" style="font-size: 36px; color: var(--tt-main-color, #bf4a1a);"></i>
                                </div>
                                <h3 style="color: var(--tt-text-color, #efedea); margin-bottom: 10px;">No Codes Generated</h3>
                                <p style="color: var(--tt-text-muted-color, #8f8f8f); margin-bottom: 30px;">Use the form above to generate verification codes for this course.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="tt-col-lg-4">
                <div class="tt-box tt-box-border margin-bottom-30">
                    <div class="tt-box-content">
                        <h3 class="margin-bottom-20" style="color: var(--tt-text-color, #efedea);">
                            <i class="fas fa-bolt"></i> Quick Actions
                        </h3>
                        <a href="{{ route('admin.index') }}" class="tt-btn tt-btn-secondary tt-btn-full margin-bottom-15">
                            <i class="fas fa-arrow-left"></i> <span>Back to Admin Dashboard</span>
                        </a>
                        <a href="{{ route('courses.show', $course) }}" class="tt-btn tt-btn-outline tt-btn-full">
                            <i class="fas fa-eye"></i> <span>View Course</span>
                        </a>
                    </div>
                </div>

                <div class="tt-box tt-box-border">
                    <div class="tt-box-content">
                        <h3 class="margin-bottom-20" style="color: var(--tt-text-color, #efedea);">
                            <i class="fas fa-info-circle"></i> Course Information
                        </h3>
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--tt-text-muted-color, #8f8f8f); margin-bottom: 5px;">Title</div>
                            <div style="color: var(--tt-text-color, #efedea); font-weight: 600;">{{ $course->title }}</div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--tt-text-muted-color, #8f8f8f); margin-bottom: 5px;">Status</div>
                            <div>
                                <span class="badge {{ $course->status === 'published' ? 'badge-success' : 'badge-secondary' }}" style="padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </div>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--tt-text-muted-color, #8f8f8f); margin-bottom: 5px;">Total Codes</div>
                            <div style="font-size: 24px; font-weight: 700; color: var(--tt-main-color, #bf4a1a); font-family: var(--tt-alter-font, 'Big Shoulders Display', sans-serif);">
                                {{ $codes->total() }}
                            </div>
                        </div>
                        <div>
                            <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--tt-text-muted-color, #8f8f8f); margin-bottom: 5px;">Active Codes</div>
                            <div style="font-size: 20px; font-weight: 600; color: var(--tt-text-color, #efedea);">
                                {{ $codes->where('is_active', true)->whereNull('used_at')->count() }}
                            </div>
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
    function increaseQuantity() {
        const input = document.getElementById('quantity');
        let value = parseInt(input.value) || 1;
        if (value < 100) {
            value++;
            input.value = value;
            updateGenerateButton();
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('quantity');
        let value = parseInt(input.value) || 1;
        if (value > 1) {
            value--;
            input.value = value;
            updateGenerateButton();
        }
    }

    function updateGenerateButton() {
        const quantity = document.getElementById('quantity').value;
        const button = document.querySelector('#codeGeneratorForm button[type="submit"] span');
        if (button) {
            button.setAttribute('data-hover', `Generate ${quantity} Code${quantity > 1 ? 's' : ''}`);
        }
    }

    // Prevent form submission on Enter key for number input
    document.getElementById('quantity').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
        }
    });

    // Update button text on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateGenerateButton();
    });
</script>
@endpush
