<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDoctorProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->doctorProfile;

        if (! $profile || ! $profile->is_complete) {
            return redirect()->route('doctor.profile.edit')
                ->with('warning', 'Complete your profile (specialization, conditions, fee, address and schedule) to start receiving patients.');
        }

        return $next($request);
    }
}
