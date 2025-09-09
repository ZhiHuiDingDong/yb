<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Redis;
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
        $redis = Redis::connection('cache');
        $configprefix = config('cache.prefix');
        $keys = $redis->keys($configprefix . ':InstoreCheckout:*');
        $configprefix2 = config('database.redis.options.prefix');
        foreach ($keys as $key) {
            $redis->del(str_replace($configprefix2, '', $key));
        }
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
