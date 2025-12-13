<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indent_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indent_id')->constrained('indents')->onDelete('cascade');
            $table->foreignId('tool_id')->constrained('tools')->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->integer('qty_issued')->default(0);
            $table->string('unit')->nullable(); // Unit of measurement (e.g., pcs, kg, etc.)
            $table->boolean('is_approved')->default(false); // Indicates if the item was approved
            $table->string('remarks', 255)->nullable(); // Additional notes or remarks for rejection
            $table->string('status')->default('Pending'); // Pending, Issued, Part-Issued, Completed, 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indent_items');
    }
};
