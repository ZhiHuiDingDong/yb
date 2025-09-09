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
        Schema::create('store_config', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->longText('data');
            $table->integer('storeId')->comment('平台');
            $table->string('ident', 100)->comment('标识');
            $table->string('name', 100)->comment('备注');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('store_config');
    }
};
