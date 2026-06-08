<?php

namespace App\Filament\Resources\Posts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Fetches the 'name' column from the related 'author' model
                TextColumn::make('author.name')
                    ->label('Author') // Sets a custom header name for the table
                    ->sortable() // Allows users to click the column header to sort A-Z
                    ->searchable() // Includes this author name in the table's global search bar
                    ->color('warning'), // Renders the text in a warning color (usually yellow/orange)

                // A custom, computed column for displaying the Spatie Role
                TextColumn::make('author_role')
                    ->label('Author Role')
                    // getStateUsing allows you to write custom logic to determine what text is displayed
                    ->getStateUsing(
                        fn($record) =>
                        str(
                            // Safely grabs the author's first assigned role. If none exists, defaults to 'User'
                            $record->author?->getRoleNames()->first() ?? 'User'
                        )->replace('_', ' ')->title() // Formats raw names like 'super_admin' into 'Super Admin'
                    )
                    ->badge() // Wraps the resulting text inside a sleek pill/badge UI element
                    ->color('success') // Colors the badge green
                    ->sortable(false) // Disables sorting since this value is dynamically generated, not a direct DB column
                    ->toggleable(), // Allows users to show or hide this column via the table's visibility dropdown

                // Displays the raw user_id integer
                TextColumn::make('user_id')
                    ->numeric() // Formats the output as a number
                    ->sortable(),

                // Displays the post title
                TextColumn::make('title')
                    ->searchable(), // Includes the title in the global table search

                // Displays a boolean value (true/false or 1/0) as a visual icon
                IconColumn::make('is_published')
                    ->boolean(), // Automatically renders a green checkmark for true, or a red X/grey dash for false

                // Displays the record creation timestamp
                TextColumn::make('created_at')
                    ->dateTime() // Automatically formats the raw database timestamp into a readable date/time
                    ->sortable()
                    // Allows the column to be toggled, but hides it by default to keep the default UI uncluttered
                    ->toggleable(isToggledHiddenByDefault: true),

                // Displays the record's last updated timestamp
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Hidden by default
            ])
            ->filters([
                // This array is where you would define table filters (e.g., "Show only published posts")
            ])
            // Actions that appear at the far right of every individual row
            ->recordActions([
                ViewAction::make(), // Provides a button to view the record (usually in a modal or separate page)
                EditAction::make(), // Provides a button to open the edit form for that specific record
                DeleteAction::make(),
            ])
            // Actions that appear at the top left of the table when multiple rows are checked/selected
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(), // Allows the user to delete multiple selected posts at the same time
                ]),
            ]);
    }
}
