<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPackagePerLotToItemsTable extends Migration
{
    private $table_name = 'items';

    public function up()
    {
        Schema::table($this->table_name, static function (Blueprint $table) {
            $table->integer('package_per_lot')
                ->default(24)
                ->comment('ロットの袋数')
                ->after('weight');
        });
    }

    public function down()
    {
        Schema::table($this->table_name, static function (Blueprint $table) {
            $table->dropColumn('package_per_lot');
        });
    }
}
