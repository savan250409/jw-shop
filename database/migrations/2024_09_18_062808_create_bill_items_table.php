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
        Schema::create('bill_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bill_id');
            $table->unsignedBigInteger('item_id');
            $table->string('item_name');
            $table->integer('item_weight');
            $table->integer('labor_cost');
            $table->integer('item_fine');
            $table->integer('item_extra_cost');
            $table->integer('item_received_extra_cost');
            $table->integer('item_received_fine');

            $table->foreign('bill_id')->references('id')->on('bills')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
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
        Schema::dropIfExists('bill_items');
    }
};
