<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('_invoice_items', function (Blueprint $table) {
            $table->id();
              $table->integer('product_id');
            $table->integer('qty');
             $table->decimal('price', 10, 2);    
            $table->decimal('tax', 10, 2);
            $table->decimal('total', 10, 2);
            $table->integer('invoice_id');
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
        Schema::dropIfExists('_invoice_items');
    }
}
