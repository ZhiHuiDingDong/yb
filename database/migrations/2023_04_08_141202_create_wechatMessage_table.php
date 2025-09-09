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
        Schema::create('wechatMessage', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0);
            $table->integer('state')->default(0);
            $table->string('tempId')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->string('notes', 50)->nullable();
            $table->string('type', 50)->nullable()->comment('模板类型');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wechatMessage');
    }
};
