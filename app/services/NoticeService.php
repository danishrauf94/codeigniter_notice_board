<?php

namespace app\services;

use app\repositories\NoticeRepository;

class NoticeService
{
    protected $notices;

    public function __construct()
    {
        $this->notices = new NoticeRepository();
    }

    public function getAll()
    {
        return $this->notices->getAll();
    }

    public function create($userId, array $data)
    {
        $id = $this->notices->create(
            [
                'user_id' => $userId,
                'title' => $data['title'],
                'message' => $data['message'],

            ]
        );

        return $this->notices->findById($id);
    }

    public function update($id, array $data)
    {
        $notice = $this->notices->findById($id);
        
        if(!$notice)
            {
                throw new \RuntimeException('notice not found.');
            }

        $this->notices->update($id,[
            'title' => $data['title'],
            'message' => $data['message'],
        ]);

        return $this->notices->findById($id);
    }


    public function delete($id)
    {
        $notice = $this->notices->findById($id);
        
        if(!$notice)
            {
                throw new \RuntimeException('notice not found.');
            }


        return $this->notices->delete($id);
    }
    

}