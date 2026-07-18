<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        if (!auth()->user()->is_admin) {
            abort(403, 'Halaman ini khusus admin.');
        }

        $users = User::latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }
}