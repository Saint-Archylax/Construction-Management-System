@extends('layouts.app')

@section('title', 'Stock In/Out')

@section('content')
<script src="https://cdn.lordicon.com/lordicon.js"></script>
<div class="page-header">
    <h1 class="page-title">Inventory Management</h1>
    <div class="search-box">
        <form method="GET" action="{{ route('inventory.stock-inout') }}" id="searchForm">
            <input type="text" name="search" placeholder="Search" value="{{ request('search') }}">
            <button type="submit" class="search-icon" style="border:none;background:none;cursor:pointer;"><i class="fa-solid fa-magnifying-glass fa-lg" style="color: #000000;"></i></button>
        </form>
    </div>
</div>


<div class="tabs">
    <a href="{{ route('inventory.index') }}" class="tab">Overview</a>
    <a href="{{ route('inventory.stock-inout') }}" class="tab active">Stock-in / Stock-out</a>
    <a href="{{ route('inventory.threshold') }}" class="tab">Set Threshold</a>
    <a href="{{ route('inventory.history') }}" class="tab">Record History</a>
</div>


<div style="display: flex; gap: 20px;">
    <div style="flex: 1;">
        <div class="content-wrapper">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Material</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($materials as $material)
                        <tr>
                            <td>{{ $material->name }}</td>
                            <td>
                                <div class="button-container">
                                    <button class="btn btn-green btn-sm" onclick="openAddStock({{ $material->id }}, '{{ $material->name }}', {{ $material->stock }}, '{{ $material->unit }}')">
                                        <i class="fa-solid fa-plus fa-sm" style="color: #ffffff;"></i> Stock-in
                                    </button>
                                    <button class="btn btn-red btn-sm" onclick="openUseStock({{ $material->id }}, '{{ $material->name }}', {{ $material->stock }}, '{{ $material->unit }}')">
                                        <i class="fa-solid fa-minus" style="color: #ffffff;"></i> Stock-out
                                    </button>
                                <div class="button-container">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div style="width: 320px;">
  
        <div class="stat-card warning">
            <div class="warning-header">
                <div class="warning-icon-box">
                    <lord-icon
                        src="https://cdn.lordicon.com/lltgvngb.json"
                        trigger="loop"
                        delay="500"
                        colors="primary:#ffcc00,secondary:#ffcc00"
                        style="width:25px;height:25px">
                    </lord-icon>
                </div>
                <div class="warning-title">Low Stock<br>Materials</div>
            </div>
            <div class="warning-text">All items that are close to running out and need replenishment.</div>
            <button class="btn btn-yellow" onclick="showLowStock()">View</button>
        </div>
        

        <div class="stat-card total" style="margin-top: 20px;">
            <div style="font-size: 16px; font-weight: 600; margin-bottom: 10px;">Total Material Types</div>
            <div class="total-number">{{ $totalMaterials }}</div>
        </div>
        
  
        <div style="background: white; padding: 20px; border-radius: 12px; margin-top: 20px;">
            <div style="font-size: 15px; font-weight: 600; margin-bottom: 20px;">Top Materials Used this Month</div>
            @if($topMaterials->count() > 0)
            <canvas id="topMaterialsChart" style="max-height: 250px;"></canvas>
            <div style="margin-top: 20px;">
                @foreach($topMaterials as $index => $item)
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 12px; height: 12px; border-radius: 2px; background: {{ ['#000', '#6B8E23', '#87CEEB', '#9B9B9B', '#FFCC00'][$index] ?? '#CCC' }};"></div>
                        <span>{{ $item->material->name }}</span>
                    </div>
                    <span>{{ number_format($item->total, 2) }} {{ $item->material->unit }}</span>
                </div>
                @endforeach
            </div>
            @else
            <p style="text-align: center; color: #999;">No user can autocmarically used tis format usage data this month</p>
            @endif
        </div>
    </div>
</div>

<div class="modal" id="addStockModal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-icon">📦</div>
            <div class="modal-title">Add Stock</div>
            <button class="close-btn" onclick="closeModal('addStockModal')">×</button>
        </div>
        <div class="modal-subtitle" id="addMaterialName">Material Name</div>
        <div class="stock-info">
            <div class="stock-info-label">Current Stock</div>
            <div class="stock-info-value" id="addCurrentStock">0</div>
        </div>
        <form id="addStockForm">
            <input type="hidden" id="addMaterialId">
            <div class="form-group">
                <label class="form-label">Add Stock</label>
                <input type="number" class="form-control" id="addQuantity" placeholder="Type Here" step="0.01" min="0.01" required>
            </div>
            <button type="submit" class="btn btn-yellow" style="width: 100%;">Set</button>
        </form>
    </div>
</div>


<div class="modal" id="useStockModal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-icon">📦</div>
            <div class="modal-title">Subtract Stock</div>
            <button class="close-btn" onclick="closeModal('useStockModal')"><i class="fa-solid fa-xmark fa-sm" style="color: #FFD43B;"></i></button>
        </div>
        <div class="modal-subtitle" id="useMaterialName">Material Name</div>
        <div class="stock-info">
            <div class="stock-info-label">Current Stock</div>
            <div class="stock-info-value" id="useCurrentStock">0</div>
        </div>
        <form id="useStockForm">
            <input type="hidden" id="useMaterialId">
            <div class="form-group">
                <label class="form-label">Subtract Stock</label>
                <input type="number" class="form-control" id="useQuantity" placeholder="Type Here" step="0.01" min="0.01" required>
            </div>
            <div class="form-group">
                <label class="form-label">Project (Optional)</label>
                <input type="text" class="form-control" id="useProject" placeholder="Enter project name">
            </div>
            <button type="submit" class="btn btn-yellow" style="width: 100%;">Set</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openAddStock(id, name, stock, unit) {
    $('#addMaterialId').val(id);
    $('#addMaterialName').text(name);
    $('#addCurrentStock').text(stock + ' ' + unit);
    $('#addQuantity').val('');
    $('#addStockModal').addClass('active');
}

function openUseStock(id, name, stock, unit) {
    $('#useMaterialId').val(id);
    $('#useMaterialName').text(name);
    $('#useCurrentStock').text(stock + ' ' + unit);
    $('#useQuantity').val('');
    $('#useProject').val('');
    $('#useStockModal').addClass('active');
}

function closeModal(modalId) {
    $('#' + modalId).removeClass('active');
}

function showLowStock() {
    $.get('{{ route("inventory.low-stock") }}', function(data) {
        if (data.length === 0) {
            alert('No low stock materials!');
            return;
        }
        const list = data.map(m => `${m.name}: ${m.stock} ${m.unit} (Threshold: ${m.threshold})`).join('\n');
        alert('Low Stock Materials:\n\n' + list);
    });
}

$('#addStockForm').on('submit', function(e) {
    e.preventDefault();
    
    $.post('{{ route("inventory.add-stock") }}', {
        material_id: $('#addMaterialId').val(),
        quantity: $('#addQuantity').val()
    }, function(response) {
        alert(response.message);
        location.reload();
    }).fail(function(xhr) {
        alert(xhr.responseJSON?.message || 'An error occurred');
    });
});

$('#useStockForm').on('submit', function(e) {
    e.preventDefault();
    
    $.post('{{ route("inventory.use-stock") }}', {
        material_id: $('#useMaterialId').val(),
        quantity: $('#useQuantity').val(),
        project: $('#useProject').val()
    }, function(response) {
        alert(response.message);
        location.reload();
    }).fail(function(xhr) {
        alert(xhr.responseJSON?.message || 'An error occurred');
    });
});

// Chart
@if($topMaterials->count() > 0)
const ctx = document.getElementById('topMaterialsChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($topMaterials->pluck('material.name')) !!},
        datasets: [{
            data: {!! json_encode($topMaterials->pluck('total')) !!},
            backgroundColor: ['#000', '#6B8E23', '#87CEEB', '#9B9B9B', '#FFCC00'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
@endif

$(document).on('click', '.modal', function(e) {
    if (e.target === this) {
        $(this).removeClass('active');
    }
});
</script>
@endpush