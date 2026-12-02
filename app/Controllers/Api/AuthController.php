<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use app\services\AuthService;

class AuthController extends BaseController
{
    protected $authService;

    public function __construct(){
        $this->authService = new AuthService();
    }

    private function input()
    {
        return $this->request->getJSON(true) ?? [];
    }

    public function register()
    {
        $data = $this->input();

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]',
            'password' => 'required|min_length[8]|max_length[255]',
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
            $user = $this->authService->register($data);

            return $this->response
                ->setStatusCode(201)
                ->setJSON([
                    'status' =>true,
                    'message' => 'registration successful.',
                    'user' => $user,
                ]);
        } catch (\RuntimeException $e)
        {
            return $this->response
                ->setStatusCode(409)
                ->setJSON([
                    'status' => false,
                    'message' => $e->getMessage(),
                ]);
        }

    }


    public function login()
    {
        $data = $this->input();

        if(
            empty($data['email']) ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
            empty($data['password'])
        )
        {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status' => false,
                    'message' => 'valid email and password are required.',
                ]);
        } 
        try{
            $user = $this->authService->login(
                $data['email'],
                $data['password']
            );

            session()->regenerate(true);

            session()->set([
                'user_id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'logged_in' => true,
            ]);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'login successful.',
                'user' => $user,
            ]);
        }catch (\RuntimeException $e) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'status' => false,
                    'message' => $e->getMessage(),
                ]);
        }
    }


    public function logout()
    {
        session()->destroy();

        return $this->response->setJSON([
            'status' => true,
            'message' => 'logout successful.',
        ]);
    }

    public function profile()
    {
        return $this->response->setJSON([
            'status' => true,
            'user' => [
                'id' => session()->get('user_id'),
                'name' => session()->get('name'),
                'email' => session()->get('email'),
                'role' => session()->get('role'),
            ],
        ]);
    }
}
