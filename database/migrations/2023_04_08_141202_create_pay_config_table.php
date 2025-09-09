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
        Schema::create('pay_config', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->string('channel', 50)->default('0');
            $table->string('payType', 20);
            $table->integer('templateId')->default(0);
            $table->integer('state')->default(0);
            $table->timestamp('created_at')->nullable()->index('createdAtIndex');
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();
            $table->integer('uniacid')->default(0)->index('uniacidIndex');
            $table->integer('isDefault')->default(0);
            $table->integer('storeId')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pay_config');
    }
};
