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
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name');
            $table->date('bill_date');
            $table->string('invoice_no');
            $table->float('weight', 8, 2);
            $table->integer('total_labor_cost');
            $table->integer('total_fine_cost');
            $table->integer('remain_labor_cost');
            $table->integer('remain_fine_cost');
            $table->string('item_code', 10);
            $table->string('item_name')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bills');
    }
};
