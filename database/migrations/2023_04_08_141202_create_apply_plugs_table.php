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
        Schema::create('apply_plugs', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('plugId')->default(0);
            $table->integer('source');
            $table->integer('state')->default(0)->comment('状态0未授权1已授权');
            $table->integer('display')->default(0)->comment('1显示2隐藏');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->timestamp('startTime')->nullable();
            $table->integer('uniacid')->default(0)->index('uniacidIndex');
            $table->timestamp('endTime')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apply_plugs');
    }
};
