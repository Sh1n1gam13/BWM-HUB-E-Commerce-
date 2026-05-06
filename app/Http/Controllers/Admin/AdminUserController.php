<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'customer')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with(['orders'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function ban($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_banned' => !$user->is_banned]);
        $status = $user->is_banned ? 'banned' : 'unbanned';
        return back()->with('success', "User {$status} successfully!");
    }
}