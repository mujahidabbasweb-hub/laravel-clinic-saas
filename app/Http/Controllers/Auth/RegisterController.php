<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterPatientRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(RegisterPatientRequest $request)
    {
        $d = $request->validated();

        $user = DB::transaction(function () use ($d) {
            $user = new User(['name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'], 'password' => Hash::make($d['password'])]);
            $user->role = User::ROLE_PATIENT; // set server-side, never from the request
            $user->save();

            $user->patientProfile()->create([
                'gender' => $d['gender'] ?? null,
                'city' => $d['city'],
                'area' => $d['area'],
                'address' => $d['address'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('patient.find')->with('success', 'Welcome! Tell us your symptoms and area to find a matching doctor.');
    }
}
