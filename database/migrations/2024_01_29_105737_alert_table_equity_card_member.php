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
        Schema::table('equity_card_member', function (Blueprint $table) {
            if (!Schema::hasColumn('equity_card_member', 'updated_at')) {
                $table->timestamp('updated_at');
            }
            if (!Schema::hasColumn('equity_card_member', 'created_at')) {
                $table->timestamp('created_at');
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
