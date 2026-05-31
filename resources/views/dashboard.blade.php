@extends('layout.user_template')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom border-secondary border-opacity-25">
    <div>
        <h1 class="h2 fw-bold text-warning">Dashboard Overview</h1>
        <p class="text-white small opacity-75">Welcome back, Admin! Here's what's happening today.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-secondary bg-opacity-10 border border-secondary border-opacity-25 rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <h6 class="text-white small text-uppercase fw-medium mb-1">Total Users</h6>
                    <h3 class="fw-bold m-0 text-warning">{{ number_format($totalUsers) }}</h3>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3 fs-4">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-secondary bg-opacity-10 border border-secondary border-opacity-25 rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <h6 class="text-white small text-uppercase fw-medium mb-1">Menu Items</h6>
                    <h3 class="fw-bold m-0 text-warning">{{ number_format($totalMenus) }}</h3>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3 fs-4">
                    <i class="bi bi-egg-fried"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-secondary bg-opacity-10 border border-secondary border-opacity-25 rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <h6 class="text-white small text-uppercase fw-medium mb-1">Active Orders</h6>
                    <h3 class="fw-bold m-0 text-success">{{ number_format($activeOrders) }}</h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3 fs-4">
                    <i class="bi bi-cart-check-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-secondary bg-opacity-10 border border-secondary border-opacity-25 rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <h6 class="text-white small text-uppercase fw-medium mb-1">Cancelled</h6>
                    <h3 class="fw-bold m-0 text-danger">{{ number_format($cancelledOrders) }}</h3>
                </div>
                <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3 fs-4">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card bg-secondary bg-opacity-10 border border-secondary border-opacity-25 rounded-3 p-4">
            <h5 class="fw-bold text-light mb-4"><i class="bi bi-bar-chart-line text-warning me-2"></i>System Analytics (Users vs Menu Records)</h5>
            <div class="position-relative w-100" style="height: 320px;">
                <canvas id="dashboardChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('dashboardChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [
                    {
                        label: 'Registered Users',
                        data: [120, 250, 480, 710, 950, {{ $totalUsers }}],
                        backgroundColor: '#ffc107', 
                        borderColor: '#ffc107',
                        borderWidth: 1
                    },
                    {
                        label: 'Menu Items Added',
                        data: [30, 45, 55, 60, 75, {{ $totalMenus }}],
                        backgroundColor: 'rgba(255, 255, 255, 0.15)', 
                        borderColor: 'rgba(255, 255, 255, 0.4)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#fff',
                            font: { weight: 'bold' }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }, 
                        ticks: { color: '#fff', font: { weight: '500' } }
                    },
                    y: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#fff' }
                    }
                }
            }
        });
    });
</script>
@endsection