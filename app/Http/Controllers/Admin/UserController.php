<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index() {
        $users = User::orderByDesc('id')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user) {
        $user->load('profile','orders');
        return view('admin.users.show', compact('user'));
    }

    public function destroy(User $user) {
        $user->delete();
        return back()->with('status', 'Пользователь удалён');
    }
}
