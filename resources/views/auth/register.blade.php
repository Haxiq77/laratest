<x-layout>
    <div class="container d-flex justify-content-center align-items-center min-vh-100 text-white">
        <form method="POST" action="/register" 
              class="p-4 rounded shadow" 
              style="max-width: 500px; width: 100%; background: rgba(0, 0, 0, 0.6);">
            @csrf

            <h2 class="text-center mb-4">Create Account</h2>

            <!-- Name -->
            <div class="mb-3 text-start">
                <label for="name" class="form-label text-white">Name</label>
                <input type="text"
                       id="name"
                       name="name"
                       class="form-control bg-dark text-white border-light @error('name') is-invalid @enderror"
                       placeholder="John Doe"
                       value="{{ old('name') }}"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3 text-start">
                <label for="email" class="form-label text-white">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control bg-dark text-white border-light @error('email') is-invalid @enderror"
                       placeholder="mail@example.com"
                       value="{{ old('email') }}"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3 text-start">
                <label for="password" class="form-label text-white">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control bg-dark text-white border-light @error('password') is-invalid @enderror"
                       placeholder="••••••••"
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-3 text-start">
                <label for="password_confirmation" class="form-label text-white">Confirm Password</label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control bg-dark text-white border-light"
                       placeholder="••••••••"
                       required>
            </div>

            <!-- Submit -->
            <div class="d-grid">
                <button type="submit" class="btn btn-auth">Register</button>
            </div>

            <hr class="border-light">
            <p class="text-center">
                Already have an account? <a href="/signin" class="text-info">Sign in</a>
            </p>
        </form>
    </div>
</x-layout>



