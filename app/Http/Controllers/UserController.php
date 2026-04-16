<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'name' => 'required|string|max:80',
        'lastname' => 'required|string|max:80',
        'birthdate' => 'required|date',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'phone_number' => 'nullable|string|max:15',
        'user_type_id' => 'nullable|integer',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $user = User::Create($validated);

        return response()->json($user, 201);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:80',
            'lastname' => 'sometimes|string|max:80',
            'birthdate' => 'sometimes|date',
            'email' => 'sometimes|email|unique:users,email,' .$id .',user_id',
            'password' => 'sometimes|min:8',
            'phone_number' => 'sometimes|string|max:15',
            'is_active' => 'boolean',
            'user_type_id' => 'sometimes|integer',
        ]);

        $user->update($validated);
        return response()->json($user);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'User successfully deleted']);
    }
}
