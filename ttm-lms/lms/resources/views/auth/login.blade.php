<x-guest-layout>
    @section('title', 'Login - TTM Group')

    <!-- Session Status -->
    @if (session('status'))
        <div class="tt-alert tt-alert-success margin-bottom-30">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="tt-auth-form">
        @csrf

        <!-- Email Address -->
        <div class="tt-form-group">
            <label for="email" class="tt-form-label">Email</label>
            <input id="email" 
                   class="tt-form-input @error('email') tt-form-input-error @enderror" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autofocus 
                   autocomplete="username">
            @error('email')
                <div class="tt-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="tt-form-group">
            <label for="password" class="tt-form-label">Password</label>
            <input id="password" 
                   class="tt-form-input @error('password') tt-form-input-error @enderror"
                   type="password"
                   name="password"
                   required 
                   autocomplete="current-password">
            @error('password')
                <div class="tt-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="tt-form-group">
            <label for="remember_me" class="tt-form-checkbox">
                <input id="remember_me" type="checkbox" name="remember">
                <span>Remember me</span>
            </label>
        </div>

        <div class="tt-form-actions">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="tt-link">
                    Forgot your password?
                </a>
            @endif

            <button type="submit" class="tt-btn tt-btn-primary">
                Log In
            </button>
        </div>

        <div class="tt-auth-divider">
            <span>Don't have an account?</span>
        </div>

        <div class="tt-auth-footer">
            <a href="{{ route('register') }}" class="tt-btn tt-btn-outline">
                Register
            </a>
        </div>
    </form>
</x-guest-layout>
