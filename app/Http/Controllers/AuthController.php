<?php

namespace App\Http\Controllers;

use App\Services\PohonHarapanApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    protected $api;

    public function __construct(PohonHarapanApi $api)
    {
        $this->api = $api;
    }

    // Tampilkan Form Register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Proses Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        // Kirim ke API Backend
        $response = $this->api->post('/register', $request->all());

        if (isset($response['message']) && !isset($response['error'])) {
            return redirect()->route('login')->with('success', 'Registrasi berhasil! Mohon tunggu verifikasi admin sebelum login.');
        }

        // Handle Error validasi dari API
        return back()->with('error', $response['message'] ?? 'Gagal mendaftar.')->withInput();
    }


    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses Login User
    public function login(Request $request)
    {

        $success = $this->api->login($request->email, $request->password);

        if ($success) {
            $user = Session::get('user');
            if (isset($user['role']) && $user['role'] == 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }

        return back()->with('error', 'Login gagal. Cek email/password atau status verifikasi akun Anda.');
    }

    public function logout()
    {
        Session::forget(['api_token', 'user']);
        return redirect()->route('home');
    }
}
