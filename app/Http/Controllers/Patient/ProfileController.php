<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\PatientProfileRequest;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->patientProfile()->firstOrCreate([]);

        return view('patient.profile', compact('user', 'profile'));
    }

    public function update(PatientProfileRequest $request)
    {
        $d = $request->validated();
        $user = $request->user();

        $user->forceFill(['name' => $d['name'], 'phone' => $d['phone']])->save();
        $user->patientProfile()->updateOrCreate([], [
            'gender' => $d['gender'] ?? null,
            'date_of_birth' => $d['date_of_birth'] ?? null,
            'city' => $d['city'],
            'area' => $d['area'],
            'address' => $d['address'],
        ]);

        return back()->with('success', 'Profile updated.');
    }
}
