<?php

namespace Wotz\FormArchitect\Filament\Resources;

use Closure;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Wotz\FormArchitect\Filament\Actions\ExportFormSubmissions;
use Wotz\FormArchitect\Models\FormSubmission;

class FormSubmissionResource extends Resource
{
    protected static ?string $model = FormSubmission::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?Closure $modifyTableUsing = null;

    /**
     * Let the app add to the submissions table, for example a column that tells
     * the submissions apart: `fn (Table $table) => $table->pushColumns([...])`.
     */
    public static function modifyTableUsing(?Closure $callback): void
    {
        static::$modifyTableUsing = $callback;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('created_at')
                ->dateTime(),

            TextEntry::make('locale'),

            Section::make()->schema(function (FormSubmission $record) {
                return $record->toInfolistSchema();
            }),
        ]);
    }

    public static function table(Table $table): Table
    {
        $table = $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('locale')
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                ExportFormSubmissions::make(),
                DeleteBulkAction::make(),
            ]);

        return static::$modifyTableUsing
            ? (static::$modifyTableUsing)($table) ?? $table
            : $table;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFormSubmissions::route('/'),
        ];
    }
}
