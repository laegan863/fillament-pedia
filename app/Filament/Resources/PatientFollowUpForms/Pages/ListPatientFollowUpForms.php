<?php

namespace App\Filament\Resources\PatientFollowUpForms\Pages;

use App\Filament\Resources\FormDemographics\FormDemographicsResource;
use App\Filament\Resources\PatientFollowUpForms\PatientFollowUpFormResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Livewire\Attributes\Url;

class ListPatientFollowUpForms extends ListRecords
{
    protected static string $resource = PatientFollowUpFormResource::class;

    #[Url(as: 'formId')]
    public ?int $formId = null;

    public function mount(): void
    {
        $this->formId ??= request()->integer('formId') ?: null;

        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Return')
                ->icon('heroicon-o-arrow-uturn-left')
                ->url(fn (): string => FormDemographicsResource::getUrl('index')),
            CreateAction::make()->label('New patient follow up form')
                ->url(fn (): string => static::getResource()::getUrl('create', [
                    'formId' => $this->formId ?? request()->query('formId'),
                ])),
        ];
    }
}
