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
        Schema::create('open_inv_edits', function (Blueprint $table) {
            $table->id();
            $table->integer('store_id');
            $table->integer('tool_id');
            $table->integer('qty_prev');
            $table->integer('qty_new');
            $table->decimal('cpu_prev', 10, 2);
            $table->decimal('cpu_new', 10, 2);
            $table->integer('user_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('open_inv_edits');
    }
};
