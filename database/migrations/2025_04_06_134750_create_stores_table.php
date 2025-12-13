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
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('store_name', 255);
            $table->string('store_type', 10)->default('warehouse'); // Type of store (e.g., warehouse, site store)
            $table->integer('dept_id')->default(1); // Department ID if applicable
            $table->string('store_consignee_name', 255)->nullable();
            $table->string('store_consignee_address', 255)->nullable();
            $table->string('store_location_address', 255)->nullable();
            $table->boolean('is_active')->default(true); // Indicates if the store is active
            $table->timestamps();
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
