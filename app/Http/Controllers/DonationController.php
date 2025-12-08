<?php

namespace App\Http\Controllers;

use App\Services\PohonHarapanApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DonationController extends Controller
{
    protected $api;

    public function __construct(PohonHarapanApi $api)
    {
        $this->api = $api;
    }

    public function store(Request $request)
    {
        // die(var_dump($request->payment_proof)); // Test line to ensure route is reachable
        $request->validate([
            'project_id' => 'required',
            'amount' => 'required|numeric',
            'tree_quantity' => 'required|numeric',
            'payment_proof' => 'required|image|max:2048',
        ]);


        // Gunakan postMultipart yang sudah kita buat sebelumnya
        $response = $this->api->postMultipart(
            '/donations',
            $request->except('payment_proof'),
            ['payment_proof' => $request->file('payment_proof')]
        );


        if (isset($response['message']) && !isset($response['errors'])) {
            return redirect()->route('user.dashboard')
                ->with('success', 'Donasi berhasil dikirim! Silakan pantau status di dashboard.');
        }

        // Handle error message khusus dari backend (misal: pending transaction)
        $errorMsg = $response['message'] ?? 'Gagal memproses donasi.';
        return back()->with('error', $errorMsg)->withInput();
    }

    public function instructions($id)
    {
        // Fetch donation details from API (Assumes backend has an endpoint for this)
        // You might need to add Route::get('/donations/{id}', ...) in your backend API
        $donation = $this->api->get("/donations/{$id}");

        if (!$donation) {
            return redirect()->route('home')->with('error', 'Data donasi tidak ditemukan.');
        }

        return view('donations.instructions', compact('donation'));
    }

    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $url = config('app.backend_api_url') . "/donations/{$id}/upload-proof";

        $response = Http::attach(
            'payment_proof',
            file_get_contents($request->file('payment_proof')->getRealPath()),
            $request->file('payment_proof')->getClientOriginalName()
        )->post($url);

        if ($response->successful()) {
            return redirect()->route('donations.instructions', $id)
                ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi.');
        }

        return back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }
}
