<?php

namespace App\Http\Controllers;

use App\Contracts\UserServiceInterface;

class UserController extends Controller
{
    public function __construct(protected UserServiceInterface $userService) {}

    public function index()
    {
        $users = $this->userService->getAllUsers();

        return view('users', ['users' => $users]);
    }
}
