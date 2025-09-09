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
        Schema::create('member_subscribe', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->string('openId')->index('openidIndex');
            $table->string('unionid')->index('unionidIndex');
            $table->integer('subscribe')->default(0);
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
        Schema::dropIfExists('member_subscribe');
    }
};
