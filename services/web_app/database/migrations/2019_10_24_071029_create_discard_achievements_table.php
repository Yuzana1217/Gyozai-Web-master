<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateDiscardAchievementsTable extends Migration
{
    private $table_name = 'discard_achievements';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->integer('discard_number')->comment('廃棄番号');
            $table->date('production_date')->comment('製造年月日');
            $table->string('serial_number', 2)->comment('連番');
            $table->string('base_number', 2)->comment('拠点番号');
            $table->string('item_number', 2)->comment('商品番号');
            $table->string('sequential_number', 3)->comment('通番');
            $table->string('discard_base_number', 2)->comment('廃棄拠点番号');
            $table->string('discard_reason', 128)->comment('廃棄理由');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary([
                'discard_number',
                'production_date',
                'serial_number',
                'base_number',
                'item_number',
                'sequential_number',
            ], 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment '廃棄実績データ'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
