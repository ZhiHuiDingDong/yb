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
        Schema::create('roles', function (Blueprint $table) {
            $table->comment('');
            $table->increments('id');
            $table->string('name', 10)->default('')->comment('角色名称');
            $table->unsignedInteger('uniacid')->default(0)->comment('平台id:0总后台');
            $table->timestamps();
            $table->softDeletes();
            $table->string('module', 20)->default('admin')->comment('模块');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('roles');
    }
};
