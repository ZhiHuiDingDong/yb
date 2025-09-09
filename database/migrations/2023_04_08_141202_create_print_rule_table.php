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
        Schema::create('print_rule', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->integer('uniacid');
            $table->integer('storeId')->nullable()->default(0);
            $table->integer('printId');
            $table->integer('type')->default(1)->comment('1前台 2后厨');
            $table->text('scene')->nullable()->comment('1外卖');
            $table->text('config');
            $table->text('md5Str');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->string('name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('print_rule');
    }
};
