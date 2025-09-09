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
        Schema::table('queuing_up', function (Blueprint $table) {
            if (!Schema::hasColumn('queuing_up', 'day')) {
                $table->date('day')->nullable()->index('index_day');
            }
            if (!Schema::hasColumn('queuing_up', 'deleted_at')) {
                $table->softDeletes();
            }
            if (!Schema::hasColumn('queuing_up', 'score')) {
                $table->integer('score')->default(0);
            }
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
