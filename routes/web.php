<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login-cover');
});
Route::get('register', function () {
    return view('auth.register-cover');
});
Route::get('forgot', function () {
    return view('auth.forgot-password-cover');
});
Route::get('two-step', function () {
    return view('auth.two-step-verification-cover');
});
Route::get('reset', function () {
    return view('auth.reset-password-cover');
});
Route::get('change', function () {
    return view('auth.success-cover');
});


Route::get('privacy', function () {
    return view('terms.privacy-policy');
});
Route::get('terms', function () {
    return view('terms.terms-and-conditions');
});

// Tableau de bord
Route::get('doctor', function () {
    return view('doctor.dashboard.doctor-dashboard');
});

// Doctor
Route::get('doctors-appointments', function () {
    return view('doctor.appointments.doctors-appointments');
});
Route::get('doctors-patient-details', function () {
    return view('doctor.appointments.doctors-patient-details');
});
Route::get('doctors-bilan', function () {
    return view('doctor.appointments.doctors-bilan');
});
Route::get('doctors-consultations', function () {
    return view('doctor.appointments.doctors-consultations');
});
Route::get('doctors-maladies', function () {
    return view('doctor.appointments.doctors-maladies');
});
Route::get('doctors-medicaments', function () {
    return view('doctor.appointments.doctors-medicaments');
});
Route::get('doctors-techniques', function () {
    return view('doctor.appointments.doctors-techniques');
});
Route::get('online-consultations', function () {
    return view('doctor.appointments.online-consultations');
});
Route::get('doctors-schedules', function () {
    return view('doctor.doctors-schedules');
});
Route::get('doctors-prescriptions', function () {
    return view('doctor.doctors-prescriptions');
});
Route::get('doctors-prescription-details', function () {
    return view('doctor.doctors-prescription-details');
});
Route::get('doctors-leaves', function () {
    return view('doctor.doctors-leaves');
});
Route::get('doctors-reviews', function () {
    return view('doctor.doctors-reviews');
});
Route::get('doctors-profile-settings', function () {
    return view('doctor.settings.doctors-profile-settings');
});
Route::get('doctors-password-settings', function () {
    return view('doctor.settings.doctors-password-settings');
});
Route::get('doctors-notification-settings', function () {
    return view('doctor.settings.doctors-notification-settings');
});
Route::get('signatures', function () {
    return view('doctor.settings.signatures');
});
