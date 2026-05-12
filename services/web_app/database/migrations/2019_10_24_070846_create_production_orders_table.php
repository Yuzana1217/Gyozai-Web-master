<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateProductionOrdersTable extends Migration
{
    private $table_name = 'production_orders';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->integer('production_order_number')->comment('製造指示番号');
            $table->string('base_number', 2)->comment('拠点番号');
            $table->string('item_number', 2)->comment('商品番号');
            $table->integer('order_quantity')->comment('指示数量');
            $table->dateTime('ordered_at')->comment('指示日時');
            $table->dateTime('read_at')->nullable()->comment('既読日時');
            $table->dateTime('completed_at')->nullable()->comment('完了日時');
            $table->dateTime('canceled_at')->nullable()->comment('キャンセル日時');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary('production_order_number', 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment '製造指示データ'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
