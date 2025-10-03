<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    /**
     * Display a listing of reporters (Admin only)
     */
    public function index()
    {
        $reporters = User::where('role', 'reporter')->get();
        return response()->json($reporters);
    }

    /**
     * Store a newly created reporter (Admin only)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $reporter = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'reporter',
        ]);

        return response()->json($reporter, 201);
    }

    /**
     * Display the specified reporter (Admin only)
     */
    public function show(User $user)
    {
        if ($user->role !== 'reporter') {
            return response()->json(['message' => 'User is not a reporter'], 404);
        }
        
        return response()->json($user);
    }

    /**
     * Update the specified reporter (Admin only)
     */
    public function update(Request $request, User $user)
    {
        if ($user->role !== 'reporter') {
            return response()->json(['message' => 'User is not a reporter'], 404);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|min:6',
        ]);

        $data = $request->only(['name', 'email']);
        
        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return response()->json($user);
    }

    /**
     * Remove the specified reporter (Admin only)
     */
    public function destroy(User $user)
    {
        if ($user->role !== 'reporter') {
            return response()->json(['message' => 'User is not a reporter'], 404);
        }

        $user->delete();
        return response()->json(['message' => 'Reporter deleted successfully']);
    }
}
