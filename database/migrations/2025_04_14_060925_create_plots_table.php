<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('plots', function (Blueprint $table) {
            $table->id();
            $table->string('plot_code')->unique();           // normalized unique code
            $table->string('plot_no')->nullable()->index();  // raw KML Plot_NO
            $table->string('name')->nullable();              // optional KML <name>
            $table->json('geometry');                        // GeoJSON polygon
            $table->decimal('centroid_lat', 10, 7)->nullable();
            $table->decimal('centroid_lng', 10, 7)->nullable();
            $table->string('style_hex')->nullable();
            $table->boolean('for_sale')->default(1);
            $table->boolean('show_on_map')->default(1);
            $table->enum('status', ['available','booked','reserved','agreement','review'])->default('available');
            $table->decimal('size_sqm', 12, 2)->nullable();  // keep decimals from KML
            $table->string('land_use')->nullable();          // KML "Use"
            $table->unsignedBigInteger('use_code')->nullable();       // KML "Use Code"
            $table->string('size_east')->nullable();
            $table->string('size_west')->nullable();
            $table->string('size_north')->nullable();
            $table->string('size_south')->nullable();
            $table->string('boundary_east')->nullable();
            $table->string('boundary_west')->nullable();
            $table->string('boundary_north')->nullable();
            $table->string('boundary_south')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('category_id')->nullable()->constrained('plot_categories');
            $table->foreignId('area_id')->nullable()->constrained('plot_areas');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plots');
    }
};
