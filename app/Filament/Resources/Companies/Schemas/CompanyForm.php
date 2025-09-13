<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("Company Details")
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                 TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                    RichEditor::make('terms')
                       ->default(null)
                    ->columnSpanFull()
                    ->required(),
                    RichEditor::make('policy')
                    ->default(null)
                    ->columnSpanFull()
                    ->required(),
                    FileUpload::make('logo')->nullable()
                            ->required(),
                ]),
                Repeater::make("Social medias")
                ->label("Social Media")
                ->relationship('socialmedias')
                   ->columnspanFull()
                   ->columns(2)
                ->schema([
                        TextInput::make('icon')
                        ->required(),
                        TextInput::make('link')
                        ->required(),
                        ])
                ]);
    }
}
