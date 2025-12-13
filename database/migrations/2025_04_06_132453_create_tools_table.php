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
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('tool_code', 6)->unique()->nullable();
            $table->string('tool_type', 10)->default('Tool'); // Tool or Consumable
            $table->string('tool_name', 255);
            $table->text('tool_description', 500)->nullable();
            $table->integer('tool_category_id'); // Type of tool (e.g., hand tool, power tool)
            $table->string('uom', 10)->nullable();  // Unit of Measure (e.g., pcs, set, etc.)
            $table->decimal('cpu', 10, 2)->default(0); // Cost per Unit
            $table->date('dop'); // Date of Purchase
            $table->integer('quantity')->default(0); // Quantity of tools
            $table->string('status', 20)->default('OK'); // Status of the tool: OK, Damaged, In-Use, Spare or In-Repair
            $table->date('dor')->nullable(); // Date of Repair
            $table->integer('repair_cnt')->default(0); // Repair counter for the tool
            $table->date('doc')->nullable(); // Date of Calibration
            $table->integer('calibration_cnt')->default(0); // Calibration counter for the tool
            $table->boolean('is_hired')->default(false); // Is the tool hired from?
            $table->integer('dept_id')->default(0); // Department ID for the tool
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes(); // Soft delete for the transaction
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};
