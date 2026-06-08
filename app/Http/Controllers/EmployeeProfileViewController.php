<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
 

class EmployeeProfileViewController extends Controller
{
    public function show()
{
    $profile = auth()
        ->user()
        ->profile()
        ->with('educations')
        ->first();

    return view(
        'profile.show',
        compact('profile')
    );
}
}
