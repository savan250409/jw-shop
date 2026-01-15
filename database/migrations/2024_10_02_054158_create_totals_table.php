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
        Schema::create('totals', function (Blueprint $table) {
            $table->id();

            $table->integer('total_item_count')->default(0);
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->integer('total_bill_count')->default(0);
            $table->integer('total_customer_count')->default(0);
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->integer('total_remain_labor_cost')->default(0);
            $table->integer('total_remain_fine_cost')->default(0);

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
        Schema::dropIfExists('totals');
    }
};
