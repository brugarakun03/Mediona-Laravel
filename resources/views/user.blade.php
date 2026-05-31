@extends('layout.user_template')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom border-secondary border-opacity-25">
    <div>
        <h1 class="h2 fw-bold text-warning">Users Management</h1>
        <p class="text-white opacity-50 small">Manage system administrators and staff accounts.</p>
    </div>
    <button class="btn btn-warning fw-bold d-flex align-items-center gap-2 shadow-sm text-dark" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-person-plus-fill"></i> Add New User
    </button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show bg-success bg-opacity-25 text-white border-success mb-4" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card bg-secondary bg-opacity-10 border border-secondary border-opacity-25 rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle m-0">
            <thead class="table-light text-dark fw-bold">
                <tr>
                    <th class="ps-4">Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Sex</th>
                    <th>Age</th>
                    <th>Created Date</th>
                    <th class="text-center pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="ps-4 fw-medium">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->sex }}</td>
                    <td>{{ $user->age }}</td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="text-center pe-4">
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                {{-- ====== EDIT USER MODAL ====== --}}
                <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content bg-dark border border-secondary border-opacity-50 rounded-4 shadow text-white">
                            <div class="modal-header border-secondary border-opacity-25 p-3">
                                <h5 class="modal-title fw-bold text-info"><i class="bi bi-pencil-square"></i> Edit User Information</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('users.update', $user->id) }}" method="POST"
                                  onsubmit="return validateEditPasswords({{ $user->id }})">
                                @csrf
                                @method('PUT')
                                <div class="modal-body p-4">
                                    <div class="mb-3">
                                        <label class="form-label small opacity-75">Full Name</label>
                                        <input type="text" name="name" class="form-control bg-secondary bg-opacity-10 text-white border-secondary" value="{{ $user->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small opacity-75">Email Address</label>
                                        <input type="email" name="email" class="form-control bg-secondary bg-opacity-10 text-white border-secondary" value="{{ $user->email }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small opacity-75">Phone Number</label>
                                        <input type="tel" name="phone" class="form-control bg-secondary bg-opacity-10 text-white border-secondary" value="{{ $user->phone }}" required>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label class="form-label small opacity-75">Sex</label>
                                            <select name="sex" class="form-select bg-secondary bg-opacity-10 text-white border-secondary" required>
                                                <option value="Male" {{ $user->sex == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option value="Female" {{ $user->sex == 'Female' ? 'selected' : '' }}>Female</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small opacity-75">Age</label>
                                            <input type="number" name="age" class="form-control bg-secondary bg-opacity-10 text-white border-secondary" value="{{ $user->age }}" required>
                                        </div>
                                    </div>

                                    <hr class="border-secondary opacity-25 my-3">
                                    <p class="small opacity-50 mb-3"><i class="bi bi-lock-fill me-1"></i> Leave password fields blank to keep current password.</p>

                                    <div class="mb-3">
                                        <label class="form-label small opacity-75">New Password</label>
                                        <input type="password" name="password" id="editPassword{{ $user->id }}"
                                               class="form-control bg-secondary bg-opacity-10 text-white border-secondary"
                                               placeholder="Enter new password">
                                    </div>
                                    <div class="mb-1">
                                        <label class="form-label small opacity-75">Confirm New Password</label>
                                        <input type="password" name="password_confirmation" id="editPasswordConfirm{{ $user->id }}"
                                               class="form-control bg-secondary bg-opacity-10 text-white border-secondary"
                                               placeholder="Re-enter new password">
                                        <div id="editPasswordError{{ $user->id }}" class="text-danger small mt-1 d-none">
                                            <i class="bi bi-x-circle-fill me-1"></i> Passwords do not match.
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-secondary border-opacity-25 p-3">
                                    <button type="button" class="btn btn-outline-secondary text-white border-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-info fw-bold text-dark px-3">Update Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ====== DELETE USER MODAL ====== --}}
                <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                        <div class="modal-content bg-dark border border-danger border-opacity-50 text-white rounded-4 shadow">
                            <div class="modal-header border-secondary border-opacity-25 p-3">
                                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Delete User</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 text-center">
                                <i class="bi bi-trash3 text-danger display-4 mb-3 d-block"></i>
                                <h5>Are you sure you want to delete {{ $user->name }}'s account?</h5>
                                <p class="text-white opacity-50 small mb-0">This action cannot be undone and will permanently erase the data.</p>
                            </div>
                            <div class="modal-footer border-secondary border-opacity-25 p-3 d-flex justify-content-center gap-2">
                                <button type="button" class="btn btn-outline-secondary text-white border-secondary px-4" data-bs-dismiss="modal">No, Keep it</button>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger px-4">Yes, Delete Account</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-white opacity-50">No users found in the system.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ====== ADD NEW USER MODAL ====== --}}
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border border-secondary border-opacity-50 rounded-4 shadow text-white">
            <div class="modal-header border-secondary border-opacity-25 p-3">
                <h5 class="modal-title fw-bold text-warning"><i class="bi bi-person-plus-fill"></i> Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('users.store') }}" method="POST"
                  onsubmit="return validateAddPasswords()">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small opacity-75">Full Name</label>
                        <input type="text" name="name" class="form-control bg-secondary bg-opacity-10 text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small opacity-75">Email Address</label>
                        <input type="email" name="email" class="form-control bg-secondary bg-opacity-10 text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small opacity-75">Phone Number</label>
                        <input type="tel" name="phone" class="form-control bg-secondary bg-opacity-10 text-white border-secondary" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small opacity-75">Sex</label>
                            <select name="sex" class="form-select bg-secondary bg-opacity-10 text-white border-secondary" required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small opacity-75">Age</label>
                            <input type="number" name="age" class="form-control bg-secondary bg-opacity-10 text-white border-secondary" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small opacity-75">Password</label>
                        <input type="password" name="password" id="addPassword"
                               class="form-control bg-secondary bg-opacity-10 text-white border-secondary"
                               placeholder="Enter password" required>
                    </div>
                    <div class="mb-1">
                        <label class="form-label small opacity-75">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="addPasswordConfirm"
                               class="form-control bg-secondary bg-opacity-10 text-white border-secondary"
                               placeholder="Re-enter password" required>
                        <div id="addPasswordError" class="text-danger small mt-1 d-none">
                            <i class="bi bi-x-circle-fill me-1"></i> Passwords do not match.
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25 p-3">
                    <button type="button" class="btn btn-outline-secondary text-white border-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning fw-bold text-dark px-3">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ====== SCRIPTS ====== --}}
<script>
    function validateAddPasswords() {
        const pw = document.getElementById('addPassword').value;
        const cpw = document.getElementById('addPasswordConfirm').value;
        const err = document.getElementById('addPasswordError');
        const confirmInput = document.getElementById('addPasswordConfirm');

        if (pw !== cpw) {
            err.classList.remove('d-none');
            confirmInput.classList.add('border-danger');
            return false;
        }

        err.classList.add('d-none');
        confirmInput.classList.remove('border-danger');
        return true;
    }

    function validateEditPasswords(userId) {
        const pw = document.getElementById('editPassword' + userId).value;
        const cpw = document.getElementById('editPasswordConfirm' + userId).value;
        const err = document.getElementById('editPasswordError' + userId);
        const confirmInput = document.getElementById('editPasswordConfirm' + userId);

        if (pw === '' && cpw === '') return true;

        if (pw !== cpw) {
            err.classList.remove('d-none');
            confirmInput.classList.add('border-danger');
            return false;
        }

        err.classList.add('d-none');
        confirmInput.classList.remove('border-danger');
        return true;
    }

    // Clear fields and errors when modal is closed
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('hidden.bs.modal', function () {
            this.querySelectorAll('input[name="password"], input[name="password_confirmation"]').forEach(input => {
                input.value = '';
                input.classList.remove('border-danger');
            });
            this.querySelectorAll('[id$="Error"]').forEach(err => err.classList.add('d-none'));
        });
    });
</script>
@endsection