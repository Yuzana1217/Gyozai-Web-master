<?php

namespace App\Repositories;

use App\Model\User;
use Prettus\Repository\Eloquent\BaseRepository;

class UsersRepository extends BaseRepository
{

    public function model()
    {
        return User::class;
    }

    public function findValidUser($loginId, $password, $columns = '*')
    {
        return $this->model->where('login_id', '=', $loginId)
            ->where('password', '=', $password)
            ->whereNull('end_datetime')
            ->orderBy('start_datetime', 'desc')
            ->select($columns)
            ->first();
    }

    public function findCurrentAvailableUser($columns = '*')
    {
        return $this->model->whereNull('end_datetime')
            ->orderBy('start_datetime', 'desc')
            ->select($columns)
            ->first();
    }
}
