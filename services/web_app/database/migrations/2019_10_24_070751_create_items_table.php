<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateItemsTable extends Migration
{
    private $table_name = 'items';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->string('item_number', 2)->comment('商品番号');
            $table->dateTime('start_datetime')->comment('データ開始日時');
            $table->dateTime('end_datetime')->nullable()->comment('データ終了日時');
            $table->string('item_name', 128)->comment('商品名称');
            $table->integer('freshness_days')->default(0)->comment('消費期限');
            $table->integer('weight')->default(0)->comment('重量');
            $table->string('parent_item_number', 2)->nullable()->comment('親商品番号');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary(['item_number', 'start_datetime'], 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment '商品マスタ'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
