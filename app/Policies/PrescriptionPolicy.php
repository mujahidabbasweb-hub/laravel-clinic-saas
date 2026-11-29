<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PrescriptionPolicy
{
    /** Admins are deliberately excluded: clinical notes are private to doctor and patient. */
    public function view(User $user, Prescription $p): Response
    {
        $ok = ($user->isDoctor() && $p->doctor_id === $user->id) || ($user->isPatient() && $p->patient_id === $user->id);

        return $ok ? Response::allow() : Response::denyAsNotFound();
    }

    public function create(User $user, Appointment $a): Response
    {
        if (! $user->isDoctor() || $a->doctor_id !== $user->id) {
            return Response::denyAsNotFound();
        }
        if (in_array($a->status, ['pending', 'cancelled', 'no_show'], true)) {
            return Response::deny('Confirm the visit before writing a prescription.');
        }

        return Response::allow();
    }
}
