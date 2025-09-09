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
        Schema::create('spu_specIds', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->comment('标题')->index('index_uniacid');
            $table->integer('spuId')->comment('spuId')->index('index_spuId');
            $table->integer('specId')->comment('spuId')->index('index_specId');
            $table->timestamps();
        });
        
        Schema::create('spu_specValueIds', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->integer('uniacid')->comment('标题')->index('index_uniacid');
            $table->integer('spuId')->comment('spuId')->index('index_spuId');
            $table->integer('specId')->comment('spuId')->index('index_specId');
            $table->integer('valueId')->comment('valueId')->index('index_valueId');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_spu_spec_ids');
    }
};
