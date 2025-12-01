@extends('layouts.app')

@section('title', 'Book an Appointment')

@section('content')
<main class="main">
    <div class="page-title" data-aos="fade" style="background-image: url({{ asset('assets/img/health/page-title-bg-2.webp') }});">
        <div class="container">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Appointment</li>
                </ol>
            </nav>
            <h1>Book an Appointment</h1>
        </div>
    </div><section id="appointment-form" class="appointment-form section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    
                    <p class="mb-4 text-center">Please fill out the form below to schedule your visit. Fields marked with an asterisk (*) are required.</p>
                    
                    {{-- Display Success/Error Messages --}}
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                         <div class="alert alert-danger" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Display All Validation Errors in a single box at the top --}}
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <h4 class="alert-heading">Please correct the following errors:</h4>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('appointment.store') }}" method="POST" enctype="multipart/form-data" class="php-email-form">
                        @csrf <div class="row">
                            <div class="col-12">
                                <h4 class="form-section-title">1. Personal Information</h4>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="first_name">First Name*</label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" id="first_name" value="{{ old('first_name') }}" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="last_name">Last Name*</label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" id="last_name" value="{{ old('last_name') }}" required>
                            </div>
                             <div class="col-md-4 form-group">
                                <label for="date_of_birth">Date of Birth*</label>
                                <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" value="{{ old('date_of_birth') }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="age">Age*</label>
                                <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" id="age" value="{{ old('age') }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="gender">Gender*</label>
                                <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                    <option value="">Select...</option>
                                    <option value="Male" @if(old('gender') == 'Male') selected @endif>Male</option>
                                    <option value="Female" @if(old('gender') == 'Female') selected @endif>Female</option>
                                    <option value="Other" @if(old('gender') == 'Other') selected @endif>Other</option>
                                </select>
                            </div>
                            

                            <div class="col-12 mt-4">
                                <h4 class="form-section-title">2. Contact Information</h4>
                            </div>
                             <div class="col-md-6 form-group">
                                <label for="email">Email*</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="phone_number">Phone Number* (10 digits)</label>
                                <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" required>
                            </div>
                            <div class="col-12 form-group">
                                <label for="address">Address*</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" name="address" rows="3" id="address" required>{{ old('address') }}</textarea>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="city">City*</label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror" name="city" id="city" value="{{ old('city') }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="state">State*</label>
                                <input type="text" class="form-control @error('state') is-invalid @enderror" name="state" id="state" value="{{ old('state') }}" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="zip_code">Zip/Postal Code*</label>
                                <input type="text" class="form-control @error('zip_code') is-invalid @enderror" name="zip_code" id="zip_code" value="{{ old('zip_code') }}" required>
                            </div>

                             <div class="col-12 mt-4">
                                <h4 class="form-section-title">3. Medical & Insurance (Optional)</h4>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="emergency_contact_name">Emergency Contact Name</label>
                                <input type="text" name="emergency_contact_name" class="form-control" id="emergency_contact_name" value="{{ old('emergency_contact_name') }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="emergency_contact_phone">Emergency Contact Phone</label>
                                <input type="tel" class="form-control" name="emergency_contact_phone" id="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}">
                            </div>
                             <div class="col-md-6 form-group">
                                <label for="blood_group">Blood Group</label>
                                <select name="blood_group" id="blood_group" class="form-select">
                                    <option value="">Select...</option>
                                    <option value="A+" @if(old('blood_group') == 'A+') selected @endif>A+</option>
                                    <option value="A-" @if(old('blood_group') == 'A-') selected @endif>A-</option>
                                    <option value="B+" @if(old('blood_group') == 'B+') selected @endif>B+</option>
                                    <option value="B-" @if(old('blood_group') == 'B-') selected @endif>B-</option>
                                    <option value="O+" @if(old('blood_group') == 'O+') selected @endif>O+</option>
                                    <option value="O-" @if(old('blood_group') == 'O-') selected @endif>O-</option>
                                    <option value="AB+" @if(old('blood_group') == 'AB+') selected @endif>AB+</option>
                                    <option value="AB-" @if(old('blood_group') == 'AB-') selected @endif>AB-</option>
                                </select>
                            </div>
                             <div class="col-md-6 form-group">
                                <label for="insurance_provider">Insurance Provider</label>
                                <input type="text" name="insurance_provider" class="form-control" id="insurance_provider" value="{{ old('insurance_provider') }}">
                            </div>
                             <div class="col-md-6 form-group">
                                <label for="policy_number">Policy Number</label>
                                <input type="text" name="policy_number" class="form-control" id="policy_number" value="{{ old('policy_number') }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="insurance_card">Upload Insurance Card</label>
                                <input class="form-control" type="file" id="insurance_card" name="insurance_card">
                            </div>
                             <div class="col-12 form-group">
                                <label for="known_allergies">Known Allergies</label>
                                <textarea class="form-control" name="known_allergies" rows="2" id="known_allergies">{{ old('known_allergies') }}</textarea>
                            </div>
                             <div class="col-12 form-group">
                                <label for="current_medications">Current Medications</label>
                                <textarea class="form-control" name="current_medications" rows="2" id="current_medications">{{ old('current_medications') }}</textarea>
                            </div>
                             <div class="col-12 form-group">
                                <label for="past_medical_history">Past Medical History</label>
                                <textarea class="form-control" name="past_medical_history" rows="2" id="past_medical_history">{{ old('past_medical_history') }}</textarea>
                            </div>

                             <div class="col-12 mt-4">
                                <h4 class="form-section-title">4. Appointment Details</h4>
                            </div>
                             <div class="col-md-6 form-group">
                                <label for="department">Department*</label>
                                <select name="department" id="department" class="form-select @error('department') is-invalid @enderror" required>
                                    <option value="">Select...</option>
                                    <option value="Cardiology" @if(old('department') == 'Cardiology') selected @endif>Cardiology</option>
                                    <option value="Neurology" @if(old('department') == 'Neurology') selected @endif>Neurology</option>
                                    <option value="Orthopedics" @if(old('department') == 'Orthopedics') selected @endif>Orthopedics</option>
                                    <option value="Pediatrics" @if(old('department') == 'Pediatrics') selected @endif>Pediatrics</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="preferred_doctor">Preferred Doctor (Optional)</label>
                                <input type="text" name="preferred_doctor" class="form-control" id="preferred_doctor" value="{{ old('preferred_doctor') }}">
                            </div>
                             <div class="col-md-6 form-group">
                                <label for="appointment_date">Preferred Date*</label>
                                <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" id="appointment_date" value="{{ old('appointment_date') }}" required>
                            </div>
                             <div class="col-md-6 form-group">
                                <label for="appointment_time">Preferred Time*</label>
                                <input type="time" name="appointment_time" class="form-control @error('appointment_time') is-invalid @enderror" id="appointment_time" value="{{ old('appointment_time') }}" required>
                            </div>

                            <div class="col-12 mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="is_first_time_visitor" name="is_first_time_visitor" @if(old('is_first_time_visitor')) checked @endif>
                                    <label class="form-check-label" for="is_first_time_visitor">
                                        This is my first visit
                                    </label>
                                </div>
                            </div>
                             <div class="col-12 mt-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('agreed_to_terms') is-invalid @enderror" type="checkbox" value="1" id="agreed_to_terms" name="agreed_to_terms" required>
                                    <label class="form-check-label" for="agreed_to_terms">
                                        I agree to the hospital policies and terms of service.*
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary">Book Appointment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@push('styles')
<style>
    .form-section-title {
        color: var(--accent-color);
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 10px;
        margin-bottom: 25px;
        font-size: 1.5rem;
    }
    .php-email-form .form-group {
        margin-bottom: 1.25rem;
    }
</style>
@endpush
```eof