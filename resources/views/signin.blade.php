<x-layout>
    <div class="container d-flex justify-content-center align-items-center min-vh-100 text-white">
        <form method="POST" action="/signin" 
              class="p-4 rounded shadow" 
              style="max-width: 500px; width: 100%; background: rgba(0, 0, 0, 0.6);">
            @csrf

            <h2 class="text-center mb-4">Welcome Back</h2>

            <!-- Email -->
            <div class="mb-3 text-start">
                <label for="email" class="form-label text-white">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       class="form-control bg-dark text-white border-light @error('email') is-invalid @enderror"
                       placeholder="mail@example.com"
                       value="{{ old('email') }}"
                       required
                       autofocus>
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

            <!-- Remember Me -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-white" for="remember">
                    Remember me
                </label>
            </div>

            <!-- Submit -->
            <div class="d-grid">
                <button type="submit" class="btn btn-auth">Sign In</button>
            </div>

            <hr class="border-light">
            <p class="text-center">
                Don’t have an account? <a href="/register" class="text-info">Register</a>
            </p>
        </form>
    </div>
</x-layout>
