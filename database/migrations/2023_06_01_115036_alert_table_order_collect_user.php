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
        Schema::create('order_collect_user', function (Blueprint $table) {
            $table->id();
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('collectId')->default(0)->index('index_collectId');
            $table->integer('userId')->default(0)->index('index_userId');
            $table->integer('total')->default(0);
            $table->integer('issus')->default(0);
            $table->integer('integral')->default(0);
            $table->decimal('balance', 10, 2)->default(0);
            $table->text('couponCount');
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
