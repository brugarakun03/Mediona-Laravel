<nav class="col-md-3 col-lg-2 bg-secondary bg-opacity-10 border-end border-secondary p-3 position-sticky top-0 vh-100 overflow-y-auto">
    <div class="pt-3 d-flex flex-column h-100 justify-content-between">
        <div>
            <div class="d-flex align-items-center mb-4 px-2">
                <span class="fs-4 fw-bold text-warning">FOOD__WICK</span>
            </div>
            <hr class="text-secondary">
            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('dashboard') ? 'bg-warning text-dark fw-bold' : 'text-light opacity-75' }} rounded-3 px-3 py-2 d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
            <a class="nav-link {{ Route::is('users.index') ? 'bg-warning text-dark fw-bold' : 'text-light opacity-75' }} rounded-3 px-3 py-2 d-flex align-items-center gap-2" href="{{ route('users.index') }}">
                <i class="bi bi-people"></i> Users Management
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('menu.index') ? 'bg-warning text-dark fw-bold' : 'text-light opacity-75' }} rounded-3 px-3 py-2 d-flex align-items-center gap-2" href="{{ route('menu.index') }}">
                        <i class="bi bi-journal-text"></i> Menu List
                    </a>
                </li>
               <li class="nav-item">
                    <a class="nav-link {{ Route::is('profile.edit') ? 'active bg-warning' : 'text-light' }}" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person-circle"></i> Profile
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="mt-auto pt-4">
    <hr class="text-secondary">
</div>

</nav>