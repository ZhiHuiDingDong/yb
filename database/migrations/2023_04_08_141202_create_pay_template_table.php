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
        Schema::create('pay_template', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->string('type', 50)->nullable();
            $table->string('title', 50);
            $table->text('data')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->integer('uniacid')->default(0)->index('uniacidIndex');
            $table->string('notes', 50)->nullable();
            $table->integer('state')->default(0);
            $table->integer('storeId')->default(0);
            $table->string('channel', 50)->default('0');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pay_template');
    }
};
