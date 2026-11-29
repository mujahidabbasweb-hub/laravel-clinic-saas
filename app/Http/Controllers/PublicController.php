<?php

namespace App\Http\Controllers;

use App\Models\DoctorProfile;

class PublicController extends Controller
{
    public function home()
    {
        $doctors = DoctorProfile::with('user:id,name')
            ->where('is_complete', true)
            ->whereHas('user', fn ($q) => $q->where('is_active', true))
            ->latest()->take(6)->get();

        return view('public.home', ['doctors' => $doctors, 'specializations' => config('clinic.specializations')]);
    }
}
