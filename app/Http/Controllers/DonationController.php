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
        // 1. Validate Input (Frontend Validation)
        $request->validate([
            'project_id' => 'required',
            'amount' => 'required|numeric|min:10000',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        // 2. Send Data to Backend API
        $response = $this->api->post('/donations', [
            'project_id' => $request->project_id,
            'amount' => $request->amount,
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // 3. Handle API Response
        if (isset($response['id'])) {
            return redirect()->route('donations.instructions', $response['id'])
                ->with('success', 'Donasi berhasil dibuat. Silakan selesaikan pembayaran.');
        }

        return back()->with('error', 'Gagal memproses donasi. Silakan coba lagi.')->withInput();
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
