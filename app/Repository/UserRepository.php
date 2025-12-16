<?php

namespace App\Repository;

use App\Interfaces\UserInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class UserRepository implements UserInterface
{
    protected $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function register(array $data)
    {
        $data = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' =>  Hash::make($data['password']),
        ];

        $save = $this->model->create($data);

        $result = customResponse([
            'status' => Response::HTTP_CREATED,
            'message' => 'User registered successfully',
            'body' => $save
        ]);

        return $result;
    }

    public function userDetail($userId)
    {
        $detail = $this->model->find($userId);

        $result = customResponse([
            'status' => Response::HTTP_FOUND,
            'message' => 'User detail retrieved successfully',
            'body' => $detail
        ]);

        return $result;
    }

    public function login(array $credentials)
    {

        $data = [
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ];
        $result = customResponse();
        if (!Auth::attempt($data)) {
            $result = customResponse([
                'status' => Response::HTTP_UNAUTHORIZED,
                'message' => 'Invalid credentials',
                'body' => null,
                'token' => null
            ]);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $token = $user->createToken('API Token')->plainTextToken;

        $result = customResponse([
            'status' => Response::HTTP_ACCEPTED,
            'message' => 'valid credentials',
            'body' => null,
            'token' => $token
        ]);


        return $result;
    }

    public function logout($userId)
    {
        $auth = $this->model->find($userId);
        $auth->tokens()->delete();

        $result = customResponse([
            'status' => Response::HTTP_NO_CONTENT,
            'message' => 'Logged out successfully',
            'body' => null,
            'token' => null
        ]);

        return $result;
    }
}
