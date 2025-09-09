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
        Schema::create('mini_version', function (Blueprint $table) {
            $table->comment('');
            $table->bigIncrements('id');
            $table->string('appid')->default('')->comment('appid');
            $table->string('version')->default('')->comment('版本');
            $table->string('template_id')->default('')->comment('模板id');
            $table->string('desc')->default('')->comment('描述');
            $table->integer('state')->default(0)->comment('状态');
            $table->timestamps();
            $table->timestamp('commit_time')->nullable();
            $table->integer('auditid')->nullable()->default(0);
            $table->timestamp('audit_time')->nullable();
            $table->timestamp('audit_ok_time')->nullable();
            $table->text('reason')->nullable();
            $table->text('screenshot')->nullable();
            $table->text('autoRelease')->nullable();
            $table->timestamp('release_time')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mini_version');
    }
};
