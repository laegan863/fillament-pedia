<?php

use App\Filament\Resources\FormDemographics\Pages\ListFormDemographics;
use App\Models\FormDemographics;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

test('patient records show and filter current form statuses', function (): void {
    $user = User::factory()->create();
    $user->givePermissionTo(Permission::findOrCreate('ViewAny:FormDemographics', 'web'));
    $this->actingAs($user);

    $patients = [];
    foreach (['Neither', 'Diagnosis', 'Followup', 'Both'] as $index => $name) {
        $patients[] = FormDemographics::query()->create([
            'health_facility_id_no' => (string) (1000 + $index),
            'patient_first_name' => $name,
            'patient_surname' => 'Test',
            'sex_at_birth' => 'female',
        ]);
    }

    [$neither, $diagnosis, $followUp, $both] = $patients;
    foreach ([$diagnosis, $both] as $patient) {
        $patient->cancerDiagnoses()->create(['patient_health_facility_id_no' => $patient->health_facility_id_no]);
    }
    foreach ([$followUp, $both] as $patient) {
        $patient->patientFollowUpForms()->create(['patient_health_facility_id_no' => $patient->health_facility_id_no]);
    }

    $table = Livewire::test(ListFormDemographics::class)->assertSuccessful();
    foreach ($patients as $patient) {
        $table->assertTableColumnFormattedStateSet('cancer_diagnoses_exists', in_array($patient, [$diagnosis, $both], true) ? 'Recorded' : 'Missing', $patient)
            ->assertTableColumnFormattedStateSet('patient_follow_up_forms_exists', in_array($patient, [$followUp, $both], true) ? 'Recorded' : 'Missing', $patient);
    }

    foreach ([
        'missing_diagnosis' => [$neither, $followUp],
        'missing_follow_up' => [$neither, $diagnosis],
        'missing_both' => [$neither],
        'both_recorded' => [$both],
    ] as $filter => $expected) {
        $table->filterTable('form_status', $filter)
            ->assertCountTableRecords(count($expected))
            ->assertCanSeeTableRecords($expected);
    }

    $form = $diagnosis->patientFollowUpForms()->create(['patient_health_facility_id_no' => $diagnosis->health_facility_id_no]);
    $table->call('$refresh')->assertCanSeeTableRecords([$diagnosis, $both]);
    $form->delete();
    $table->call('$refresh')->assertCanNotSeeTableRecords([$diagnosis]);
});
