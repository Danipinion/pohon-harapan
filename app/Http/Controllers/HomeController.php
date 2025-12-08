<?php

namespace App\Http\Controllers;

use App\Services\PohonHarapanApi;
use Illuminate\Http\Request;

use function Pest\Laravel\json;

class HomeController extends Controller
{
    protected $api;

    public function __construct(PohonHarapanApi $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $data = $this->api->get('/home-stats');
        // die(json_encode($data));

        if (!$data) {
            $data = (object) [
                'active_projects' => [],
                'completed_projects' => [],
                'pending_projects' => [],
                'total_trees_planted' => 0,
                'total_donors' => 0
            ];
        }

        return view('home', [
            'activeProjects' => $data->active_projects,
            'completedProjects' => $data->completed_projects,
            'pendingProjects' => $data->pending_projects,
            'totalTreesPlanted' => $data->total_trees_planted,
            'totalDonors' => $data->total_donors,
        ]);
    }

    public function userDashboard()
    {
        $donations = $this->api->get('/my-donations');
        return view('user.dashboard', ['donations' => $donations->data ?? []]);
    }

    public function about()
    {
        return view('about');
    }
}
