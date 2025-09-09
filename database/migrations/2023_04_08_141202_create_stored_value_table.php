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
        Schema::create('stored_value', function (Blueprint $table) {
            $table->comment('');
            $table->integer('id', true);
            $table->string('name');
            $table->decimal('amount', 10)->default(0);
            $table->integer('integralGive')->default(0);
            $table->float('balanceGive', 10)->default(0);
            $table->integer('levelGive')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();
            $table->integer('integralSwitch')->default(0);
            $table->integer('balanceSwitch')->default(0);
            $table->integer('levelSwitch')->default(0);
            $table->integer('uniacid')->default(0);
            $table->integer('sort')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stored_value');
    }
};
