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
        Schema::create('drinks_storage', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('sort')->default(0);
            $table->integer('uniacid')->default(0)->index('index_uniacid');
            $table->text('storeIds');
            $table->string('name')->nullable();
            $table->string('logo')->nullable();
            $table->string('unit')->nullable();
            $table->integer('day')->default(0);
            $table->string('desc')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('drinks_storage');
    }
};
