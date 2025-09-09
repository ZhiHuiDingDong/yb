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
        Schema::create('wechat_reply', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->string('title', 50);
            $table->string('keyword', 200);
            $table->string('type', 20);
            $table->integer('rules');
            $table->text('data');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('sort')->default(0);
            $table->integer('channel');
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
        Schema::dropIfExists('wechat_reply');
    }
};
