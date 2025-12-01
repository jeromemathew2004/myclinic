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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            //Appointment details
            $table->string('preferred_doctor')->nullable();
             $table->text('reason_for_visit')->nullable();
            $table->string('department');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->boolean('is_first_time_visitor')->default(false);
            $table->boolean('agreed_to_terms');
            $table->string('status')->default('Scheduled');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
