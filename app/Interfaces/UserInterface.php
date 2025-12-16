<?php

namespace App\Interfaces;

interface UserInterface
{
    public function register(array $data);
    public function login(array $credentials);
    public function userDetail($userId);
    public function logOut($userId);
}
