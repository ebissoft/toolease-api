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
    Schema::create('indents', function (Blueprint $table) {
      $table->id();
      $table->string('indent_number', 20)->unique();
      $table->date('indent_date');
      $table->foreignId('store_id')->constrained('stores'); // Type Project Site only
      $table->text('requirement_remarks')->nullable(); // Reason for indent
      $table->string('status')->default('Pending'); // Pending, Approved, Rejected, Completed
      $table->foreignId('user_id')->constrained('users'); // User must be Site Engineer
      $table->foreignId('approver_id')->constrained('users'); // User must have approve-indent permission
      $table->foreignId('approved_by')->nullable()->constrained('users'); // User must be Project Manager
      $table->foreignId('rejected_by')->nullable()->constrained('users'); // User must be Project Manager
      $table->text('rejected_remarks')->nullable(); // Reason for rejection
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('indents');
  }
};
