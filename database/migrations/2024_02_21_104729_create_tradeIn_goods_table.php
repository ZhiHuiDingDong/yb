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
        Schema::create('tradeIn_goods', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->integer('activityId')->default(0)->index('index_activityId');
            $table->integer('type')->default(0)->index('index_type');
            $table->integer('spuId')->default(0)->index('index_spuId');
            $table->integer('discountType')->default(0);
            $table->decimal('wmDiscount', 10)->default(0);
            $table->decimal('dnDiscount', 10)->default(0);
            $table->timestamp('startTime');
            $table->timestamp('endTime');
            $table->timestamps();
            $table->string('specMd5')->default('')->collation('utf8mb4_unicode_ci')->index('index_specMd5');
            $table->string('scenario')->nullable();
            $table->integer('state')->default(1);
            $table->string('discountLabel')->nullable();
            $table->text('rule')->nullable();
            $table->text('discountRule')->nullable();
            $table->integer('userType')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('goods_activity_goods');
    }
};
