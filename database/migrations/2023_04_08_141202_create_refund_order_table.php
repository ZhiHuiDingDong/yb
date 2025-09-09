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
        Schema::create('refund_order', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->string('takeOutNo', 50)->nullable();
            $table->string('refundNo', 50)->nullable();
            $table->integer('state');
            $table->text('data');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('refund_order');
    }
};
