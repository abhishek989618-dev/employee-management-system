<?php

namespace App\Http\Controllers;

use App\Models\EmployeeProfile;
use App\Models\EmployeeEducation;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {

            $employees = EmployeeProfile::with('user')
                ->latest()
                ->paginate(10);

            $totalEmployees = EmployeeProfile::count();
            $totalCertificates = EmployeeEducation::count();

            return view('dashboard', compact(
                'employees',
                'totalEmployees',
                'totalCertificates'
            ));
        }

        $profile = auth()->user()
            ->profile()
            ->with('educations')
            ->first();

        return view('dashboard', compact('profile'));
    }
}