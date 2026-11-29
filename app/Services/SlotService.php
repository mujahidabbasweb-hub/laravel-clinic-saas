<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SlotService
{
    /** @return array<string,string> map of start "H:i" => end "H:i" that are still open on the date */
    public function slotsForDate(DoctorProfile $profile, Carbon $date, ?array $bookedTimes = null): array
    {
        $profile->loadMissing('schedules');
        $booked = $bookedTimes ?? $this->bookedTimes($profile->user_id, $date);
        $earliest = now()->addMinutes(15);
        $open = [];

        $schedules = $profile->schedules->where('is_active', true)->where('day_of_week', $date->dayOfWeek);

        foreach ($schedules as $s) {
            $cursor = Carbon::parse($date->toDateString().' '.$s->start_time);
            $end = Carbon::parse($date->toDateString().' '.$s->end_time);
            $step = max(5, (int) $s->slot_minutes);

            while ($cursor->copy()->addMinutes($step)->lte($end)) {
                $key = $cursor->format('H:i');
                if ($cursor->gt($earliest) && ! in_array($key, $booked, true)) {
                    $open[$key] = $cursor->copy()->addMinutes($step)->format('H:i');
                }
                $cursor->addMinutes($step);
            }
        }

        ksort($open);

        return $open;
    }

    /** @return array{date: Carbon, time: string}|null */
    public function nextAvailable(DoctorProfile $profile, int $days = 14): ?array
    {
        $from = today();
        $bookedByDate = Appointment::where('doctor_id', $profile->user_id)
            ->whereNotNull('slot_lock')
            ->whereBetween('appointment_date', [$from->toDateString(), $from->copy()->addDays($days)->toDateString()])
            ->get(['appointment_date', 'start_time'])
            ->groupBy(fn ($a) => $a->appointment_date->toDateString())
            ->map(fn ($g) => $g->map(fn ($a) => substr($a->start_time, 0, 5))->all());

        for ($i = 0; $i <= $days; $i++) {
            $d = $from->copy()->addDays($i);
            $slots = $this->slotsForDate($profile, $d, $bookedByDate[$d->toDateString()] ?? []);
            if ($slots) {
                return ['date' => $d, 'time' => array_key_first($slots)];
            }
        }

        return null;
    }

    /**
     * Books a slot atomically. Protection against double-booking is layered:
     * 1) row lock on the doctor profile inside a transaction, 2) fresh availability re-check,
     * 3) UNIQUE(doctor_id, appointment_date, start_time, slot_lock) at the database level.
     */
    public function book(User $patient, DoctorProfile $profile, Carbon $date, string $time, string $symptoms, ?string $notes): Appointment
    {
        try {
            return DB::transaction(function () use ($patient, $profile, $date, $time, $symptoms, $notes) {
                DoctorProfile::whereKey($profile->id)->lockForUpdate()->first();
                $fresh = DoctorProfile::with('schedules')->findOrFail($profile->id);

                $open = $this->slotsForDate($fresh, $date);
                if (! array_key_exists($time, $open)) {
                    throw ValidationException::withMessages(['start_time' => 'That slot was just taken or is no longer open. Please pick another time.']);
                }

                $clash = Appointment::where('patient_id', $patient->id)
                    ->whereDate('appointment_date', $date)
                    ->where('start_time', $time.':00')
                    ->whereNotNull('slot_lock')
                    ->exists();
                if ($clash) {
                    throw ValidationException::withMessages(['start_time' => 'You already have another appointment at this time.']);
                }

                $appointment = Appointment::create([
                    'code' => 'APT-'.strtoupper(Str::random(8)),
                    'patient_id' => $patient->id,
                    'doctor_id' => $fresh->user_id,
                    'appointment_date' => $date->toDateString(),
                    'start_time' => $time.':00',
                    'end_time' => $open[$time].':00',
                    'status' => 'pending',
                    'slot_lock' => 1,
                    'symptoms' => $symptoms,
                    'patient_notes' => $notes,
                ]);

                $appointment->histories()->create(['status' => 'pending', 'changed_by' => $patient->id, 'note' => 'Booked by patient']);

                return $appointment;
            });
        } catch (QueryException $e) {
            if (($e->errorInfo[0] ?? null) === '23000') {
                throw ValidationException::withMessages(['start_time' => 'That slot was just taken. Please pick another time.']);
            }
            throw $e;
        }
    }

    private function bookedTimes(int $doctorUserId, Carbon $date): array
    {
        return Appointment::where('doctor_id', $doctorUserId)
            ->whereDate('appointment_date', $date)
            ->whereNotNull('slot_lock')
            ->pluck('start_time')
            ->map(fn ($t) => substr($t, 0, 5))
            ->all();
    }
}
