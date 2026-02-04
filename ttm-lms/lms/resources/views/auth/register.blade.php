<x-guest-layout>
    @section('title', 'Register - TTM Group')

    <form method="POST" action="{{ route('register') }}" class="tt-auth-form">
        @csrf

        <!-- Name -->
        <div class="tt-form-group">
            <label for="name" class="tt-form-label">Name</label>
            <input id="name" 
                   class="tt-form-input @error('name') tt-form-input-error @enderror" 
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   required 
                   autofocus 
                   autocomplete="name">
            @error('name')
                <div class="tt-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="tt-form-group">
            <label for="email" class="tt-form-label">Email</label>
            <input id="email" 
                   class="tt-form-input @error('email') tt-form-input-error @enderror" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autocomplete="username">
            @error('email')
                <div class="tt-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Role Selection -->
        <div class="tt-form-group">
            <label class="tt-form-label">I am registering as:</label>
            <div class="tt-role-selection">
                <label class="tt-role-option">
                    <input type="radio" name="role" value="instructor" {{ old('role') == 'instructor' ? 'checked' : '' }} required>
                    <div class="tt-role-card">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <h3>Facilitator/Instructor</h3>
                        <p>Create and manage courses, grade assignments</p>
                    </div>
                </label>
                <label class="tt-role-option">
                    <input type="radio" name="role" value="student" {{ old('role') == 'student' ? 'checked' : '' }} required>
                    <div class="tt-role-card">
                        <i class="fas fa-user-graduate"></i>
                        <h3>Student/Delegate</h3>
                        <p>Enroll in courses and track your progress</p>
                    </div>
                </label>
            </div>
            @error('role')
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
                   autocomplete="new-password">
            @error('password')
                <div class="tt-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="tt-form-group">
            <label for="password_confirmation" class="tt-form-label">Confirm Password</label>
            <input id="password_confirmation" 
                   class="tt-form-input"
                   type="password"
                   name="password_confirmation" 
                   required 
                   autocomplete="new-password">
        </div>

        <div class="tt-form-actions">
            <a href="{{ route('login') }}" class="tt-link">
                Already registered?
            </a>

            <button type="submit" class="tt-btn tt-btn-primary">
                Register
            </button>
        </div>
    </form>
</x-guest-layout>
