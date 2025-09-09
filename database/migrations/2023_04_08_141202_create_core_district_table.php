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
        Schema::create('core_district', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->string('name', 50)->default('')->comment('省市区名称');
            $table->integer('level')->nullable()->default(0)->comment('等级');
            $table->integer('pid')->nullable()->default(0)->comment('上级ID');
            $table->integer('state')->nullable()->default(0)->comment('状态');
            $table->integer('sort')->nullable()->default(0)->comment('排序');
            $table->string('pinyin', 200)->nullable()->default('')->comment('拼音');
            $table->string('latitude', 20)->nullable()->default('');
            $table->string('longitude', 20)->nullable()->default('');
            $table->string('pinyin_prefix', 3)->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->integer('code')->default(0)->index('code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('core_district');
    }
};
