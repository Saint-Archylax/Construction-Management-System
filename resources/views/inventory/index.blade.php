@extends('layouts.app')

@section('title', 'Inventory Overview')

@section('content')
<script src="https://cdn.lordicon.com/lordicon.js"></script>
<div class="page-header">
    <h1 class="page-title">Inventory Management</h1>
    <div class="search-box">
        <form method="GET" action="{{ route('inventory.index') }}" id="searchForm">
            <input type="text" name="search" placeholder="Search" value="{{ request('search') }}">
            <button type="submit" class="search-icon" style="border:none;background:none;cursor:pointer;"><i class="fa-solid fa-magnifying-glass fa-lg" style="color: #000000;"></i></button>
        </form>
    </div>
</div>


<div class="tabs">
    <a href="{{ route('inventory.index') }}" class="tab active">Overview</a>
    <a href="{{ route('inventory.stock-inout') }}" class="tab">Stock-in / Stock-out</a>
    <a href="{{ route('inventory.threshold') }}" class="tab">Set Threshold</a>
    <a href="{{ route('inventory.history') }}" class="tab">Record History</a>
</div>


<div class="content-wrapper">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Supplier</th>
                    <th>Remaining Stock</th>
                    <th>Price</th>
                    <th>Project</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $material)
                <tr>
                    <td>
                        @if($material->isLowStock())
                            <span class="warning-icon">
                            <lord-icon
                                src="https://cdn.lordicon.com/lltgvngb.json"
                                trigger="loop"
                                delay="500"
                                colors="primary:#ffcc00,secondary:#ffcc00"
                                style="width:30px;height:30px">
                            </lord-icon>  
                            </span> 
                        @endif
                        {{ $material->name }}
                    </td>
                    <td>{{ $material->supplier }}</td>
                    <td>{{ number_format($material->stock, 0) }} {{ $material->unit }}</td>
                    <td>₱{{ number_format($material->price, 0) }}/{{ $material->unit === 'pcs' ? 'pc' : $material->unit }}</td>
                    <td>{{ $material->project ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">No materials found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Create Material Button -->
<button class="create-btn" onclick="openCreateMaterialModal()" title="Add New Material">+</button>

<!-- Create Material Modal -->
<div class="modal" id="createMaterialModal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-icon">IN</i></div>
            <div class="modal-title">Create New Material</div>
            <button class="close-btn" onclick="closeModal('createMaterialModal')">×</button>
        </div>
        <div class="modal-subtitle">Add a new material to inventory</div>
        <form id="createMaterialForm">
            <div class="form-group">
                <label class="form-label">Material Name</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="form-group">
                <label class="form-label">Supplier</label>
                <input type="text" class="form-control" name="supplier" required>
            </div>
            <div class="form-group">
                <label class="form-label">Initial Stock *</label>
                <input type="number" class="form-control" name="stock" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label">Unit *</label>
                <input type="text" class="form-control" name="unit" placeholder="e.g., pcs, kg, sacks" required>
            </div>
            <div class="form-group">
                <label class="form-label">Price *</label>
                <input type="number" class="form-control" name="price" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label">Project</label>
                <input type="text" class="form-control" name="project">
            </div>
            <div class="form-group">
                <label class="form-label">Threshold *</label>
                <input type="number" class="form-control" name="threshold" step="0.01" min="0" required>
            </div>
            <button type="submit" class="btn btn-yellow" style="width: 100%;">Create Material</button>
        </form>
    </div>
</div>
@endsection


@push('scripts')
<script>
function openCreateMaterialModal() {
    $('#createMaterialModal').addClass('active');
}

function closeModal(modalId) {
    $('#' + modalId).removeClass('active');
}

$('#createMaterialForm').on('submit', function(e) {
    e.preventDefault();
    
    $.post('{{ route("inventory.create-material") }}', $(this).serialize(), function(response) {
        alert(response.message);
        location.reload();
    }).fail(function(xhr) {
        alert(xhr.responseJSON?.message || 'An error occurred');
    });
});

$(document).on('click', '.modal', function(e) {
    if (e.target === this) {
        $(this).removeClass('active');
    }
});
</script>
@endpush
