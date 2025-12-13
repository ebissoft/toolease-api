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
        Schema::create('tool_in_uses', function (Blueprint $table) {
            $table->id();   
            $table->date('doi');                    // Date of Issue
            $table->string('transaction_type');            // Transaction type (e.g., issue, receipt)
            $table->unsignedBigInteger('store_id');  // Foreign key to stores table
            $table->unsignedBigInteger('tool_id');  // Foreign key to tools table
            $table->integer('qty')->default(0);     // Quantity in use
            $table->unsignedBigInteger('user_id');   // Foreign key to users table
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tool_in_uses');
    }
};
