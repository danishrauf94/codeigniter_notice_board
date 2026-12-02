<?php

namespace app\services;

use app\repositories\UserRepository;

class AuthService
{
    protected $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function register(array $data)
    {
        if($this->users->findByEmail($data['email']))
            {
                throw new \RuntimeException('email already registered.');
            }

        $this->users->create(
            [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role' => 'member',

            ]
        );

        return $this->users->findById($userId);
    }


    public function login($email, $password)
    {
        $user = $this->users->findByEmail($email);

        if(!$user || !password_verify($password, $user['password']))
            {
                throw new RuntimeException('invalid email or password.');
            }

        unset($user['password']);

        return $user;

    }
}