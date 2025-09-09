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
        Schema::create('store_notice', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('storeId')->default(0);
            $table->integer('uniacid')->default(0);
            $table->string('title')->nullable();
            $table->text('contents')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->integer('sort')->default(0);
            $table->integer('type')->default(0)->comment('1公告2帮助中心');
            $table->timestamp('startTime')->nullable();
            $table->timestamp('endTime')->nullable();
            $table->integer('state')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('store_notice');
    }
};
