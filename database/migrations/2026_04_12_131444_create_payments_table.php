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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->onDelete('cascade');
        $table->string('snap_token')->nullable();
        $table->string('transaction_id')->nullable();
        $table->enum('status', ['pending', 'settlement', 'expire', 'cancel'])->default('pending');
        $table->timestamps();
    });
}
};
