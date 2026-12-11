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
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();
        $table->foreignId('group_id')->constrained()->onDelete('cascade');
        $table->foreignId('paid_by_user_id')->constrained('users')->onDelete('cascade');
        $table->string('title');
        $table->decimal('amount', 15, 2);
        $table->string('receipt_path')->nullable();
        $table->date('expense_date');
        $table->timestamps();
    });
}

};
