<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create(){
        return view('appointment');
    }
    public function store(){
        // --- 1. VALIDATION ---
        // We validate all the incoming data from the form first.
        // If validation fails, Laravel automatically redirects the user back with errors.
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string',
            'age' => 'required|integer|min:0',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|digits:10',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip_code' => 'required|string',
            'insurance_card' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // Optional, 2MB Max

            'department' => 'required|string',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'agreed_to_terms' => 'required',
        ]);

             try {
            // --- 2. DATABASE TRANSACTION ---
            // This ensures that if any step fails, all database changes are rolled back.
            // This prevents creating a patient without an appointment, or vice versa.
            DB::transaction(function () use ($request, $validatedData) {

                // --- 3. FIND OR CREATE PATIENT ---
                // This is a very efficient way to avoid creating duplicate patients.
                // It looks for a patient with the given email. If found, it uses that record.
                // If not found, it creates a new patient with the provided details.
                $patient = Patient::firstOrCreate(
                    ['email' => $validatedData['email']], // Find patient by this unique key
                    [
                        // Data to use ONLY if creating a NEW patient
                        'first_name' => $validatedData['first_name'],
                        'last_name' => $validatedData['last_name'],
                        'date_of_birth' => $validatedData['date_of_birth'],
                        'gender' => $validatedData['gender'],
                        'age' => $validatedData['age'],
                        'phone_number' => $validatedData['phone_number'],
                        'address' => $validatedData['address'],
                        'city' => $validatedData['city'],
                        'state' => $validatedData['state'],
                        'zip_code' => $validatedData['zip_code'],
                        'blood_group' => $request->blood_group, // Optional fields from the request
                        'emergency_contact_name' => $request->emergency_contact_name,
                        'emergency_contact_phone' => $request->emergency_contact_phone,
                        'known_allergies' => $request->known_allergies,
                        'current_medications' => $request->current_medications,
                        'past_medical_history' => $request->past_medical_history,
                        'insurance_provider' => $request->insurance_provider,
                        'policy_number' => $request->policy_number,
                    ]
                );

                // --- 4. HANDLE FILE UPLOAD ---
                // If the user uploaded an insurance card, store it and update the patient record.
                if ($request->hasFile('insurance_card')) {
                    // 'public' disk stores files in storage/app/public, which can be symlinked
                    $path = $request->file('insurance_card')->store('insurance_cards', 'public');
                    $patient->insurance_card_path = $path;
                    $patient->save();
                }

                // --- 5. CREATE THE APPOINTMENT ---
                // Now create the new appointment record.
                $appointment = new Appointment([
                    'department' => $validatedData['department'],
                    'appointment_date' => $validatedData['appointment_date'],
                    'appointment_time' => $validatedData['appointment_time'],
                    'preferred_doctor' => $request->preferred_doctor, // Optional field
                    'is_first_time_visitor' => $request->has('is_first_time_visitor'),
                    'agreed_to_terms' => true, // This is true because it's a required checkbox
                ]);

                // --- 6. LINK APPOINTMENT TO PATIENT ---
                // Use the 'appointments' relationship we defined in the Patient model
                // to save the new appointment and automatically set the patient_id.
                $patient->appointments()->save($appointment);
            });
        } catch (\Exception $e) {
            // If anything in the transaction fails, redirect back with a generic error.
            // You can also log the error for debugging: Log::error($e->getMessage());
            return back()->with('error', 'An error occurred while booking the appointment. Please try again.')->withInput();
        }
       return redirect()->route('appointment.create')->with('success', 'Your appointment has been booked successfully!');
    }
}
