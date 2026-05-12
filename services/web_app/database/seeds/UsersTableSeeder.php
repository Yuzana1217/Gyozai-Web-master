<?php

use App\Services\EncryptServiceInterface;
use Illuminate\Database\Seeder;
use App\Model\User;
use Carbon\Carbon;

class UsersTableSeeder extends Seeder
{

    private $encryptService;

    public function __construct(
        EncryptServiceInterface $encryptService
    ) {
        $this->encryptService = $encryptService;
    }

    public function run()
    {
        $user = new User;
        $now = Carbon::now();

        $user->fill([
            'login_id' => 'root',
            'start_datetime' => $now,
            'end_datetime' => null,
            'password' => $this->encryptService->encrypt('1402'),
            'mail_address' => 'jun.osumi@1402.jp',
            'creator' => '00',
            'created_at' => $now,
            'updater' => null,
            'updated_at' => null
        ]);

        $user->save();
    }

}
