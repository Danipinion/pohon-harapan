<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class PohonHarapanApi
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.backend_api_url', 'http://localhost:8000/api');
    }

    public function get($endpoint, $params = [])
    {
        $response = Http::acceptJson()->get($this->baseUrl . $endpoint, $params);
        return $response->successful() ? $response->object() : null;
    }

    public function post($endpoint, $data = [])
    {
        $response = Http::acceptJson()->post($this->baseUrl . $endpoint, $data);
        return $response->json();
    }

    public function login($email, $password)
    {
        $response = Http::post($this->baseUrl . '/login', [
            'email' => $email,
            'password' => $password,
        ]);

        if ($response->successful()) {
            Session::put('api_token', $response->json('token'));
            Session::put('user', $response->json('user'));
            return true;
        }

        return false;
    }
}
