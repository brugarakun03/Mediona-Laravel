@extends('layout.main')

@section('content')
<div class="d-flex align-items-center justify-content-center py-4" style="min-height: 85vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-11 col-lg-8 col-xl-6">
                
                <div class="card bg-secondary bg-opacity-10 border border-secondary border-opacity-25 shadow-lg rounded-4 text-white">
                    <div class="card-body p-4 p-sm-5">
                        
                        <div class="text-center mb-4">
                        <span class="fs-4 fw-bold text-warning">W__WICK</span>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success bg-success bg-opacity-20 border-success text-white small rounded-3 mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="/register" method="POST">
                            @csrf 
                            
                            <div class="mb-3">
                                <label for="name" class="form-label small text-light opacity-75 fw-medium">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control bg-dark border-secondary text-white placeholder-secondary @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Enter full name" required>
                                </div>
                                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label small text-light opacity-75 fw-medium">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control bg-dark border-secondary text-white placeholder-secondary @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                                </div>
                                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label small text-light opacity-75 fw-medium">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-telephone"></i></span>
                                    <input type="tel" class="form-control bg-dark border-secondary text-white placeholder-secondary @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="09123456789" required>
                                </div>
                                @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="sex" class="form-label small text-light opacity-75 fw-medium">Sex</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-gender-ambiguous"></i></span>
                                        <select class="form-select bg-dark border-secondary text-white @error('sex') is-invalid @enderror" id="sex" name="sex" required>
                                            <option value="" disabled {{ old('sex') ? '' : 'selected' }} hidden>Select</option>
                                            <option value="Male" {{ old('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                    </div>
                                    @error('sex') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-6">
                                    <label for="age" class="form-label small text-light opacity-75 fw-medium">Age</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-calendar-event"></i></span>
                                        <input type="number" class="form-control bg-dark border-secondary text-white placeholder-secondary @error('age') is-invalid @enderror" id="age" name="age" value="{{ old('age') }}" placeholder="Age" min="1" required>
                                    </div>
                                    @error('age') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label small text-light opacity-75 fw-medium">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control bg-dark border-secondary text-white placeholder-secondary @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                                </div>
                                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label small text-light opacity-75 fw-medium">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" class="form-control bg-dark border-secondary text-white placeholder-secondary" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-warning w-100 py-2 fw-bold text-dark rounded-3 shadow-sm">
                                Register Account
                            </button>
                        </form> 
                        
                        <div class="text-center mt-4">
                            <span class="text-white small opacity-75">Already registered?</span>
                            <a href="{{ route('login') }}" class="text-warning small text-decoration-none fw-semibold ms-1">Login here</a>
                        </div>

                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection