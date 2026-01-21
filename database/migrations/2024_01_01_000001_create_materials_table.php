<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaterialsTable extends Migration
{
    public function up()
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('supplier');
            $table->decimal('stock', 15, 2)->default(0);
            $table->string('unit')->default('pcs');
            $table->decimal('price', 15, 2);
            $table->string('project')->nullable();
            $table->decimal('threshold', 15, 2)->default(100);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('materials');
    }
};

