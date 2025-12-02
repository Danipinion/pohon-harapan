<?php

namespace App\Http\Controllers;

use App\Services\PohonHarapanApi;
use Illuminate\Http\Request;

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

        if (!$data) {
            $data = (object) [
                'activeProjects' => [],
                'completedProjects' => [],
                'pendingProjects' => [],
                'totalTreesPlanted' => 0,
                'totalDonors' => 0
            ];
        }

        return view('home', [
            'activeProjects' => $data->activeProjects,
            'completedProjects' => $data->completedProjects,
            'pendingProjects' => $data->pendingProjects,
            'totalTreesPlanted' => $data->totalTreesPlanted,
            'totalDonors' => $data->totalDonors,
        ]);
    }

    public function about()
    {
        return view('about');
    }
}
