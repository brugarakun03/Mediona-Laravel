<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>main.blade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #0f1f0f !important;
            color: #ffffff;
        }
    </style>
</head>
<body>

    @include('header')

    <div style="background-color: #0f1f0f;">
        @yield('content')
    </div>

    {{-- ===== TOAST — TOP CENTER ===== --}}
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 9999;">

        {{-- SUCCESS TOAST --}}
        <div id="successToast" class="toast bg-success text-white border-0 rounded-3 shadow" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex p-3 justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <span class="fw-bold" id="successToastMessage">Action Successful!</span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>

        {{-- ERROR TOAST --}}
        <div id="errorToast" class="toast bg-danger text-white border-0 rounded-3 shadow" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex p-3 justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span class="fw-bold" id="errorToastMessage">Something went wrong.</span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            @if(session('success'))
                document.getElementById('successToastMessage').innerText = "{{ session('success') }}";
                const successEl = document.getElementById('successToast');
                const showSuccess = new bootstrap.Toast(successEl, { delay: 3000 });
                showSuccess.show();
            @endif

            @if($errors->any())
                document.getElementById('errorToastMessage').innerText = "{{ $errors->first() }}";
                const errorEl = document.getElementById('errorToast');
                const showError = new bootstrap.Toast(errorEl, { delay: 4000 });
                showError.show();
            @endif

        });
    </script>

</body>
</html>