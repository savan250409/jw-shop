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
        Schema::table('bill_items', function (Blueprint $table) {
            // Add columns to the 'bill_item' table
            $table->json('labor_cost')->nullable();  // JSON column for labor cost
            $table->json('item_fine')->nullable();  // JSON column for item fine
            $table->json('item_extra_cost')->nullable();  // JSON column for item extra cost
            $table->decimal('item_received_extra_cost', 10, 2)->nullable();  // Decimal for extra cost
            $table->decimal('item_received_fine', 10, 2)->nullable();  // Decimal for received fine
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

            $table->dropColumn([
                'labor_cost',
                'item_fine',
                'item_extra_cost',
                'item_received_extra_cost',
                'item_received_fine'
            ]);
        });
    }
};

