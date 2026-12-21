<?php

namespace App\Filament\Resources\FormDemographics\Tables;

use App\Filament\Resources\CancerDiagnoses\CancerDiagnoseResource;
use App\Filament\Resources\PatientFollowUpForms\PatientFollowUpFormResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
// use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component as LivewireComponent;

class FormDemographicsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('health_facility_id_no')->label('Patient Hospital No.')->sortable()->searchable()->formatStateUsing(fn ($state) => str_pad($state, 10, '0', STR_PAD_LEFT)),
                TextColumn::make('patient_first_name')->label('First Name')->sortable()->searchable(),
                TextColumn::make('patient_surname')->label('Surname')->sortable()->searchable(),
                self::formStatus('cancer_diagnoses_exists', 'Cancer Diagnosis', 'cancerDiagnoses'),
                self::formStatus('patient_follow_up_forms_exists', 'Follow-up Form', 'patientFollowUpForms'),
                TextColumn::make('patient_middle_name')->label('Middle Name')->sortable()->searchable(),
                TextColumn::make('sex_at_birth')->label('Sex at Birth')->sortable()->searchable(),
                TextColumn::make('date_of_birth')->label('Date of Birth')->sortable()->searchable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('form_status')
                    ->label('Form status')
                    ->options([
                        'missing_diagnosis' => 'Missing Cancer Diagnosis',
                        'missing_follow_up' => 'Missing Follow-up Form',
                        'missing_both' => 'Missing Both Forms',
                        'both_recorded' => 'Both Forms Recorded',
                    ])
                    ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                        'missing_diagnosis' => $query->doesntHave('cancerDiagnoses'),
                        'missing_follow_up' => $query->doesntHave('patientFollowUpForms'),
                        'missing_both' => $query->doesntHave('cancerDiagnoses')->doesntHave('patientFollowUpForms'),
                        'both_recorded' => $query->has('cancerDiagnoses')->has('patientFollowUpForms'),
                        default => $query,
                    }),
            ])
            ->recordActions([
                // DeleteAction::make(),
                EditAction::make(),
                ViewAction::make(),

                Action::make('selectForm')
                    ->label('Select Form')
                    ->icon('heroicon-o-check')
                    ->modalHeading('Select Form')
                    ->modalDescription('Choose which form you want to open.')
                    ->modalSubmitActionLabel('Open Form')
                    ->form([
                        Select::make('form')
                            ->label('Form')
                            ->options([
                                'form1' => 'FORM 1A - PRIMARY CANCER DIAGNOSE FORM',
                                'follow_up' => 'FORM 2 - PATIENT FOLLOW-UP FORM',
                                // 'amendment' => 'FORM 2A - PRIMARY CANCER AMENDMENT FORM',
                                // 'surgery' => 'FORM 2B - SURGERY DATA',
                                // 'drug_therapy' => 'FORM 2C - ANTI-CANCER DRUG THERAPY',
                                // 'radiotherapy' => 'FORM 2D - RADIOTHERAPY',
                                // 'theranostics' => 'FORM 2E - THERANOSTICS',
                                // 'palliative_care' => 'FORM 2F - PALLIATIVE CARE',
                                // 'other_therapies' => 'FORM 2G - OTHER CANCER-DIRECTED THERAPIES',
                            ])
                            ->native(false)
                            ->searchable()
                            ->required(),
                    ])
                    ->action(function (array $data, $record, LivewireComponent $livewire) {
                        $url = match ($data['form'] ?? null) {
                            'form1' => CancerDiagnoseResource::getUrl('index', [
                                'formId' => $record->id,
                            ]),

                            'follow_up' => PatientFollowUpFormResource::getUrl('index', [
                                'formId' => $record->id,
                            ]),

                            // 'amendment' => AmendmentFormResource::getUrl('index', [
                            //     'formId' => $record->id,
                            // ]),

                            // 'surgery' => SurgeryDataFormResource::getUrl('index', [
                            //     'formId' => $record->id,
                            // ]),

                            // 'drug_therapy' => DrugTherapyFormResource::getUrl('index', [
                            //     'formId' => $record->id,
                            // ]),

                            // 'radiotherapy' => RadiotherapyFormResource::getUrl('index', [
                            //     'formId' => $record->id,
                            // ]),

                            // 'theranostics' => TheranosticsFormResource::getUrl('index', [
                            //     'formId' => $record->id,
                            // ]),

                            // 'palliative_care' => PalliativeCareFormResource::getUrl('index', [
                            //     'formId' => $record->id,
                            // ]),

                            // 'other_therapies' => OtherCancerDirectedTherapiesFormResource::getUrl('index', [
                            //     'formId' => $record->id,
                            // ]),

                            default => null,
                        };

                        if (! $url) {
                            return;
                        }

                        return $livewire->redirect($url, navigate: true);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function formStatus(string $name, string $label, string $relationship): TextColumn
    {
        return TextColumn::make($name)
            ->label($label)
            ->exists($relationship)
            ->badge()
            ->formatStateUsing(fn (bool $state): string => $state ? 'Recorded' : 'Missing')
            ->color(fn (bool $state): string => $state ? 'success' : 'danger')
            ->icon(fn (bool $state): string => $state ? 'heroicon-m-check-circle' : 'heroicon-m-exclamation-circle');
    }
}
