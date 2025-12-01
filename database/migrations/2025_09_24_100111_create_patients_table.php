<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            
            // Personal info
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name')->nullable();
            $table->date('date_of_birth');
            $table->string('gender');
            $table->integer('age')->nullable();
            $table->string('blood_group');
           
            // Contact info
            $table->string('email');
            $table->string('phone_number');
            $table->text('address');
            $table->text('city');
            $table->text('state');
            $table->text('postal_code');

            //Medical info

            $table->text('emergency_contact_name');
            $table->string('emergency_contact_phone');
            $table->text('known_allergies');
            $table->text('current_medications');
            $table->text('past_medical_history');

            //Insurance info
            $table->string('insurance_provider')->nullable();
            $table->string('policy_number')->nullable();
            $table->string('insurance_card_path')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
