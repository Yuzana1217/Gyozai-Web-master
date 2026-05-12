<?php

namespace App\Services;

use App\Repositories\UsersRepository;

use Illuminate\Support\Facades\Mail;
use App\Mail\SendPassword;

class MailService implements MailServiceInterface
{

    private $encryptService;
    private $usersRepository;

    public function __construct(
        EncryptServiceInterface $encryptService,
        UsersRepository $usersRepository
    ) {
        $this->encryptService = $encryptService;
        $this->usersRepository = $usersRepository;
    }

    /*
     * パスワードをメールをで送ります
     */
    public function sendPassword()
    {
        // データベースでユーザーを見つけます
        $user = $this->usersRepository->findCurrentAvailableUser([
            'login_id',
            'mail_address',
            'password'
        ]);

        // 秘密鍵でパスワードを暗号化解除します
        $password = $this->encryptService->decrypt($user['password']);

        // 認証情報はメールで出します
        Mail::send(new SendPassword(
            $user['login_id'],
            $user['mail_address'],
            $password
        ));
    }

}
