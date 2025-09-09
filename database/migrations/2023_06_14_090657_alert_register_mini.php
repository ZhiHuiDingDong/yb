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
        Schema::table('register_mini', function (Blueprint $table) {
            if (!Schema::hasColumn('register_mini', 'type')) {
                $table->integer('type')->default(1)->comment('类型');
            }
            if (!Schema::hasColumn('register_mini', 'openid')) {
                $table->string('openid')->nullable()->comment('管理员openid');
            }
            if (!Schema::hasColumn('register_mini', 'openid')) {
                $table->string('unique_id')->nullable()->comment('unique_id');
            }
            if (!Schema::hasColumn('register_mini', 'authorize_url')) {
                $table->string('authorize_url')->nullable()->comment('authorize_url');
            }
            if (!Schema::hasColumn('register_mini', 'appName')) {
                $table->string('appName')->nullable()->comment('appName');
            }
            if (!Schema::hasColumn('register_mini', 'legal_persona_idcard')) {
                $table->string('legal_persona_idcard')->nullable()->comment('legal_persona_idcard');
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
