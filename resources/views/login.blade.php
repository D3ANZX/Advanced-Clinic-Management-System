<x-navbar>
    <!-- Your navbar component content or slots go here if needed -->

<div class="container-fluid min-vh-80 d-flex align-items-center justify-content-center bg-light py-5">
    <div class="row w-100 justify-content-center">
        <!-- Exact width control container (max-width prevents it from being too stretched on large screens) -->
        <div class="col-12 col-md-6 col-lg-4" style="max-width: 440px;">
            
            <!-- Card Wrapper -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-sm-5">
                    
                    <!-- Logo / Brand Header -->
                    <div class="text-center mb-4">
                        <!-- Example static asset logo from your previous question -->
                        <img src="{{ asset('images/sticky-logo.png') }}" alt="Logo" class="mb-3" style="height: 48px; width: auto;">
                        <h3 class="fw-bold text-dark">Welcome back</h3>
                        <p class="text-muted small">Please enter your details to sign in</p>
                    </div>

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Input -->
                        <div class="form-floating mb-3">
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   placeholder="name@example.com" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus>
                            <label for="email">Email address</label>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password Input -->
                        <div class="form-floating mb-3">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Password" 
                                   required>
                            <label for="password">Password</label>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password row -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted small" for="remember">
                                    Remember me
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-decoration-none small fw-semibold text-primary">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <!-- Sign In Button -->
                        <button type="submit" class="btn btn-primary w-100 py-2.5 fw-semibold rounded-3 mb-3 shadow-sm">
                            Sign in
                        </button>

                    </form>

                    <!-- Bottom Register Link -->
                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">Don't have an account? 
                            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold text-primary">Sign up</a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
</x-navbar>
