<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['Dr. Ayesha Khan', 'ayesha.khan@example.com', '03001110001', 'Cardiology', 'MBBS, FCPS (Cardiology)', 12, 2500, 'Heart Care Clinic', 'Plot 14, Satellite Town', 'Rawalpindi', 'Satellite Town',
                ['Hypertension', 'Chest pain', 'Heart disease', 'Palpitations'], [1, 2, 3, 4, 5], '10:00', '14:00', 20],
            ['Dr. Bilal Ahmed', 'bilal.ahmed@example.com', '03001110002', 'Dermatology', 'MBBS, MCPS (Dermatology)', 8, 2000, 'Clear Skin Centre', 'F-10 Markaz', 'Islamabad', 'F-10',
                ['Acne', 'Eczema', 'Skin rash', 'Hair loss'], [1, 3, 5], '16:00', '20:00', 30],
            ['Dr. Sana Malik', 'sana.malik@example.com', '03001110003', 'General Physician', 'MBBS', 6, 1200, 'Family Health Clinic', 'Main Saddar Road', 'Rawalpindi', 'Saddar',
                ['Fever', 'Flu', 'Diabetes', 'Stomach pain', 'Headache'], [1, 2, 3, 4, 5, 6], '09:00', '13:00', 15],
        ];

        $users = [];
        foreach ($doctors as [$name, $email, $phone, $spec, $qual, $exp, $fee, $clinic, $addr, $city, $area, $diseases, $days, $start, $end, $slot]) {
            $u = User::firstOrNew(['email' => $email]);
            $u->name = $name; $u->phone = $phone; $u->password = Hash::make('Doctor@12345');
            $u->role = User::ROLE_DOCTOR; $u->is_active = true; $u->save();

            $p = $u->doctorProfile()->firstOrCreate([]);
            $p->fill(['specialization' => $spec, 'qualification' => $qual, 'experience_years' => $exp, 'consultation_fee' => $fee,
                'clinic_name' => $clinic, 'clinic_address' => $addr, 'city' => $city, 'area' => $area,
                'bio' => "{$spec} specialist with {$exp} years of experience."])->save();
            $p->diseases()->delete(); $p->schedules()->delete();
            foreach ($diseases as $d) { $p->diseases()->create(['name' => $d]); }
            foreach ($days as $day) {
                $p->schedules()->create(['day_of_week' => $day, 'start_time' => $start.':00', 'end_time' => $end.':00', 'slot_minutes' => $slot, 'is_active' => true]);
            }
            $p->refreshCompleteness();
            $users[$email] = $u;
        }

        $patient = User::firstOrNew(['email' => 'patient@example.com']);
        $patient->name = 'Hamza Raza'; $patient->phone = '03004445566'; $patient->password = Hash::make('Patient@12345');
        $patient->role = User::ROLE_PATIENT; $patient->is_active = true; $patient->save();
        $patient->patientProfile()->updateOrCreate([], ['gender' => 'male', 'address' => 'House 22, Street 5, Satellite Town', 'city' => 'Rawalpindi', 'area' => 'Satellite Town']);

        if (Appointment::where('code', 'APT-DEMO0001')->exists()) {
            return;
        }

        $sana = $users['sana.malik@example.com'];
        $done = Appointment::create(['code' => 'APT-DEMO0001', 'patient_id' => $patient->id, 'doctor_id' => $sana->id,
            'appointment_date' => today()->subDays(2)->toDateString(), 'start_time' => '10:00:00', 'end_time' => '10:15:00',
            'status' => 'completed', 'slot_lock' => 1, 'queue_number' => 1, 'symptoms' => 'Fever and headache for two days']);
        $done->histories()->create(['status' => 'pending', 'changed_by' => $patient->id, 'note' => 'Booked by patient']);
        $done->histories()->create(['status' => 'confirmed', 'changed_by' => $sana->id]);
        $done->histories()->create(['status' => 'completed', 'changed_by' => $sana->id, 'note' => 'Prescription issued']);

        $rx = Prescription::create(['appointment_id' => $done->id, 'doctor_id' => $sana->id, 'patient_id' => $patient->id,
            'diagnosis' => 'Viral fever', 'advice' => 'Rest, drink plenty of fluids. Return if fever lasts more than 3 days.', 'follow_up_date' => today()->addDays(5)->toDateString()]);
        $rx->items()->create(['medicine' => 'Paracetamol 500mg', 'dosage' => '1 tablet', 'frequency' => 'Every 8 hours', 'duration' => '3 days', 'instructions' => 'After meals']);
        $rx->items()->create(['medicine' => 'ORS sachet', 'dosage' => '1 sachet', 'frequency' => 'Twice daily', 'duration' => '3 days']);

        Invoice::create(['invoice_number' => 'INV-DEMO-0001', 'appointment_id' => $done->id, 'doctor_id' => $sana->id, 'patient_id' => $patient->id,
            'amount' => 1200, 'discount' => 0, 'total' => 1200, 'status' => 'paid', 'payment_method' => 'cash', 'paid_at' => now()->subDays(2)]);

        $ayesha = $users['ayesha.khan@example.com'];
        $next = Appointment::create(['code' => 'APT-DEMO0002', 'patient_id' => $patient->id, 'doctor_id' => $ayesha->id,
            'appointment_date' => today()->addDay()->toDateString(), 'start_time' => '10:00:00', 'end_time' => '10:20:00',
            'status' => 'pending', 'slot_lock' => 1, 'symptoms' => 'Occasional chest tightness']);
        $next->histories()->create(['status' => 'pending', 'changed_by' => $patient->id, 'note' => 'Booked by patient']);
    }
}
