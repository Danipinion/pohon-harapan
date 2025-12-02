<?php

namespace App\Http\Controllers;

use App\Services\PohonHarapanApi;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected $api;

    public function __construct(PohonHarapanApi $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        $response = $this->api->get('/projects', [
            'search' => $request->input('search')
        ]);

        return view('projects.index', [
            'activeProjects' => $response->activeProjects ?? [],
            'completedProjects' => $response->completedProjects ?? [],
            'pendingProjects' => $response->pendingProjects ?? [],
            'search' => $request->input('search'),
        ]);
    }

    public function show($slug)
    {
        $data = $this->api->get("/projects/{$slug}");

        if (!$data) {
            abort(404);
        }

        return view('projects.show', [
            'project' => $data->project,
            'totalTrees' => $data->totalTrees,
            'co2AbsorptionPerYear' => $data->co2AbsorptionPerYear,
            'progressPercentage' => $data->progressPercentage,
            'topDonors' => $data->topDonors,
        ]);
    }
}
