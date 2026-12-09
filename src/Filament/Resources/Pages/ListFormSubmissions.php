<?php

namespace Wotz\FormArchitect\Filament\Resources\Pages;

use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Wotz\FormArchitect\Filament\Resources\FormSubmissionResource;
use Wotz\FormArchitect\Models\Form;

class ListFormSubmissions extends ListRecords
{
    protected static string $resource = FormSubmissionResource::class;

    /**
     * The form whose submissions are listed. Not `$record`: on every Livewire
     * request Filament reloads a page's `$record` through the page's resource,
     * which here is the submission resource, and fails to put a submission in
     * it. Not `$form` either, the name Filament gives a page's form schema.
     */
    public ?Form $formRecord = null;

    public function mount(?Form $record = null): void
    {
        $this->formRecord = $record;

        parent::mount();
    }

    public function getFilteredTableQuery(): Builder
    {
        return parent::getFilteredTableQuery()
            ->when($this->formRecord, fn (Builder $query) => $query->where('form_id', $this->formRecord->id));
    }
}
