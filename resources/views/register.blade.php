<x-navbar>
   
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-light py-5">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-md-6 col-lg-4" style="width:800px;">
            
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-sm-5">
                    
                    <div class="text-center mb-4">
                        <img src="{{ asset('images/sticky-logo.png') }}" alt="Logo" class="mb-3" style="height: 48px; width: auto;">
                        <h3 class="fw-bold text-dark">Create an account</h3>
                        <p class="text-muted small">Get started with your free account today</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                    <p>Personal Info</p>
                        <div class="d-flex ">
                            <div class="form-floating mb-3 col-4">
                                <input type="text" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    id="name" 
                                    name="name" 
                                    placeholder="John Doe" 
                                    value="{{ old('name') }}" 
                                    required 
                                    autofocus>
                                <label for="name">Firstname</label>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3 col-4">
                                <input type="text" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    id="name" 
                                    name="name" 
                                    placeholder="John Doe" 
                                    value="{{ old('name') }}" 
                                    required 
                                    autofocus>
                                <label for="name">Middlename</label>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3 col-4">
                                <input type="text" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    id="name" 
                                    name="name" 
                                    placeholder="John Doe" 
                                    value="{{ old('name') }}" 
                                    required 
                                    autofocus>
                                <label for="name">Lastname</label>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        


                        <div class="d-flex">
                            <div class="form-floating mb-3 col-8">
                                <input type="date" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    id="email" 
                                    name="email" 
                                    placeholder="name@example.com" 
                                    value="{{ old('email') }}" 
                                    required>
                                <label for="email">Birthdate</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3 col-4">
                                <input type="number" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    id="email" 
                                    name="email" 
                                    placeholder="name@example.com" 
                                    value="{{ old('email') }}" 
                                    required>
                                <label for="email">Age</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            
                        </div>

                            <div class=" mb-3">
                                <select name="sex" id="sex" class="form-select h-100" >
                                    <option selected>-- Select Gender --</option>
                                    <option value="M">Male</option>
                                    <option value="F">Female</option>

                                </select>
                            </div>

                        <div class="form-floating mb-3">
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   placeholder="name@example.com" 
                                   value="{{ old('email') }}" 
                                   required>
                            <label for="email">Email address</label>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Create Password" 
                                   required>
                            <label for="password">Password</label>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-floating mb-4">
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="Confirm Password" 
                                   required>
                            <label for="password_confirmation">Confirm password</label>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                            <label class="form-check-label text-muted small" for="terms">
                                I agree to the <a href="#" class="text-decoration-none text-primary fw-semibold">Terms of Service</a> and <a href="#" class="text-decoration-none text-primary fw-semibold">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2.5 fw-semibold rounded-3 mb-3 shadow-sm">
                            Sign up
                        </button>

                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">Already have an account? 
                            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold text-primary">Sign in</a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
 </x-navbar>
