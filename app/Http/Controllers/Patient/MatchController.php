<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\MatchSearchRequest;
use App\Services\DoctorMatchingService;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index(Request $request, DoctorMatchingService $matcher)
    {
        $profile = $request->user()->patientProfile;
        $input = [
            'symptom' => (string) $request->input('symptom', ''),
            'city' => $request->input('city', $profile?->city),
            'area' => $request->input('area', $profile?->area),
        ];

        // First visit (no search yet): show the empty form only.
        if (! $request->has('symptom')) {
            return view('patient.find', ['input' => $input, 'searched' => false, 'results' => collect(), 'fallback' => false, 'inferred' => []]);
        }

        $request->validate((new MatchSearchRequest)->rules());
        $result = $matcher->match($input['symptom'], $input['city'], $input['area']);

        return view('patient.find', ['input' => $input, 'searched' => true] + $result);
    }
}
