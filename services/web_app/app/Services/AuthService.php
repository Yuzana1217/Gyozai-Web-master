<?php

namespace App\Services;

use App\Repositories\UsersRepository;

class AuthService implements AuthServiceInterface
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
     * データベースに有効なユーザーがいることを確認します
     */
    public function isValidUser($credentials)
    {
        return $this->usersRepository->findValidUser(
            $credentials['login_id'],
            $this->encryptService->encrypt($credentials['password']),
            [ 'login_id' ]
        );
    }

}
