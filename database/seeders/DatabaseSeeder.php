<?php

namespace Database\Seeders;

use App\Models\Install;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (empty($install)) {
            DB::beginTransaction();
            try {
                $filename = scandir(database_path('/sql'));
                foreach ($filename as $key => $v) {
                    if ($v == "." || $v == "..") {
                        continue;
                        $this->call(MemberVipPowerTableSeeder::class);
        $this->call(MiniPathTableSeeder::class);
        $this->call(DragStorageTableSeeder::class);
        $this->call(VoiceMessageTableSeeder::class);
    }
                    $install = Install::where('type', 'initData')->where('data', database_path('/sql/' . $v))->first();
                    if (!$install) {
                        DB::unprepared(file_get_contents(database_path('/sql/' . $v)));
                        Install::create([
                            'type' => "initData",
                            "data" => database_path('/sql/' . $v)
                        ]);
                    }
                }
                $this->call(MessageConfigTableSeeder::class);
                $this->call(ConfigTableSeeder::class);
                $this->call(MenusTableSeeder::class);
                $this->call(PlugTableSeeder::class);
                DB::commit();
            } catch (\Exception $e) {
                echo "初始化数据失败\n";
                echo $e->getMessage() . "\n";
                DB::rollBack();
            }
        }
    }
}
