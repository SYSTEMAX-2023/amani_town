<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('map_layers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('area_id')->index();
            $table->string('name')->nullable();     // e.g. "Boundary / Road", "Center line 1"
            $table->string('layer_type')->nullable()->index(); // e.g. 'road','centerline','plots','other'
            $table->json('geojson');               // FeatureCollection stored as JSON
            $table->json('style')->nullable();     // JSON: { fill: '#000', color: '#fff', weight: 2, interactive: false }
            $table->integer('z_index')->default(0); // drawing order (smaller drawn first)
            $table->boolean('interactive')->default(false); // if features react to clicks
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->foreign('area_id')->references('id')->on('plot_areas')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('map_layers');
    }
};
