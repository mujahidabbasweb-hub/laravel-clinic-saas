<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\DoctorProfileRequest;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->doctorProfile()->firstOrCreate([]);
        $profile->load(['diseases', 'schedules']);

        $schedule = [];
        for ($d = 0; $d < 7; $d++) {
            $row = $profile->schedules->firstWhere('day_of_week', $d);
            $schedule[$d] = [
                'enabled' => (bool) ($row?->is_active),
                'start' => $row ? substr($row->start_time, 0, 5) : '10:00',
                'end' => $row ? substr($row->end_time, 0, 5) : '14:00',
                'slot_minutes' => $row?->slot_minutes ?? 20,
            ];
        }

        return view('doctor.profile', [
            'user' => $user,
            'profile' => $profile,
            'selected' => $profile->diseases->pluck('name')->values()->all(),
            'schedule' => $schedule,
        ]);
    }

    public function update(DoctorProfileRequest $request)
    {
        $d = $request->validated();
        $user = $request->user();
        $profile = $user->doctorProfile()->firstOrCreate([]);

        $complete = DB::transaction(function () use ($d, $user, $profile) {
            $user->forceFill(['phone' => $d['phone']])->save();

            $profile->fill([
                'specialization' => $d['specialization'],
                'qualification' => $d['qualification'] ?? null,
                'experience_years' => $d['experience_years'] ?? null,
                'consultation_fee' => $d['consultation_fee'],
                'clinic_name' => $d['clinic_name'] ?? null,
                'clinic_address' => $d['clinic_address'],
                'city' => $d['city'],
                'area' => $d['area'] ?? null,
                'bio' => $d['bio'] ?? null,
            ])->save();

            // Conditions: de-duplicated, case-insensitive.
            $names = collect($d['diseases'])->map(fn ($n) => trim($n))->filter()
                ->unique(fn ($n) => mb_strtolower($n))->values();
            $profile->diseases()->delete();
            foreach ($names as $name) {
                $profile->diseases()->create(['name' => $name]);
            }

            // Schedule: one window per working day.
            $profile->schedules()->delete();
            foreach ($d['schedule'] as $day => $row) {
                if (! (int) ($row['enabled'] ?? 0)) {
                    continue;
                }
                $profile->schedules()->create([
                    'day_of_week' => (int) $day,
                    'start_time' => $row['start'].':00',
                    'end_time' => $row['end'].':00',
                    'slot_minutes' => (int) $row['slot_minutes'],
                    'is_active' => true,
                ]);
            }

            return $profile->refreshCompleteness();
        });

        return redirect()->route($complete ? 'doctor.dashboard' : 'doctor.profile.edit')
            ->with('success', $complete ? 'Profile saved. You are now visible to patients.' : 'Profile saved.');
    }
}
