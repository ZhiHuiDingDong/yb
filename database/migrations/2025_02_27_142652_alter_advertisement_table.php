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
        \DB::table('advertisement')->insert([
            [
                'sort' =>1,
                'title' => '店铺到期提醒',
                'material_type' => 1,
                'display' => 0,
                'content' => '<p>您的店铺已到期。为确保您的业务不受影响，请及时联系管理员续费。如您已续费，请忽略此通知。如有任何疑问或需要协助，请随时与我们联系，我们将竭诚为您服务！</p><p>再次感谢您的支持，祝您生意兴隆，万事如意！</p>'
            ]
        ]);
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
