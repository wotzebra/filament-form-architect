<?php

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Wotz\FormArchitect\Filament\Resources\FormSubmissionResource;
use Wotz\FormArchitect\Filament\Resources\Pages\ListFormSubmissions;
use Wotz\FormArchitect\Models\Form;
use Wotz\FormArchitect\Models\FormSubmission;
use Wotz\FormArchitect\Tests\Fixtures\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());

    $this->form = Form::factory()->create();
    $this->other = Form::factory()->create();

    $this->submission = FormSubmission::create(['form_id' => $this->form->id, 'locale' => 'nl', 'data' => []]);
    $this->otherSubmission = FormSubmission::create(['form_id' => $this->other->id, 'locale' => 'en', 'data' => []]);
});

afterEach(function () {
    FormSubmissionResource::modifyTableUsing(null);
});

it('lists the submissions of one form, also after a Livewire update', function () {
    livewire(ListFormSubmissions::class, ['record' => $this->form])
        ->assertCanSeeTableRecords([$this->submission])
        ->assertCanNotSeeTableRecords([$this->otherSubmission])
        // Each update used to put a submission in the page's form property and fail
        ->call('sortTable', 'created_at')
        ->assertCanSeeTableRecords([$this->submission])
        ->assertCanNotSeeTableRecords([$this->otherSubmission]);
});

it('lets the app add to the submissions table', function () {
    FormSubmissionResource::modifyTableUsing(fn (Table $table) => $table->pushColumns([
        TextColumn::make('form_id')->label('Form'),
    ]));

    livewire(ListFormSubmissions::class, ['record' => $this->form])
        ->assertTableColumnExists('form_id');
});
