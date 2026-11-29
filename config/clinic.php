<?php

return [
    'name' => env('CLINIC_NAME', 'CareMatch'),
    'currency' => env('CLINIC_CURRENCY', 'PKR'),
    'booking_window_days' => 30,
    'slot_options' => [10, 15, 20, 30, 45, 60],

    'payment_methods' => [
        'cash' => 'Cash',
        'jazzcash' => 'JazzCash',
        'easypaisa' => 'EasyPaisa',
        'bank' => 'Bank transfer',
    ],

    'specializations' => [
        'General Physician', 'Cardiology', 'Dermatology', 'Pediatrics', 'Gynecology & Obstetrics',
        'Orthopedics', 'ENT', 'Neurology', 'Gastroenterology', 'Pulmonology', 'Endocrinology',
        'Psychiatry', 'Ophthalmology', 'Urology', 'Dentistry',
    ],

    'suggested_diseases' => [
        'Fever', 'Flu', 'Cough', 'Headache', 'Migraine', 'Diabetes', 'Hypertension', 'Heart disease',
        'Chest pain', 'Asthma', 'Skin rash', 'Acne', 'Eczema', 'Hair loss', 'Stomach pain', 'Acidity',
        'Back pain', 'Joint pain', 'Arthritis', 'Thyroid', 'Anxiety', 'Depression', 'Ear infection',
        'Sinusitis', 'Allergy', 'Kidney stones', 'Pregnancy care', 'Child fever', 'Eye infection', 'Toothache',
    ],

    // Free, in-house keyword map used by the matching engine (no external API).
    'specialty_keywords' => [
        'Cardiology' => ['heart', 'chest', 'palpitation', 'blood pressure', 'hypertension', 'cardiac'],
        'Dermatology' => ['skin', 'rash', 'acne', 'eczema', 'hair', 'itch', 'pimple', 'allergy'],
        'Pediatrics' => ['child', 'baby', 'infant', 'kid', 'toddler'],
        'Gynecology & Obstetrics' => ['pregnan', 'period', 'menstrual', 'gyne', 'ovary', 'maternity'],
        'Orthopedics' => ['bone', 'joint', 'back pain', 'fracture', 'knee', 'spine', 'arthritis'],
        'ENT' => ['ear', 'throat', 'nose', 'sinus', 'tonsil', 'hearing'],
        'Neurology' => ['migraine', 'seizure', 'numbness', 'stroke', 'nerve', 'epilepsy'],
        'Gastroenterology' => ['stomach', 'liver', 'acidity', 'diarrhea', 'vomit', 'constipation', 'ulcer'],
        'Pulmonology' => ['asthma', 'breath', 'lung', 'cough', 'wheez'],
        'Endocrinology' => ['diabetes', 'thyroid', 'sugar', 'hormone'],
        'Psychiatry' => ['anxiety', 'depress', 'stress', 'sleep', 'panic', 'mental'],
        'Ophthalmology' => ['eye', 'vision', 'cataract'],
        'Urology' => ['kidney', 'urine', 'urinary', 'prostate', 'bladder'],
        'Dentistry' => ['tooth', 'teeth', 'dental', 'gum', 'toothache'],
        'General Physician' => ['fever', 'flu', 'cold', 'weakness', 'fatigue', 'checkup'],
    ],

    'disclaimer' => 'This platform supports clinic scheduling, doctor discovery, records and billing. Doctor matching is a convenience, not a diagnosis, and does not replace professional medical advice or emergency care. In an emergency, call your local emergency number or go to the nearest hospital immediately.',
];
