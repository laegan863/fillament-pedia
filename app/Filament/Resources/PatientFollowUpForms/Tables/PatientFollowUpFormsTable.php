<?php

namespace App\Filament\Resources\PatientFollowUpForms\Tables;

use App\Filament\Resources\PatientFollowUpForms\Pages\ListPatientFollowUpForms;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PatientFollowUpFormsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query, mixed $livewire): Builder {
                $formId = $livewire instanceof ListPatientFollowUpForms
                    ? $livewire->formId
                    : (request()->filled('formId') ? request()->integer('formId') : null);

                return $query
                    ->with('formDemographic')
                    ->when(
                        filled($formId),
                        fn (Builder $query): Builder => $query->where('form_demographic_id', $formId)
                    );
            })
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('formDemographic.health_facility_id_no')
                    ->label('Patient ID')
                    ->formatStateUsing(function ($state): string {
                        if (blank($state)) {
                            return 'N/A';
                        }

                        return str_pad((string) $state, 10, '0', STR_PAD_LEFT);
                    })
                    ->sortable()
                    ->searchable(),
                TextColumn::make('created_at')->label('Created At')->dateTime()->sortable(),
                TextColumn::make('follow_up_last_encounter_date')->label('Last Encounter Date')->dateTime()->sortable(),
                TextColumn::make('treatment_status')->label('Treatment Status')->sortable()->searchable(),
                TextColumn::make('disease_outcome')->label('Disease Outcome')->sortable()->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
