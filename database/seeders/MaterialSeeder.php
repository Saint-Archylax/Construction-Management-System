<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;

class MaterialSeeder extends Seeder
{
    public function run()
    {
        $materials = [
            ['name' => 'Concrete', 'supplier' => 'BuildPro Supply', 'stock' => 500, 'unit' => 'sacks', 'price' => 2000, 'project' => 'DPW Project - Bukidnon', 'threshold' => 100],
            ['name' => 'Plywood', 'supplier' => 'StoneMax Trading', 'stock' => 2000, 'unit' => 'pcs', 'price' => 620, 'project' => 'DPW Project - Butuan', 'threshold' => 100],
            ['name' => 'Steel', 'supplier' => 'IronGate Materials', 'stock' => 1000, 'unit' => 'pcs', 'price' => 150, 'project' => 'Road Widening - Manila', 'threshold' => 100],
            ['name' => 'Nails', 'supplier' => 'Cemexon Depot', 'stock' => 2, 'unit' => 'kg', 'price' => 50, 'project' => 'Road Widening - Dava0', 'threshold' => 50],
            ['name' => 'PVC Pipes', 'supplier' => 'HardRock Supply', 'stock' => 300, 'unit' => 'pcs', 'price' => 90, 'project' => 'Bridge - Davao City', 'threshold' => 100],
        ];

        foreach ($materials as $material) {
            Material::create($material);
        }
    }
}
