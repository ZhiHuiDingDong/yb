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
        Schema::create('attr_value', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->index('index_uniacid');
            $table->integer('attrId')->index('index_attrId');
            $table->string('name')->comment('属性值');
            $table->string('desc')->nullable()->comment('描述');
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
        Schema::dropIfExists('attr_value');
    }
};
