<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        //Cek validasi input form login
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        //Cek apakah $credentials tersedia di database
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            //set Session
            $request->session()->regenerate();

            //Diarahkan ke halaman dashboard
            return redirect()->intended(route('dashboard.index'))
                ->with('success', 'Login berhasil!');
        }

        // $user = User::where('email',$request->email)->first();
        // if($user && Hash::check($request->password, $user->password)){
        //     //set Session
        //     $request->session()->regenerate();

        //     //Diarahkan ke halaman dashboard
        //     return redirect()->intended(route('dashboard.index'))
        //         ->with('success', 'Login berhasil!');
        // }


        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }
}
