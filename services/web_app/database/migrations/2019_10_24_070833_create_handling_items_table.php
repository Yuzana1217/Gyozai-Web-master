<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateHandlingItemsTable extends Migration
{
    private $table_name = 'handling_items';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->string('base_number', 2)->comment('拠点番号');
            $table->string('item_number', 2)->comment('商品番号');
            $table->tinyInteger('delete_flg')->default(0)->comment('削除フラグ');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary(['base_number', 'item_number'], 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment '取扱商品マスタ'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
