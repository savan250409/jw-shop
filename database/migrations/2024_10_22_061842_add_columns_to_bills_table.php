<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToBillsTable extends Migration
{
    public function up()
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('customer_name');
            $table->date('bill_date');
            $table->string('invoice_no')->unique();
            $table->json('weight');
            $table->decimal('total_labor_cost', 10, 2);
            $table->decimal('total_fine_cost', 10, 2);
            $table->decimal('remain_labor_cost', 10, 2);
            $table->decimal('remain_fine_cost', 10, 2);
            $table->json('item_code');
            $table->json('item_name');
        });
    }

    public function down()
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn([
                'customer_id',
                'customer_name',
                'bill_date',
                'invoice_no',
                'weight',
                'total_labor_cost',
                'total_fine_cost',
                'remain_labor_cost',
                'remain_fine_cost',
                'item_code',
                'item_name'
            ]);
        });
    }
}

