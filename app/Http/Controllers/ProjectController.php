<?php

namespace App\Http\Controllers;

use App\Services\PohonHarapanApi;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class ProjectController extends Controller
{
    protected $api;

    public function __construct(PohonHarapanApi $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        // 1. Ambil data dari API (sudah terfilter search dari backend jika ada)
        $response = $this->api->get('/projects', [
            'search' => $request->input('search')
        ]);

        // 2. Konversi respon ke Collection agar mudah difilter
        // Backend mengembalikan format { "data": [...] }
        $allProjects = collect($response->data ?? []);

        // 3. Kelompokkan berdasarkan status
        $activeProjects = $allProjects->where('status', 'active');
        $pendingProjects = $allProjects->where('status', 'pending');
        $completedProjects = $allProjects->where('status', 'completed');

        return view('projects.index', [
            'projects' => $allProjects, // Untuk cek jika kosong sama sekali
            'activeProjects' => $activeProjects,
            'completedProjects' => $completedProjects,
            'pendingProjects' => $pendingProjects,
            'search' => $request->input('search'),
        ]);
    }

    public function show($slug)
    {
        $data = $this->api->get("/projects/{$slug}");
        if (!$data) abort(404);

        // Cek Status Pending (Logic Frontend)
        $hasPendingDonation = false;

        if (session('user')) {
            // Kita ambil history donasi user untuk cek
            $myDonations = $this->api->get('/my-donations');

            if (isset($myDonations->data)) {
                foreach ($myDonations->data as $donation) {
                    if ($donation->project_id == $data->project->id && $donation->status == 'pending') {
                        $hasPendingDonation = true;
                        break;
                    }
                }
            }
        }

        return view('projects.show', [
            'project' => $data->project,
            'totalTrees' => $data->totalTrees ?? 0,
            'co2AbsorptionPerYear' => $data->co2AbsorptionPerYear ?? 0,
            'progressPercentage' => $data->progressPercentage ?? 0,
            'topDonors' => $data->topDonors ?? [],
            'updates' => $data->project->project_updates ?? [],
            'hasPendingDonation' => $hasPendingDonation,
        ]);
    }
}
