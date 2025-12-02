<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        return User::all();
    }

    // POST /api/users
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ]);

        return User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
    }

    // GET /api/users/{id}
    public function show($id)
    {
        return User::findOrFail($id);
    }

    // PUT /api/users/{id}
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update($request->only(['name', 'email']));

        if ($request->password) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return $user;
    }

    // DELETE /api/users/{id}
    public function destroy($id)
    {
        return User::destroy($id);
    }
    public function stats()
{
    return [
        'por_dia' => User::whereDate('created_at', today())->count(),
        'por_semana' => User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        'por_mes' => User::whereMonth('created_at', now()->month)->count()
    ];
}

}
