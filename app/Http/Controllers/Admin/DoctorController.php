<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $doctors = User::where('role', 'doctor')
            ->with('doctorProfile')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.doctors.index', compact('doctors', 'q'));
    }

    public function create()
    {
        return view('admin.doctors.create');
    }

    public function store(StoreDoctorRequest $request)
    {
        $d = $request->validated();

        DB::transaction(function () use ($d) {
            $user = new User(['name' => $d['name'], 'email' => $d['email'], 'password' => Hash::make($d['password'])]);
            $user->role = User::ROLE_DOCTOR;
            $user->save();
            $user->doctorProfile()->create([]); // incomplete profile, finished by the doctor after first login
        });

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor account created. Share the email and password securely; the doctor completes their own profile after signing in.');
    }

    public function toggle(User $doctor)
    {
        abort_unless($doctor->isDoctor(), 404);
        $doctor->forceFill(['is_active' => ! $doctor->is_active])->save();

        return back()->with('success', $doctor->is_active ? 'Doctor account activated.' : 'Doctor account deactivated.');
    }
}
