<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_items', function (Blueprint $table) {

            $table->dropForeign(['item_id']);


            $table->longText('item_id')->change();


            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_items', function (Blueprint $table) {

            $table->dropForeign(['item_id']);

            $table->unsignedBigInteger('item_id')->change();


            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
        });
    }
};

