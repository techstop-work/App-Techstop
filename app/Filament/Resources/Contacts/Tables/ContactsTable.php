<?php

namespace App\Filament\Resources\Contacts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('is_read')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-envelope-open')
                    ->falseIcon('heroicon-o-envelope')
                    ->trueColor('success')
                    ->falseColor('warning')
                    ->sortable(),
                
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('service')
                    ->badge()
                    ->searchable(),
                
                TextColumn::make('company')
                    ->searchable()
                    ->toggleable(),
                

                TextColumn::make('message')
                    ->label('Project Details')
                    ->limit(100)
                    ->toggleable(isToggledHiddenByDefault: true),
                

                
                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('service')
                    ->options([
                        'web-development' => 'Web Development',
                        'virtual-assistance' => 'Virtual Assistance',
                        'cloud-solutions' => 'Cloud Solutions',
                        'it-consulting' => 'IT Consulting',
                        'data-management' => 'Data Management',
                        'other' => 'Other',
                    ]),
                SelectFilter::make('is_read')
                    ->label('Read Status')
                    ->options([
                        1 => 'Read',
                        0 => 'Unread',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
