@extends('layout.user_template')

@section('content')
<main class="col-md-9 col-lg-10 px-md-4 py-4">
    <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom border-secondary">
        <h1 class="h3 fw-bold text-warning m-0">WICK Food Directory</h1>
        <button class="btn btn-warning fw-bold" data-bs-toggle="modal" data-bs-target="#addMenuModal">
            <i class="bi bi-plus-circle-fill"></i> Add Food Item
        </button>
    </div>

    <div class="row g-2 mb-4">
        @foreach(['burgers' => 'Burgers', 'filipino' => 'Filipino Food', 'drinks' => 'Drinks', 'meals' => 'Meals'] as $key => $label)
        <div class="col-6 col-md-3">
            <button onclick="filterCategory('group-{{ $key }}')" class="btn btn-dark border-secondary w-100 py-2 shadow-sm">
                <span class="d-block fw-bold text-white small">WICK {{ $label }}</span>
            </button>
        </div>
        @endforeach
        <div class="col-12 text-end">
            <button onclick="filterCategory('all')" class="btn btn-sm btn-link text-warning text-decoration-none">
                <i class="bi bi-arrow-clockwise"></i> Reset View
            </button>
        </div>
    </div>

    <div id="foodDirectoryContainer">
        @foreach($categories as $categoryKey => $items)
        <div id="group-{{ $categoryKey }}" class="mb-5 food-group">
            <h4 class="text-warning fw-bold border-start border-warning border-4 ps-3 mb-4 text-uppercase">
                {{ $categoryKey }}
            </h4>
            
            <div class="row g-3">
                @foreach($items as $item)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-sm border-0 bg-light">
                        <img src="{{ $item->image ? asset('storage/'.$item->image) : asset('images/default.png') }}" 
                             class="card-img-top" style="height: 160px; object-fit: cover;">
                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="fw-bold mb-1 text-truncate">{{ $item->name }}</h6>
                            <p class="text-warning fw-bold mb-1 fs-5">₱{{ number_format($item->price, 2) }}</p>
                            <p class="small text-muted mb-3"><i class="bi bi-clock"></i> {{ $item->serving_time }} mins</p>
                            
                            <div class="mt-auto d-flex gap-2">
                                <button class="btn btn-sm btn-outline-info w-100" onclick="openEditModal({{ json_encode($item) }})">Edit</button>
                                <form action="{{ route('food.destroy', $item->id) }}" method="POST" class="w-100">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Sigurado ka ba?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</main>

<div class="modal fade" id="addMenuModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('food.store') }}" method="POST" enctype="multipart/form-data" class="modal-content bg-dark text-white">
            @csrf
            <div class="modal-header"><h5 class="text-warning">Add New Item</h5></div>
            <div class="modal-body">
                <input type="file" name="image" class="form-control mb-2">
                <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                <select name="category" class="form-select mb-2" required>
                    <option value="burgers">Burgers</option>
                    <option value="filipino">Filipino Food</option>
                    <option value="drinks">Drinks</option>
                    <option value="meals">Meals</option>
                </select>
                <input type="number" name="price" class="form-control mb-2" placeholder="Price" required>
                <input type="number" name="serving_time" class="form-control mb-2" placeholder="Serving Time (mins)" required>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning">Save Item</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="editMenuModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editForm" method="POST" enctype="multipart/form-data" class="modal-content bg-dark text-white">
            @csrf @method('PUT')
            <div class="modal-header"><h5 class="text-warning">Edit Food Item</h5></div>
            <div class="modal-body">
            <input type="file" name="image" class="form-control mb-2">
                <input type="text" name="name" id="edit_name" class="form-control mb-2" required>
                <select name="category" id="edit_category" class="form-select mb-2">
                    <option value="burgers">Burgers</option>
                    <option value="filipino">Filipino Food</option>
                    <option value="drinks">Drinks</option>
                    <option value="meals">Meals</option>
                </select>
                <input type="number" name="price" id="edit_price" class="form-control mb-2" required>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-warning">Update Item</button></div>
        </form>
    </div>
</div>

<script>
    function filterCategory(targetId) {
        const groups = document.querySelectorAll('.food-group');
        groups.forEach(g => g.style.display = (targetId === 'all' || g.id === targetId) ? 'block' : 'none');
    }

    function openEditModal(item) {
        document.getElementById('edit_name').value = item.name;
        document.getElementById('edit_category').value = item.category;
        document.getElementById('edit_price').value = item.price;
        document.getElementById('editForm').action = `/food/${item.id}`;
        new bootstrap.Modal(document.getElementById('editMenuModal')).show();
    }
</script>
@endsection