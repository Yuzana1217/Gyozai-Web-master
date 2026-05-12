<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateSendAchievementsTable extends Migration
{
    private $table_name = 'send_achievements';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->integer('delivery_order_number')->comment('出荷指示番号');
            $table->date('production_date')->comment('製造年月日');
            $table->string('serial_number', 2)->comment('連番');
            $table->string('send_base_number', 2)->comment('出荷元拠点番号');
            $table->string('item_number', 2)->comment('商品番号');
            $table->string('sequential_number', 3)->comment('通番');
            $table->dateTime('canceled_at')->nullable()->comment('キャンセル日時');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary([
                'delivery_order_number',
                'production_date',
                'serial_number',
                'send_base_number',
                'item_number',
                'sequential_number',
            ], 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment '出荷実績データ'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
