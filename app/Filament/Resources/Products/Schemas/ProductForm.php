<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación')
                    ->description('Información principal para identificar el producto dentro del catálogo.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->placeholder('Ejemplo: Cable unipolar 2,5 mm²')
                            ->required()
                            ->maxLength(150)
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
							->label('URL amigable')
							->helperText('Se utilizará como dirección web del producto.')
                            ->required()
                            ->maxLength(180)
                            ->unique(
                                table: Product::class,
                                column: 'slug',
                                ignoreRecord: true,
                            ),

                        TextInput::make('sku')
                            ->label('SKU')
                            ->placeholder('CAB-UNI-25-NEG')
                            ->required()
                            ->maxLength(50)
                            ->unique(
                                table: Product::class,
                                column: 'sku',
                                ignoreRecord: true,
                            ),

                        TextInput::make('barcode')
                            ->label('Código de barras')
                            ->placeholder('7790000000000')
                            ->maxLength(100)
                            ->unique(
                                table: Product::class,
                                column: 'barcode',
                                ignoreRecord: true,
                            ),

                        Select::make('category_id')
                            ->label('Categoría')
                            ->relationship(
                                name: 'category',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query
                                    ->where('active', true)
                                    ->orderBy('sort_order')
                                    ->orderBy('name'),
                            )
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->required(),

                        Select::make('brand_id')
                            ->label('Marca')
                            ->relationship(
                                name: 'brand',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query
                                    ->where('active', true)
                                    ->orderBy('sort_order')
                                    ->orderBy('name'),
                            )
                            ->searchable()
                            ->preload()
                            ->native(false)
                            ->required(),
                    ])
                    ->columns(2),

                Section::make('Descripción')
                    ->description('Textos que se mostrarán en el catálogo y en la ficha del producto.')
                    ->schema([
                        TextInput::make('short_description')
                            ->label('Descripción corta')
                            ->placeholder('Descripción breve para tarjetas y resultados de búsqueda.')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Descripción completa')
                            ->placeholder('Características, aplicaciones, especificaciones técnicas...')
                            ->rows(8)
                            ->columnSpanFull(),
                    ]),

                Section::make('Precios')
                    ->description('Importes expresados en pesos argentinos (ARS).')
                    ->schema([
                        TextInput::make('cost')
                            ->label('Costo')
                            ->prefix(config('electroshop.currency.symbol'))
							->suffix(config('electroshop.currency.code'))
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->default(0)
                            ->required(),

                        TextInput::make('price')
                            ->label('Precio de venta')
                            ->prefix('$')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->required(),

                        TextInput::make('offer_price')
                            ->label('Precio de oferta')
                            ->prefix('$')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->helperText('Dejalo vacío si el producto no está en oferta.'),
                    ])
                    ->columns(3),

                Section::make('Inventario')
                    ->description('Existencias y unidad principal de venta.')
                    ->schema([
                        TextInput::make('stock')
                            ->label('Stock actual')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        TextInput::make('minimum_stock')
                            ->label('Stock mínimo')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        Select::make('unit')
                            ->label('Unidad principal')
                            ->options([
                                'Unidad' => 'Unidad',
                                'Metro' => 'Metro',
                                'Rollo' => 'Rollo',
                                'Caja' => 'Caja',
                            ])
                            ->native(false)
                            ->default('Unidad')
                            ->required(),
                    ])
                    ->columns(3),

                Section::make('Peso y dimensiones')
                    ->description('Se utilizarán posteriormente para logística y cálculo de envíos.')
                    ->schema([
                        TextInput::make('weight')
                            ->label('Peso')
                            ->suffix('kg')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.001),

                        TextInput::make('length')
                            ->label('Largo')
                            ->suffix('cm')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01),

                        TextInput::make('width')
                            ->label('Ancho')
                            ->suffix('cm')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01),

                        TextInput::make('height')
                            ->label('Alto')
                            ->suffix('cm')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01),
                    ])
                    ->columns(4)
                    ->collapsible()
                    ->collapsed(),

                Section::make('Publicación')
                    ->description('Controlá la visibilidad y la aparición destacada del producto.')
                    ->schema([
                        Toggle::make('active')
                            ->label('Producto activo')
                            ->helperText('Los productos inactivos no aparecerán en la tienda.')
                            ->default(true)
                            ->inline(false),

                        Toggle::make('featured')
                            ->label('Producto destacado')
                            ->helperText('Aparecerá en las secciones promocionales de la tienda.')
                            ->default(false)
                            ->inline(false),
                    ])
                    ->columns(2),
            ]);
    }
}