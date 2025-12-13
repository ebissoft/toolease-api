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
        Schema::create('ret_challan_hdrs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger("transaction_id")->unsigned()->unique();
            $table->string('challan_no')->unique();
            $table->date('challan_date');
            $table->string('order_no')->nullable();
            $table->date('order_date')->nullable();
            $table->string('ref_pack_list_no')->nullable();
            $table->string('vehicle_no')->nullable();
            $table->bigInteger('user_id')->nullable();
            $table->string('cn_no')->nullable();
            $table->timestamps();   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ret_challan_hdrs');
    }
};
