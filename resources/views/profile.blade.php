@extends('layout.user_template')

@section('content')

<main class="col-md-9 col-lg-10 px-md-4 py-4">

    <div class="pt-3 pb-2 mb-4 border-bottom border-secondary">
        <h1 class="h2 fw-bold text-warning">User Profile</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">

        {{-- LEFT COLUMN --}}
        <div class="col-12 col-lg-4">

            {{-- Profile Card --}}
            <div class="card bg-secondary bg-opacity-10 border-secondary text-white p-4 text-center">
                <img 
                    src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'https://via.placeholder.com/150' }}" 
                    class="rounded-circle mb-3 border border-warning mx-auto" 
                    id="profilePreview"
                    style="width: 150px; height: 150px; object-fit: cover;">
                <h4 class="fw-bold">{{ $user->name }}</h4>
                <span class="badge bg-warning text-dark">System Administrator</span>
                <p class="small opacity-75 mt-2">{{ $user->email }}</p>
            </div>

            {{-- Logout --}}
            <div class="card bg-danger bg-opacity-10 border-danger text-white p-4 mt-4">
                <h4 class="fw-bold text-danger mb-3">
                    <i class="bi bi-box-arrow-left"></i> Logout Account
                </h4>
                <p class="small opacity-75">Are you sure you want to log out?</p>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger fw-bold px-4 w-100">Logout Now</button>
                </form>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-12 col-lg-8">

            {{-- Update Information Form --}}
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                @csrf @method('PUT')
                <div class="card bg-secondary bg-opacity-10 border-secondary text-white p-4">
                    <h4 class="fw-bold text-warning mb-4">
                        <i class="bi bi-pencil-square"></i> Update Information
                    </h4>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" 
                                class="form-control bg-dark text-white border-secondary" 
                                value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" 
                                class="form-control bg-dark text-white border-secondary" 
                                value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Gender</label>
                            <select name="sex" class="form-select bg-dark text-white border-secondary">
                                <option value="Male" {{ $user->sex == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $user->sex == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Contact</label>
                            <input type="text" name="phone" 
                                class="form-control bg-dark text-white border-secondary" 
                                value="{{ old('phone', $user->phone) }}">
                        </div>

                        {{-- Profile Picture Upload --}}
                        <div class="col-12">
                            <label class="form-label fw-bold">Profile Picture</label>
                            <input 
                                type="file" 
                                name="profile_picture" 
                                accept="image/jpeg,image/png,image/jpg"
                                class="form-control bg-dark text-white border-secondary"
                                id="avatarInput">
                            @error('profile_picture')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="small opacity-50 mt-1">Max 2MB. JPG, PNG only.</div>
                        </div>

                        {{-- Live Preview --}}
                        <div class="col-12 d-none" id="previewContainer">
                            <label class="form-label fw-bold">Preview</label><br>
                            <img id="avatarPreview" src="#" 
                                class="rounded-circle border border-warning" 
                                style="width: 80px; height: 80px; object-fit: cover;">
                        </div>

                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-warning fw-bold px-4">Save Profile</button>
                    </div>
                </div>
            </form>

            {{-- Change Password Form --}}
            <form action="{{ route('password.update') }}" method="POST">
                @csrf @method('PUT')
                <div class="card bg-secondary bg-opacity-10 border-secondary text-white p-4">
                    <h4 class="fw-bold text-warning mb-4">
                        <i class="bi bi-key"></i> Change Password
                    </h4>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label text-white">Current Password</label>
                            <input type="password" name="current_password" 
                                class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white">New Password</label>
                            <input type="password" name="password" 
                                class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white">Confirm Password</label>
                            <input type="password" name="password_confirmation" 
                                class="form-control bg-dark text-white border-secondary" required>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-outline-warning px-4">Update Password</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</main>

{{-- Live Preview Script --}}
<script>
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('profilePreview').src = event.target.result;
                document.getElementById('avatarPreview').src = event.target.result;
                document.getElementById('previewContainer').classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection