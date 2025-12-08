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
    protected function getHeaders()
    {
        $headers = ['Accept' => 'application/json'];
        if (Session::has('api_token')) {
            $headers['Authorization'] = 'Bearer ' . Session::get('api_token');
        }
        return $headers;
    }

    public function get($endpoint, $params = [])
    {
        $response = Http::withHeaders($this->getHeaders())->get($this->baseUrl . $endpoint, $params);
        return $response->successful() ? $response->object() : null;
    }

    public function post($endpoint, $data = [])
    {
        $response = Http::withHeaders($this->getHeaders())->post($this->baseUrl . $endpoint, $data);
        return $response->json();
    }

    public function put($endpoint, $data = [])
    {
        $response = Http::withHeaders($this->getHeaders())->put($this->baseUrl . $endpoint, $data);
        return $response->json();
    }

    public function delete($endpoint)
    {
        $response = Http::withHeaders($this->getHeaders())->delete($this->baseUrl . $endpoint);
        return $response->json();
    }

    public function login($email, $password)
    {
        $response = Http::post($this->baseUrl . '/login', [
            'email' => $email,
            'password' => $password,
        ]);


        if ($response->successful()) {
            Session::put('api_token', $response->json('access_token'));
            Session::put('user', $response->json('user'));
            Session::save();
            return true;
        }


        return false;
    }
    public function postMultipart($endpoint, $data = [], $files = [])
    {
        $request = Http::withHeaders($this->getHeaders())->asMultipart();

        // Attach text fields
        foreach ($data as $key => $value) {
            $request->attach($key, $value);
        }

        // Attach files
        foreach ($files as $key => $file) {
            if ($file) {
                $request->attach($key, file_get_contents($file->getRealPath()), $file->getClientOriginalName());
            }
        }

        $response = $request->post($this->baseUrl . $endpoint);
        return $response->json();
    }
}
