<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller {
    public function index() { return User::all(); }

    public function store(Request $request) {
        $user = User::create([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);
        return response()->json($user, 201);
    }

    public function show(User $user) { return $user; }

    public function update(Request $request, User $user) {
        $user->update($request->only(['username','role']));
        if ($request->password) {
            $user->password = bcrypt($request->password);
            $user->save();
        }
        return response()->json($user, 200);
    }

    public function destroy(User $user) {
        $user->delete();
        return response()->json(null, 204);
    }
}