<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\EmployeeProfile;
use App\Models\EmployeeEducation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display profile edit page
     */
   public function edit(Request $request): View
{
    $user = $request->user();

    if ($user->role === 'admin') {

        return view('profile.edit', [
            'user' => $user,
            'profile' => null,
            'educations' => collect(),
        ]);
    }

    $profile = EmployeeProfile::where(
        'user_id',
        $user->id
    )->first();

    return view('profile.edit', [
        'user' => $user,
        'profile' => $profile,
        'educations' => $profile?->educations ?? collect(),
    ]);
}

    /**
     * Update Profile
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'phone' => 'nullable|max:20',
            'dob' => 'nullable|date',
            'gender' => 'nullable|max:20',
            'address_line_1' => 'nullable|max:255',
            'address_line_2' => 'nullable|max:255',
            'city' => 'nullable|max:100',
            'state' => 'nullable|max:100',
            'pincode' => 'nullable|max:20',
            'country' => 'nullable|max:100',

            'profile_photo' =>
            'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'document_file.*' =>
            'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        /*
    |--------------------------------------------------------------------------
    | Update User
    |--------------------------------------------------------------------------
    */

        $user->fill([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($user->role === 'admin') {

    return Redirect::route('profile.edit')
        ->with(
            'status',
            'profile-updated'
        );
}

        /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

        $profile = EmployeeProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'address_line_1' => $request->address_line_1,
                'address_line_2' => $request->address_line_2,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode,
                'country' => $request->country,
            ]
        );

        /*
    |--------------------------------------------------------------------------
    | Profile Photo
    |--------------------------------------------------------------------------
    */

        if ($request->hasFile('profile_photo')) {

            if (
                $profile->profile_photo &&
                Storage::disk('public')->exists(
                    $profile->profile_photo
                )
            ) {
                Storage::disk('public')->delete(
                    $profile->profile_photo
                );
            }

            $profile->profile_photo = $request
                ->file('profile_photo')
                ->store(
                    'profile_photos',
                    'public'
                );

            $profile->save();
        }

       /*
|--------------------------------------------------------------------------
| Education Records
|--------------------------------------------------------------------------
*/

$submittedIds = [];
$existingEducationIds = $profile->educations()
    ->pluck('id')
    ->toArray();

if ($request->has('certificate_name')) {

    foreach ($request->certificate_name as $key => $certificate) {

        if (empty($certificate)) {
            continue;
        }

        $educationId =
            $request->education_id[$key] ?? null;

        $education = EmployeeEducation::updateOrCreate(

            [
                'id' => $educationId,
            ],

            [
                'employee_profile_id' => $profile->id,
                'certificate_name' =>
                    $certificate,
                'institute_name' =>
                    $request->institute_name[$key] ?? null,
                'year_of_completion' =>
                    $request->year_of_completion[$key] ?? null,
            ]
        );

        $submittedIds[] = $education->id;

        /*
        |--------------------------------------------------------------------------
        | Update Document Only If New File Uploaded
        |--------------------------------------------------------------------------
        */

        if (
            isset($request->file('document_file')[$key]) &&
            $request->file('document_file')[$key]
        ) {

            if (
                $education->document_file &&
                Storage::disk('public')->exists(
                    $education->document_file
                )
            ) {
                Storage::disk('public')->delete(
                    $education->document_file
                );
            }

            $education->document_file =
                $request->file('document_file')[$key]
                    ->store(
                        'education_documents',
                        'public'
                    );

            $education->save();
        }
    }
    $idsToDelete = array_diff(
    $existingEducationIds,
    $submittedIds
);

    /*
    |--------------------------------------------------------------------------
    | Delete Removed Education Records
    |--------------------------------------------------------------------------
    */

    $deletedEducations = EmployeeEducation::whereIn(
    'id',
    $idsToDelete
)->get();

foreach ($deletedEducations as $education) {

    if (
        $education->document_file &&
        Storage::disk('public')->exists(
            $education->document_file
        )
    ) {
        Storage::disk('public')->delete(
            $education->document_file
        );
    }
}

EmployeeEducation::whereIn(
    'id',
    $idsToDelete
)->delete();

    $deletedEducations = EmployeeEducation::where(
        'employee_profile_id',
        $profile->id
    )
        ->whereNotIn('id', $submittedIds)
        ->get();

    foreach ($deletedEducations as $education) {

        if (
            $education->document_file &&
            Storage::disk('public')->exists(
                $education->document_file
            )
        ) {
            Storage::disk('public')->delete(
                $education->document_file
            );
        }
    }

    EmployeeEducation::where(
        'employee_profile_id',
        $profile->id
    )
        ->whereNotIn('id', $submittedIds)
        ->delete();
}
        return Redirect::route('profile.edit')
            ->with(
                'status',
                'profile-updated'
            );
    }

    /**
     * Delete Account
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => [
                'required',
                'current_password'
            ],
        ]);

        $user = $request->user();

        $profile = EmployeeProfile::where(
            'user_id',
            $user->id
        )->first();
       

        if ($profile) {

            if (
                $profile->profile_photo &&
                Storage::disk('public')->exists(
                    $profile->profile_photo
                )
            ) {
                Storage::disk('public')->delete(
                    $profile->profile_photo
                );
            }

            foreach ($profile->educations as $education) {

                if (
                    $education->document_file &&
                    Storage::disk('public')->exists(
                        $education->document_file
                    )
                ) {
                    Storage::disk('public')->delete(
                        $education->document_file
                    );
                }
            }

            $profile->educations()->delete();
            $profile->delete();
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
