<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Users\UsersService;
use Inertia\Inertia;

class UsersController extends Controller
{
    protected $userService;

    public function __construct(UsersService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = User::select('id', 'name', 'email', 'is_active')->get();

        return Inertia::render('Users/List', [
            'users' => $users
        ]);
    }
}
