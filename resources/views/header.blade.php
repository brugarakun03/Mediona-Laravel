<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary border-opacity-25 shadow-sm py-3">
    <div class="container">
        
        <a class="navbar-brand d-flex align-items-center fw-bold text-white fs-4 tracking-wide" href="index.html">
                                <span class="fs-4 fw-bold text-warning">FOOD__WICK</span>

        </a>

        <button class="navbar-toggler border-secondary text-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#wickNavbar" aria-controls="wickNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="wickNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                
            </ul>

            <div class="d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0">
                <a  href="{{ route('login') }}" class="btn btn-outline-secondary text-white border-secondary border-opacity-50 btn-sm px-4 py-2 rounded-3 fw-medium">
                    Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-warning text-dark btn-sm px-4 py-2 rounded-3 fw-bold shadow-sm">
                    Register
                </a>
            </div>
        </div>

    </div>
</nav>