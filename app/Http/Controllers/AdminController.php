<?php

namespace App\Http\Controllers;

use App\Services\PohonHarapanApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    protected $api;

    public function __construct(PohonHarapanApi $api)
    {
        $this->api = $api;
    }

    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $success = $this->api->login($request->email, $request->password);

        if ($success) {
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function dashboard()
    {
        // Middleware should check if Session::has('api_token')
        $stats = $this->api->get('/admin/dashboard-stats');
        return view('admin.dashboard', compact('stats'));
    }

    public function projects()
    {
        $projects = $this->api->get('/admin/projects');
        return view('admin.projects.index', ['projects' => $projects['data'] ?? []]);
    }

    public function logout()
    {
        $this->api->post('/logout');
        Session::forget(['api_token', 'user']);
        return redirect()->route('home');
    }
}
