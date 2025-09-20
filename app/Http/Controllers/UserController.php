<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // GET /users
    public function index()
    {
        $users = User::orderBy('name')->get(); // تمرير جميع المستخدمين
        return view('users.index', compact('users'));
    }

    // GET /users/create
    public function create()
    {
        return view('users.create');
    }

    // POST /users
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $data['password'] = bcrypt($data['password']); // تشفير كلمة السر
        User::create($data); // تخزين المستخدم

        return redirect()->route('users.index')->with('success', 'تم إضافة المستخدم');
    }

    // GET /users/{user}/edit
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // PUT/PATCH /users/{user}
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'تم تعديل المستخدم');
    }

    // DELETE /users/{user}
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'تم حذف المستخدم');
    }

    // GET /users/{user}  ← هذه دالة show
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }
}
