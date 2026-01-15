<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('billsses', function (Blueprint $table) {
            $table->id();
    $table->foreignId('customer_id')->constrained()->onDelete('cascade');
    $table->string('customer_name');
    $table->date('bill_date');
    $table->string('invoice_no')->unique();
    $table->decimal('total_labor_cost', 10, 2);
    $table->decimal('total_fine_cost', 10, 2);
    $table->json('weight');
    $table->json('item_code');
    $table->json('item_name');
    $table->json('labor_cost');
    $table->json('item_fine');
    $table->json('item_extra_cost');
    $table->decimal('remain_labor_cost', 10, 2);
    $table->decimal('remain_fine_cost', 10, 2);
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('billsses');
    }
};

