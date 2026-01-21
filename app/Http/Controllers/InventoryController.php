<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
 public function index(Request $request)
    {
        $query = Material::query();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('supplier', 'like', "%{$search}%")
                  ->orWhere('project', 'like', "%{$search}%");
            });
        }
        
        $materials = $query->orderBy('name')->get();
        $lowStockCount = Material::lowStock()->count();
        $totalMaterials = Material::count();
        
        return view('inventory.index', compact('materials', 'lowStockCount', 'totalMaterials'));
    }

    public function stockInOut(Request $request)
    {
        $query = Material::query();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }
        
        $materials = $query->orderBy('name')->get();
        $lowStockCount = Material::lowStock()->count();
        $totalMaterials = Material::count();
        
        // Get top 5 most used materials this month
        $topMaterials = InventoryTransaction::where('type', 'stock_out')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->select('material_id', DB::raw('SUM(quantity) as total'))
            ->groupBy('material_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->with('material')
            ->get();
        
        return view('inventory.stock-inout', compact('materials', 'lowStockCount', 'totalMaterials', 'topMaterials'));
    }

    public function threshold(Request $request)
    {
        $query = Material::query();
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('supplier', 'like', "%{$search}%");
            });
        }
        
        $materials = $query->orderBy('name')->get();
        
        return view('inventory.threshold', compact('materials'));
    }

    public function history(Request $request)
    {
        $query = InventoryTransaction::with('material')->orderBy('created_at', 'desc');
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('material', function($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                })->orWhere('project', 'like', "%{$search}%");
            });
        }
        
        $transactions = $query->paginate(20);
        
        return view('inventory.history', compact('transactions'));
    }

    public function addStock(Request $request)
    {
        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'quantity' => 'required|numeric|min:0.01',
            'remarks' => 'nullable|string'
        ]);

        DB::transaction(function() use ($request) {
            $material = Material::findOrFail($request->material_id);
            $material->stock += $request->quantity;
            $material->save();

            InventoryTransaction::create([
                'material_id' => $material->id,
                'type' => 'stock_in',
                'quantity' => $request->quantity,
                'remaining_stock' => $material->stock,
                'remarks' => $request->remarks
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Stock added successfully'
        ]);
    }

    public function useStock(Request $request)
    {
        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'quantity' => 'required|numeric|min:0.01',
            'project' => 'nullable|string',
            'remarks' => 'nullable|string'
        ]);

        $material = Material::findOrFail($request->material_id);

        if ($request->quantity > $material->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock'
            ], 422);
        }

        DB::transaction(function() use ($request, $material) {
            $material->stock -= $request->quantity;
            $material->save();

            InventoryTransaction::create([
                'material_id' => $material->id,
                'type' => 'stock_out',
                'quantity' => $request->quantity,
                'remaining_stock' => $material->stock,
                'project' => $request->project,
                'remarks' => $request->remarks
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Stock used successfully'
        ]);
    }

    public function updateThreshold(Request $request)
    {
        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'threshold' => 'required|numeric|min:0'
        ]);

        $material = Material::findOrFail($request->material_id);
        $material->threshold = $request->threshold;
        $material->save();

        return response()->json([
            'success' => true,
            'message' => 'Threshold updated successfully'
        ]);
    }

    public function lowStock()
    {
        $materials = Material::lowStock()->get();
        return response()->json($materials);
    }

    public function createMaterial(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'supplier' => 'required|string|max:255',
            'stock' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'project' => 'nullable|string|max:255',
            'threshold' => 'required|numeric|min:0'
        ]);

        $material = Material::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Material created successfully',
            'material' => $material
        ]);
    }
}
