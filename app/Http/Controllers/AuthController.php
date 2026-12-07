<?php
namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }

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

            // Data tambahan ini terpisah dari status autentikasi
            session(['last_login' => now()]);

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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        //$googleUser = Socialite::driver('google')->user();

        $googleUser = Socialite::driver('google')
                        ->SetHttpClient(new Client(['verifiy'=>false]))
                        ->stateless()
                        ->user();

        $email_user = $googleUser->email;

        //dd($email_user);

        // - Cek Apakah email ada
        $user = User::where('email',$email_user)->first();

        // - jika ada -> redirect dashbaord
        if($user){
            Auth::login($user);
            session(['last_login' => now()]);
            return redirect()->intended(route('dashboard.index'));
        }

        // - jika tidak -> redirect ke halman login + info errornya
        return redirect()->route('auth.login')
                ->withErrors('Email '.$email_user.' tidak dikenali!');

    }
}
