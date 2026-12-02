<?php

namespace app\repositories;

use app\Models\Notice;

class NoticeRepository
{
    protected $model;

    public function __construct()
    {
        $this->model = new Notice();
    }

    public function getAll()
    {
        return $this->model
            ->select('notices.*, users.name as author')
            ->join('users', 'users.id = notices.user_id')
            ->orderBy('notices.created_at', 'DESC')
            ->findAll();
    }

    public function findById($id)
    {
        return $this->model->find($id);
            
    }

    public function create(array $data)
    {
        return $this->model->insert($data);
            
    }

    public function update($id, array $data)
    {
        return $this->model->update($id, $data);
            
    }

    public function delete($id)
    {
        return $this->model->delete($id);
            
    }
    
}