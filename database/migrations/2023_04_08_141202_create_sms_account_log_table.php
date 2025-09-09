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
        Schema::create('sms_account_log', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->integer('uniacid')->default(0)->index('uniacidIndex');
            $table->string('notes')->nullable();
            $table->string('value', 50)->default('0');
            $table->integer('adminId')->default(0);
            $table->integer('type')->default(0);
            $table->integer('atLast')->default(0);
            $table->integer('behavior')->nullable()->default(1);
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
        Schema::dropIfExists('sms_account_log');
    }
};
