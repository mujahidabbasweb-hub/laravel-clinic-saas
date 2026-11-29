<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class InvoicePolicy
{
    public function view(User $user, Invoice $i): Response
    {
        $ok = $user->isAdmin() || $i->doctor_id === $user->id || $i->patient_id === $user->id;

        return $ok ? Response::allow() : Response::denyAsNotFound();
    }

    public function create(User $user, Appointment $a): Response
    {
        if (! $user->isDoctor() || $a->doctor_id !== $user->id) {
            return Response::denyAsNotFound();
        }
        if (in_array($a->status, ['pending', 'cancelled', 'no_show'], true)) {
            return Response::deny('Invoices can only be raised for confirmed or completed visits.');
        }

        return Response::allow();
    }

    public function markPaid(User $user, Invoice $i): bool
    {
        return $user->isDoctor() && $i->doctor_id === $user->id && $i->status === 'unpaid';
    }
}
