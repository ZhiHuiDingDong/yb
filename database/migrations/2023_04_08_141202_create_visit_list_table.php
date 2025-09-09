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
        Schema::create('visit_list', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('uniacid')->default(0)->index('uniacidIndex');
            $table->string('type', 5)->default('1');
            $table->string('model', 20)->default('');
            $table->string('route', 100)->default('');
            $table->string('ip', 30)->default('');
            $table->string('request_type', 20)->default('get');
            $table->integer('userId')->default(0)->index('userIndex')->comment('用户Id');
            $table->string('post_str');
            $table->timestamp('created_at')->useCurrent()->index('createdAtIndex');
            $table->string('method', 20);
            $table->timestamp('updated_at');
            $table->integer('shop_id')->default(0)->index('shopIdIndex')->comment('门店ID');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('visit_list');
    }
};
