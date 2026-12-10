<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'doctorCount' => Doctor::count(),
            'specializationCount' => Doctor::query()->distinct()->count('specialization'),
            'recentDoctors' => Doctor::query()->latest()->limit(5)->get(),
        ]);
    }
}
