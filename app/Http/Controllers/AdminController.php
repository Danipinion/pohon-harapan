<?php

namespace App\Http\Controllers;

use App\Services\PohonHarapanApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminController extends Controller
{
    protected $api;

    public function __construct(PohonHarapanApi $api)
    {
        $this->api = $api;
    }

    public function users()
    {
        // Ambil list pending users
        $users = $this->api->get('/admin/users/pending');
        // die(var_dump($users));
        return view('admin.users.index', ['users' => $users ?? []]);
    }

    public function verifyUser($id)
    {
        $this->api->put("/admin/users/{$id}/verify");
        return back()->with('success', 'User berhasil diverifikasi!');
    }

    public function dashboard()
    {
        // Mengambil data statistik dari endpoint baru
        $stats = $this->api->get('/admin/dashboard-stats');

        // Fallback jika API error/kosong
        $summary = $stats->summary ?? (object)['totalProjects' => 0, 'totalDonations' => 0, 'totalTrees' => 0, 'totalDonors' => 0];
        $chartData = $stats->chart ?? [];
        $recentActivity = $stats->recent_activity ?? [];

        return view('admin.dashboard', compact('summary', 'chartData', 'recentActivity'));
    }

    // List Project
    public function projects(Request $request)
    {
        $page = $request->input('page', 1);
        $search = $request->input('search'); // Ambil input search

        // Kirim search ke Backend
        $response = $this->api->get('/admin/projects', [
            'page' => $page,
            'search' => $search
        ]);

        $projects = [];

        if (isset($response->data)) {
            $projects = new LengthAwarePaginator(
                $response->data,
                $response->total,
                $response->per_page,
                $response->current_page,
                ['path' => route('admin.projects.index')]
            );

            // Penting: Tambahkan query string ke link pagination agar search tidak hilang saat pindah halaman
            if ($search) {
                $projects->appends(['search' => $search]);
            }
        }

        return view('admin.projects.index', ['projects' => $projects]);
    }

    // Form Create
    public function create()
    {
        return view('admin.projects.create');
    }

    // Proses Simpan Project Baru
    public function store(Request $request)
    {
        // Kirim data ke API (Validation dilakukan di Backend juga, tapi baiknya validasi basic di sini)
        $response = $this->api->postMultipart(
            '/admin/projects',
            $request->except('image'), // Data text
            ['image' => $request->file('image')] // Data file
        );

        if (isset($response['project'])) {
            return redirect()->route('admin.projects.index')->with('success', 'Project berhasil dibuat!');
        }
        return back()->with('error', 'Gagal membuat project.')->withInput();
    }

    // Form Edit
    public function edit($id)
    {
        $project = $this->api->get("/admin/projects/{$id}");

        // Ambil history updates terpisah agar lebih rapi
        $updates = $this->api->get("/admin/projects/{$id}/updates");

        return view('admin.projects.edit', [
            'project' => $project ?? null,
            'updates' => $updates ?? []
        ]);
    }

    // Proses Update
    public function update(Request $request, $id)
    {
        $response = $this->api->put("/admin/projects/{$id}", $request->all());

        if (isset($response['message'])) {
            return redirect()->back()->with('success', 'Data proyek berhasil diperbarui.');
        }
        return back()->with('error', 'Gagal memperbarui data.');
    }

    public function storeUpdate(Request $request, $id)
    {
        $response = $this->api->post("/admin/projects/{$id}/updates", $request->all());
        if (isset($response['message'])) {
            return redirect()->back()->with('success', 'Kabar terbaru berhasil dipublikasikan!');
        }
        return back()->with('error', 'Gagal memposting kabar.');
    }

    // Proses Hapus (Soft Delete)
    public function destroy($id)
    {
        $this->api->delete("/admin/projects/{$id}");
        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil dihapus.');
    }

    public function logout()
    {
        Session::forget(['api_token', 'user']);
        return redirect()->route('admin.login')->with('success', 'Anda telah logout.');
    }

    public function donations(Request $request)
    {
        $page = $request->input('page', 1);

        // Panggil endpoint backend: indexDonations
        // Pastikan route backend: Route::get('donations', [ApiAdminController::class, 'indexDonations']);
        $response = $this->api->get('/admin/donations', ['page' => $page]);

        $donations = [];
        if (isset($response->data)) {
            $donations = new LengthAwarePaginator(
                $response->data,
                $response->total,
                $response->per_page,
                $response->current_page,
                ['path' => route('admin.donations.index')]
            );
        }

        return view('admin.donations.index', ['donations' => $donations]);
    }

    // Proses Verifikasi (Terima/Tolak)
    public function updateDonationStatus(Request $request, $id)
    {
        // $request->status akan bernilai 'paid' atau 'rejected'
        // $request->admin_notes (optional, jika rejected)

        $response = $this->api->put("/admin/donations/{$id}/status", $request->all());

        if (isset($response['message'])) {
            $statusMsg = $request->status == 'paid' ? 'diterima' : 'ditolak';
            return back()->with('success', "Donasi berhasil {$statusMsg}.");
        }

        return back()->with('error', 'Gagal memperbarui status donasi.');
    }
}
