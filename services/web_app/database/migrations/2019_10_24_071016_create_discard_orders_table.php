<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateDiscardOrdersTable extends Migration
{
    private $table_name = 'discard_orders';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->integer('discard_order_number')->comment('廃棄指示番号');
            $table->date('production_date')->comment('製造年月日');
            $table->string('serial_number', 2)->comment('連番');
            $table->string('base_number', 2)->comment('拠点番号');
            $table->dateTime('ordered_at')->comment('指示日時');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary([
                'discard_order_number',
                'production_date',
                'serial_number',
                'base_number',
            ], 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment '廃棄指示データ'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
