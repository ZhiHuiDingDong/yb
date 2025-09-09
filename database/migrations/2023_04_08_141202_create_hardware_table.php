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
        Schema::create('hardware', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->default(0)->comment('店铺id');
            $table->integer('storeId')->default(0)->comment('门店id');
            $table->integer('type')->default(2)->comment('设备类型 1小票机2标签机3云音响');
            $table->string('vendor')->nullable()->comment('esLink 易联云 feie 飞蛾');
            $table->text('config')->nullable()->comment('配置');
            $table->integer('ruleId')->comment('打印规则');
            $table->integer('sort')->default(0);
            $table->string('notes', 11)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->boolean('display')->nullable()->default(true)->comment('1启用2禁用');
            $table->string('access_token')->nullable();
            $table->string('refresh_token')->nullable();
            $table->integer('expires_in')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hardware');
    }
};
