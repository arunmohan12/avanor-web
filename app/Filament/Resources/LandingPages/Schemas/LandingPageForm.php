<?php

namespace App\Filament\Resources\LandingPages\Schemas;

use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class LandingPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Property Selection')
                    ->description('Select an inactive property from Avanor.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([

                        Select::make('property_id')
                            ->label('Select Property')
                            ->relationship(
                                name: 'property',
                                titleAttribute: 'title',
                                modifyQueryUsing: fn (Builder $query) => $query
                                    ->where('is_active', false)
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live(),

                        Placeholder::make('developer')
                            ->label('Developer')
                            ->content(fn (Get $get) =>
                                Property::with('developer')
                                    ->find($get('property_id'))
                                    ?->developer?->name ?? '—'
                            ),

                        Placeholder::make('project')
                            ->label('Project')
                            ->content(fn (Get $get) =>
                                Property::with('project')
                                    ->find($get('property_id'))
                                    ?->project?->name ?? '—'
                            ),

                        Placeholder::make('location')
                            ->label('Location')
                            ->content(fn (Get $get) =>
                                Property::with(['emirate', 'community'])
                                    ->find($get('property_id'))
                                    ?->community?->name
                                ?? Property::with('emirate')
                                    ->find($get('property_id'))
                                    ?->emirate?->name
                                ?? '—'
                            ),

                        Placeholder::make('property_type')
                            ->label('Property Type')
                            ->content(fn (Get $get) =>
                                Property::with('propertyType')
                                    ->find($get('property_id'))
                                    ?->propertyType?->name ?? '—'
                            ),

                    ]),

                Section::make('Landing Page Settings')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([

                        TextInput::make('landing_url')
                            ->label('Landing Page URL')
                            ->placeholder('https://example.sales-centre.net/')
                            ->url()
                            ->required()
                            ->maxLength(255),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->required(),

                        TextInput::make('display_order')
                            ->label('Display Order')
                            ->numeric()
                            ->default(0)
                            ->required(),

                    ]),

            ]);
    }
}
