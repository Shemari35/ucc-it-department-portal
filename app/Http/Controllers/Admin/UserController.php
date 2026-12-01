<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;

class UserController extends Controller
{
    /**
     * List all user accounts.
     */
    public function index()
    {
        $users = User::orderByDesc('is_admin')->orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the Create User form (replaces public registration).
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Save a new user created by an administrator.
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // hashed by the 'hashed' cast on the User model
        ]);

        // is_admin is deliberately not in $fillable, so it can't be slipped into
        // a form. It is set explicitly here from the checkbox.
        $user->forceFill(['is_admin' => $request->boolean('is_admin')])->save();

        $role = $user->is_admin ? 'administrator' : 'user';

        return redirect()
            ->route('admin.users.index')
            ->with('success', "{$user->name} was created as a {$role}.");
    }
}
