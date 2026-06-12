<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Apbdes;
use App\Models\RpjmDesa;
use App\Models\RkpDesa;
use App\Models\Kontak;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {

        return view('dashboard', [
            'totalUsers' => User::count(),
            'totalCourses' => Apbdes::count(),
            'totalRkp' => RkpDesa::count(),
            'kontak' => Kontak::first(),

            'totalRpjm' => RpjmDesa::count(),
        ]);
    }
}
