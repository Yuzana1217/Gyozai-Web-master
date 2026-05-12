<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateUsersTable extends Migration
{
    private $table_name = 'users';

    public function up()
    {
        Schema::create($this->table_name, function (Blueprint $table) {
            $table->string('login_id', 10)->comment('ログインID');
            $table->dateTime('start_datetime')->comment('データ開始時間');
            $table->dateTime('end_datetime')->nullable()->comment('データ終了時間');
            $table->string('password', 64)->nullable()->comment('パスワード');
            $table->string('mail_address', 128)->nullable()->comment('メールアドレス');
            $table->string('creator', 2)->nullable()->comment('登録ユーザー');
            $table->dateTime('created_at')->nullable()->comment('登録日時');
            $table->string('updater', 2)->nullable()->comment('更新ユーザー');
            $table->dateTime('updated_at')->nullable()->comment('更新日時');

            $table->primary(['login_id', 'start_datetime'], 'id');
        });

        DB::statement("ALTER TABLE " . $this->table_name . " comment 'ユーザー'");
    }

    public function down()
    {
        Schema::dropIfExists($this->table_name);
    }
}
