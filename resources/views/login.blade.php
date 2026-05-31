@extends('layout.main')

@section('content')
<div class="bg-dark d-flex align-items-center justify-content-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-8 col-md-6 col-lg-4">
                
                <div class="card bg-secondary bg-opacity-10 border border-secondary border-opacity-25 shadow-lg rounded-4 text-white">
                    <div class="card-body p-4 p-sm-5">
                        
                        <div class="text-center mb-4">
                            <span class="fs-4 fw-bold text-warning">W__WICK</span>
                        </div>

                        <form action="/login" method="POST">
                            @csrf 
                            
                            <div class="mb-3">
                                <label for="email" class="form-label small text-light opacity-75 fw-medium">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control bg-dark border-secondary text-white placeholder-secondary" id="email" name="email" placeholder="name@example.com" required>
                                </div>
                                @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label small text-light opacity-75 fw-medium">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control bg-dark border-secondary text-white placeholder-secondary" id="password" name="password" placeholder="••••••••" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-warning w-100 py-2 fw-bold text-dark rounded-3 shadow-sm">
                                Login to Account
                            </button>

                        </form>

                        <div class="text-center mt-4">
                            <span class="text-white small opacity-75">Don't have an account?</span>
                            <a href="{{ route('register') }}" class="text-warning small text-decoration-none fw-semibold ms-1">Register here</a>
                        </div>

                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection