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
        Schema::create('queuing_up', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('storeId')->default(0)->index('index_storeId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('type_id')->default(0)->index('index_type_id');
            $table->string('serialNum')->index('index_serialNum');
            $table->integer('number')->default(0)->index('index_number');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('people')->nullable();
            $table->string('contact')->nullable();
            $table->string('note')->nullable();
            $table->integer('state')->default(1);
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
        Schema::dropIfExists('queuing_up');
    }
};
