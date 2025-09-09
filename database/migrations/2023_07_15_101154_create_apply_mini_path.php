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
        Schema::create('apply_mini_path', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable();
            $table->integer('uniacid')->index('index_uniacid');
            $table->integer('channel')->index('index_orderSn');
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
        Schema::dropIfExists('apply_mini_path');
    }
};
