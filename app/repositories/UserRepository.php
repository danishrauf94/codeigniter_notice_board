<?php

namespace app\repositories;

use app\Models\User;

class UserRepository 
{
    protected $model;

    public function __construct()
    {
        $this->model = new User();
    }

    public function findByEmail($email)
    {
        return $this->model
            ->where('email', $email)
            ->first();
    }

    public function findById($id)
    {
        return $this->model->find($id);
            
    }

    public function create(array $data)
    {
        return $this->model->insert($data);
            
    }
    
}