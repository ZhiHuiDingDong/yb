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
        Schema::create('short_link', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->comment('店铺id')->index('index_uniacid');
            $table->integer('storeId')->default(0)->comment('门店id')->index('index_storeId');
            $table->string('shortLink')->nullable()->comment('段链接');
            $table->text('wx')->comment('门店id');
            $table->text('ali')->comment('门店id');
            $table->string('type')->nullable()->comment('类型')->index('index_type');
            $table->integer('ident')->default(0)->comment('标识')->index('index_ident');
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
        //
    }
};
