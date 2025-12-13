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
        Schema::create('tool_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('transaction_date'); // Date of the transaction
            $table->string('transaction_code', 10)->unique(); // storeId(3)+TranType(1)+Srl(6) Created during issue or return. Returnable Challan No.
            $table->bigInteger('ref_doc_id'); // Reference document ID (e.g., Purchase Order, Repair Order, Indent No)
            $table->string('ref_doc_number', 14); // Reference document number (e.g., Purchase Order No, Repair Order No, Indent No)
            $table->foreignId('store_id')->constrained('stores')->nullable(); // Store from where the tool is issued
            $table->string('transaction_type', 10); // Type of transaction: Issue(I),Receipt(R),Transfer(T),Return(N), ReturnReceipt(U), Purchase(P), Repair(X), Opening(O), Calibration(C)
            $table->string('status', 20)->default('Pending'); // Status of the transaction (e.g., Pending, Completed, Cancelled, On-transit, Repair Out, Callibration Out, Callibration In)
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
            $table->softDeletes(); // Soft delete for the transaction   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tool_transactions');
    }
};
