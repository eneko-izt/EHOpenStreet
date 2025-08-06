<?php

namespace App\Http\Controllers;


class WelcomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $locations = [];
    for ($i = 0; $i < 500; $i++) {
        // Example: random coordinates within a bounding box in the Basque Country
        $lat = mt_rand(4300000, 43300000) / 1000000; // 43.200000 - 43.300000
        $lng = mt_rand(-29900000, -19480000) / 1000000; // -2.9900000 - -1.9480000
        $locations[] = "{$lat}, {$lng}";
    }
        return view('welcome', compact('locations'));
    }
}
