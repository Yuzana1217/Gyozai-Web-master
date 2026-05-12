<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateSafetyStocksTable extends Migration
{
    private $table_name = 'safety_stocks';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->string('item_number', 2)->comment('商品番号');
            $table->string('base_number', 2)->comment('拠点番号');
            $table->dateTime('start_datetime')->comment('データ開始日時');
            $table->dateTime('end_datetime')->nullable()->comment('データ終了日時');
            $table->integer('safety_stock_count')->default(0)->comment('安全在庫数量');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary(['item_number', 'base_number', 'start_datetime'], 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment '安全在庫マスタ'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
