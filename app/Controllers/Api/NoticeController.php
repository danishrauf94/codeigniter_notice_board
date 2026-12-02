<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use app\services\NoticeService;

class NoticeController extends BaseController
{

    protected $noticeService;

    public function __construct(){
        $this->noticeService = new NoticeService();
    }

    private function input()
    {
        return $this->request->getJSON(true) ?? [];
    }

    public function index()
    {
        return $this->response->setJSON([
            'status' => true,
            'data' => $this->noticeService->getAll(),
        ]);
    }

    public function show($id)
    {
        $notice = $this->noticeService->getAll();

        foreach($notice as $item){
            if ((int) $item['id'] === (int) $id)
                {
                    return $this->response->setJSON([
                        'status' => true,
                        'data' => $item,
                    ]);
                }
        }

        return $this->response
            ->setStatusCode(404)
            ->setJSON([
                'status' => false,
                'message' => 'notice not found.',
            ]);
    }

    public function store()
    {
        $data = $this->input();

        $rules = [
            'title' => 'required|min_length[3]|max_length[200]',
            'message' => 'required|min_length[5]',
        ];

        if(!$this->validateData($data, $rules))
            {
                return $this->response
                    ->setStatusCode(422)
                    ->setJSON([
                        'status' => false,
                        'errors' => $this->validator->getErrors(),
                    ]);
            }

        $notice = $this->noticeService->create(
            session()->get('user_id'),
            $data
        );

        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'status' => true,
                'message' => 'notice created successfully.',
                'data' => $notice,
            ]);
    }

    public function update($id)
    {
        $data = $this->input();

        $rules = [
            'title' => 'required|min_length[3]|max_length[200]',
            'message' => 'required|min_length[5]',
        ];

        if(!$this->validateData($data, $rules))
            {
                return $this->response
                    ->setStatusCode(422)
                    ->setJSON([
                        'status' => false,
                        'errors' => $this->validator->getErrors(),
                    ]);
            }

        try{
            $notice = $this->noticeService->update($id, $data);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'notice updated successfully.',
                'data' => $notice,

            ]);

        }

        catch (\RuntimeException $e){
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'success' => false,
                    'message' => $e->getMessage(),
                ]);

        }
    }

    public function delete($id)
    {
        try{
            $this->noticeService->delete($id);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'notice deleted successfully.',
            ]);
        }
        catch(\RuntimeException $e)
        {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status' => false,
                    'message' => $e->getMessage(),
                ]);
        }
    }
}
