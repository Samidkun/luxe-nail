<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();

            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();

            $table->foreignId('treatment_type_id')
                ->nullable()
                ->constrained('treatment_types')
                ->onDelete('set null');

            $table->string('treatment_name')->nullable();
            $table->unsignedBigInteger('shape_id')->nullable();
            $table->unsignedBigInteger('color_id')->nullable();
            $table->unsignedBigInteger('finish_id')->nullable();

            $table->json('accessories_ids')->nullable();
            $table->string('ai_generated_image')->nullable();

            $table->integer('total_price')->default(0);

            $table->enum('payment_status', ['Pending', 'Lunas'])
                ->default('Pending');

            $table->date('reservation_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
