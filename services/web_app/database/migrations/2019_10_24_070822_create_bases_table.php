<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateBasesTable extends Migration
{
    private $table_name = 'bases';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->string('base_number', 2)->comment('拠点番号');
            $table->dateTime('start_datetime')->comment('データ開始時間');
            $table->dateTime('end_datetime')->nullable()->comment('データ終了時間');
            $table->tinyInteger('base_div')->comment('拠点区分');
            $table->string('base_name', 50)->nullable()->comment('拠点名称');
            $table->tinyInteger('safety_stock_flg')->default(0)->comment('安全在庫フラグ');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary(['base_number', 'start_datetime'], 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment '拠点マスタ'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
