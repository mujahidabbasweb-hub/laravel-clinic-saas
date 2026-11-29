<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AppointmentPolicy
{
    /** Foreign records answer 404 (not 403) so IDs cannot be enumerated. */
    public function view(User $user, Appointment $a): Response
    {
        $ok = $user->isAdmin() || $a->doctor_id === $user->id || $a->patient_id === $user->id;

        return $ok ? Response::allow() : Response::denyAsNotFound();
    }

    public function updateStatus(User $user, Appointment $a): Response
    {
        return $user->isDoctor() && $a->doctor_id === $user->id ? Response::allow() : Response::denyAsNotFound();
    }

    public function cancel(User $user, Appointment $a): Response
    {
        if (! $user->isPatient() || $a->patient_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return in_array($a->status, ['pending', 'confirmed'], true) && $a->appointment_date->gte(today())
            ? Response::allow()
            : Response::deny('This appointment can no longer be cancelled.');
    }
}
