<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bill', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_id');
            $table->string('date');
            $table->string('billno');
            $table->string('items');

            $table->decimal('amt5', 10, 2);
            $table->decimal('cgst5', 10, 2);
            $table->decimal('sgst5', 10, 2);

            $table->decimal('amt12', 10, 2);
            $table->decimal('cgst12', 10, 2);
            $table->decimal('sgst12', 10, 2);
            
            $table->decimal('amt18', 10, 2);
            $table->decimal('cgst18', 10, 2);
            $table->decimal('sgst18', 10, 2);
            
            $table->decimal('amt28', 10, 2);
            $table->decimal('cgst28', 10, 2);
            $table->decimal('sgst28', 10, 2);
            
            $table->decimal('total', 10, 2);

            $table->timestamps();

            $table->foreign('supplier_id')
            ->references('id')
            ->on('supplier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill');
    }
};
