<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use App\Models\Post;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                
                Select::make('category')
                    ->options(Post::getCategories())
                    ->required(),
                
                TextInput::make('author')
                    ->default('TechStop Team'),
                
                Textarea::make('excerpt')
                    ->rows(3)
                    ->helperText('Brief description for previews'),
                
                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull(),
                
                TagsInput::make('tags')
                    ->suggestions(Post::getServiceTags())
                    ->helperText('Add relevant tags for better discoverability'),
                
                FileUpload::make('featured_image')
                    ->image()
                    ->disk('s3')
                    ->directory('blog')
                    ->maxSize(5120)
                    ->helperText('Upload blog featured image (max 5MB)')
                    ->columnSpanFull(),
                
                TextInput::make('meta_title')
                    ->helperText('SEO title (leave empty to use post title)'),
                
                Textarea::make('meta_description')
                    ->rows(2)
                    ->helperText('SEO description (150-160 characters)'),
                
                TextInput::make('reading_time')
                    ->numeric()
                    ->suffix('minutes')
                    ->helperText('Auto-calculated if left empty'),
                
                Toggle::make('is_featured')
                    ->label('Featured Post'),
                
                Toggle::make('is_published')
                    ->label('Published')
                    ->reactive(),
                
                DateTimePicker::make('published_at')
                    ->label('Publish Date')
                    ->visible(fn ($get) => $get('is_published')),
            ])
            ->columns(2);
    }
}