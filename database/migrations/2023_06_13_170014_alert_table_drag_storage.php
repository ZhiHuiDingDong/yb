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
        Schema::create('drag_storage', function (Blueprint $table) {
            $table->integer('id', true)->comment('id');
            $table->string('name')->nullable()->comment('名称');
            $table->string('logo')->nullable()->comment('主图');
            $table->longText('data')->nullable()->comment('内容');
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
        //
    }
};
