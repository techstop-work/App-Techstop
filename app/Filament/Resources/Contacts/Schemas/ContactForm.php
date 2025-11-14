<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Full Name')
                    ->disabled(),
                
                TextInput::make('email')
                    ->email()
                    ->disabled(),
                
                TextInput::make('phone')
                    ->disabled(),
                
                TextInput::make('company')
                    ->disabled(),
                
                Select::make('service')
                    ->options([
                        'web-development' => 'Web Development',
                        'virtual-assistance' => 'Virtual Assistance',
                        'cloud-solutions' => 'Cloud Solutions',
                        'it-consulting' => 'IT Consulting',
                        'data-management' => 'Data Management',
                        'other' => 'Other',
                    ])
                    ->disabled(),
                

                Textarea::make('message')
                    ->label('Project Details')
                    ->disabled()
                    ->rows(5),
                
                Toggle::make('is_read')
                    ->label('Mark as Read')
                    ->default(false),
            ]);
    }
}
