<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();

            // Customer Data
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();

            // Treatment Info
            $table->unsignedBigInteger('treatment_type_id')->nullable();
            $table->string('treatment_name')->nullable(); // e.g. Nail Art, Natural Nail

            // AI Related (Design configuration)
            $table->unsignedBigInteger('shape_id')->nullable();
            $table->unsignedBigInteger('color_id')->nullable();
            $table->unsignedBigInteger('finish_id')->nullable();
            $table->json('accessories_ids')->nullable(); // multi-select

            $table->string('ai_generated_image')->nullable(); // URL hasil gambar

            // Total Price
            $table->integer('total_price')->default(0);

            // Payment Status
            $table->enum('payment_status', ['Pending', 'Lunas'])->default('Pending');

            // Reservation Time
            $table->date('reservation_date')->nullable();

            $table->timestamps();

            // FK (optional for future)
            $table->foreign('treatment_type_id')->references('id')->on('treatment_types')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
