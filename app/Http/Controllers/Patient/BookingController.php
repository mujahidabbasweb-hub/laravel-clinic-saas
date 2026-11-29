<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookAppointmentRequest;
use App\Models\DoctorProfile;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Request $request, DoctorProfile $doctor, SlotService $slots)
    {
        $this->ensureBookable($doctor);
        $doctor->load(['user:id,name,phone', 'diseases', 'schedules']);

        $max = config('clinic.booking_window_days');
        $date = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now()->addDays($max)->toDateString()],
        ])['date'] ?? null;

        $date = $date ? Carbon::parse($date) : ($slots->nextAvailable($doctor, $max)['date'] ?? today());

        return view('patient.book', [
            'doctor' => $doctor,
            'date' => $date,
            'slots' => $slots->slotsForDate($doctor, $date),
            'symptom' => (string) $request->query('symptom', ''),
            'maxDate' => now()->addDays($max)->toDateString(),
            'workDays' => $doctor->schedules->where('is_active', true)->pluck('day_of_week')->unique()->sort()->values()->all(),
        ]);
    }

    public function store(BookAppointmentRequest $request, DoctorProfile $doctor, SlotService $slots)
    {
        $this->ensureBookable($doctor);
        $d = $request->validated();

        $appointment = $slots->book(
            $request->user(), $doctor, Carbon::parse($d['date']), $d['start_time'], $d['symptoms'], $d['patient_notes'] ?? null
        );

        return redirect()->route('records.appointment', $appointment)
            ->with('success', 'Appointment requested. The doctor will confirm it shortly.');
    }

    private function ensureBookable(DoctorProfile $doctor): void
    {
        abort_unless($doctor->is_complete && $doctor->user()->where('is_active', true)->exists(), 404);
    }
}
