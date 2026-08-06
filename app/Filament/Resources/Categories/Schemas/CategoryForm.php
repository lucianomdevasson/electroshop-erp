<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información de la categoría')
                    ->description('Definí el nombre, la URL y la descripción que se mostrarán en el catálogo.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->placeholder('Ejemplo: Cables')
                            ->required()
                            ->maxLength(100)
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                function (
                                    Get $get,
                                    Set $set,
                                    ?string $old,
                                    ?string $state
                                ): void {
                                    if (($get('slug') ?? '') !== Str::slug($old ?? '')) {
                                        return;
                                    }

                                    $set('slug', Str::slug($state ?? ''));
                                }
                            ),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->helperText('Se utilizará en la URL pública de la categoría.')
                            ->placeholder('cables')
                            ->required()
                            ->maxLength(120)
                            ->unique(
                                table: Category::class,
                                column: 'slug',
                                ignoreRecord: true
                            ),

                        Textarea::make('description')
                            ->label('Descripción')
                            ->placeholder('Descripción breve de la categoría...')
                            ->rows(5)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Imagen y publicación')
                    ->description('Configurá la imagen, el estado y el orden de aparición.')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Imagen')
                            ->image()
                            ->disk('public')
                            ->directory('categories')
                            ->visibility('public')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->helperText('Formato JPG, PNG o WebP. Tamaño máximo: 2 MB.')
                            ->columnSpanFull(),

                        Toggle::make('active')
                            ->label('Categoría activa')
                            ->helperText('Las categorías inactivas no se mostrarán en la tienda.')
                            ->default(true)
                            ->inline(false),

                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->helperText('Los números más bajos aparecen primero.')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}