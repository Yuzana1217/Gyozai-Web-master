<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateVatDiscardAchievementsTable extends Migration
{
    private $table_name = 'vat_discard_achievements';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->integer('vat_discard_number')->comment('バット廃棄番号');
            $table->float('vat_discard_quantity', 3, 2)->comment('バット廃棄数');
            $table->string('item_number', 2)->comment('商品番号');
            $table->string('base_number', 2)->comment('拠点番号');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary('vat_discard_number', 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment 'バット廃棄実績データ'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
