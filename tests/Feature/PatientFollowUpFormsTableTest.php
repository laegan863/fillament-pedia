<?php

use App\Filament\Resources\PatientFollowUpForms\Pages\ListPatientFollowUpForms;
use App\Models\FormDemographics;
use App\Models\PatientFollowUpForm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $user = User::factory()->create();

    $user->givePermissionTo(
        Permission::findOrCreate('ViewAny:PatientFollowUpForm', 'web'),
        Permission::findOrCreate('View:PatientFollowUpForm', 'web'),
    );

    $this->actingAs($user);

    $this->juan = FormDemographics::query()->create([
        'health_facility_id_no' => '0000012345',
        'patient_first_name' => 'Juan',
        'patient_surname' => 'Dela Cruz',
        'sex_at_birth' => 'male',
    ]);

    $this->maria = FormDemographics::query()->create([
        'health_facility_id_no' => '0000067890',
        'patient_first_name' => 'Maria',
        'patient_surname' => 'Reyes',
        'sex_at_birth' => 'female',
    ]);
});

test('the follow up forms table only shows records for the selected patient when formId is provided', function (): void {
    $juanFollowUp = PatientFollowUpForm::query()->create([
        'form_demographic_id' => $this->juan->id,
        'patient_health_facility_id_no' => '0000012345',
        'follow_up_last_encounter_date' => '2026-06-16',
        'treatment_status' => 'Ongoing',
        'disease_outcome' => 'Stable Disease',
    ]);

    $mariaFollowUp = PatientFollowUpForm::query()->create([
        'form_demographic_id' => $this->maria->id,
        'patient_health_facility_id_no' => '0000067890',
        'follow_up_last_encounter_date' => '2026-06-17',
        'treatment_status' => 'Completed',
        'disease_outcome' => 'Complete Remission',
    ]);

    Livewire::withQueryParams(['formId' => $this->juan->id])
        ->test(ListPatientFollowUpForms::class)
        ->assertCanSeeTableRecords([$juanFollowUp])
        ->assertCanNotSeeTableRecords([$mariaFollowUp]);
});

test('the follow up forms table stays scoped to the selected patient when searching or sorting', function (): void {
    $juanFollowUp = PatientFollowUpForm::query()->create([
        'form_demographic_id' => $this->juan->id,
        'patient_health_facility_id_no' => '0000012345',
        'follow_up_last_encounter_date' => '2026-06-16',
        'treatment_status' => 'Ongoing',
        'disease_outcome' => 'Stable Disease',
    ]);

    $mariaFollowUp = PatientFollowUpForm::query()->create([
        'form_demographic_id' => $this->maria->id,
        'patient_health_facility_id_no' => '0000067890',
        'follow_up_last_encounter_date' => '2026-06-17',
        'treatment_status' => 'Ongoing',
        'disease_outcome' => 'Stable Disease',
    ]);

    Livewire::withQueryParams(['formId' => $this->juan->id])
        ->test(ListPatientFollowUpForms::class)
        ->searchTable('Ongoing')
        ->sortTable('follow_up_last_encounter_date')
        ->assertCanSeeTableRecords([$juanFollowUp])
        ->assertCanNotSeeTableRecords([$mariaFollowUp]);
});

test('a patient with no follow up forms sees an empty table', function (): void {
    $mariaFollowUp = PatientFollowUpForm::query()->create([
        'form_demographic_id' => $this->maria->id,
        'patient_health_facility_id_no' => '0000067890',
        'follow_up_last_encounter_date' => '2026-06-17',
        'treatment_status' => 'Completed',
    ]);

    Livewire::withQueryParams(['formId' => $this->juan->id])
        ->test(ListPatientFollowUpForms::class)
        ->assertCanNotSeeTableRecords([$mariaFollowUp])
        ->assertCountTableRecords(0);
});

test('the follow up forms table shows all records when no formId is provided', function (): void {
    $juanFollowUp = PatientFollowUpForm::query()->create([
        'form_demographic_id' => $this->juan->id,
        'patient_health_facility_id_no' => '0000012345',
        'follow_up_last_encounter_date' => '2026-06-16',
        'treatment_status' => 'Ongoing',
    ]);

    $mariaFollowUp = PatientFollowUpForm::query()->create([
        'form_demographic_id' => $this->maria->id,
        'patient_health_facility_id_no' => '0000067890',
        'follow_up_last_encounter_date' => '2026-06-17',
        'treatment_status' => 'Completed',
    ]);

    Livewire::test(ListPatientFollowUpForms::class)
        ->assertCanSeeTableRecords([$juanFollowUp, $mariaFollowUp]);
});
