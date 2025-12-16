<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Repository\UserRepository;
use Illuminate\Http\Request;

class AuthenticationController extends Controller
{
    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register(RegisterRequest $request)
    {
        $result = $this->userRepository->register($request->validated());
        return $result;
    }

    public function login(LoginRequest $request)
    {
        $result = $this->userRepository->login($request->validated());
        return $result;
    }

    public function userDetail(Request $request)
    {
        $result = $this->userRepository->userDetail($request->user()->id);
        return $result;
    }

    public function logOut(Request $request)
    {
        $result = $this->userRepository->logOut($request->user()->id);
        return $result;
    }
}
