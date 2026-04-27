<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
     public function login()
{
    if (session()->has('user_id')) {
        return redirect('/dashboard');
    }

    return view('auth.login');
}

    public function authenticate(Request $request)
{
    $user = User::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {

        session([
            'user_id' => $user->id,
            'nama' => $user->name,
            'role' => $user->role
        ]);

        return redirect('/dashboard')->with('success','Login berhasil');
    }

    return back()->with('error','Login gagal');
}

    public function logout()
    {
        session()->flush();
        return redirect('/login')->with('success','Logout berhasil');
    }

    
}
