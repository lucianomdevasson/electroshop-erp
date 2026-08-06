<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Producto')
                    ->description(fn ($record): string => "SKU: {$record->sku}")
                    ->searchable(['name', 'sku', 'barcode'])
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                TextColumn::make('category.name')
                    ->label('Categoría')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('brand.name')
                    ->label('Marca')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Precio')
                    ->money(
                        currency: config('electroshop.currency.code', 'ARS'),
                        locale: 'es_AR',
                    )
                    ->sortable(),

                TextColumn::make('offer_price')
                    ->label('Oferta')
                    ->money(
                        currency: config('electroshop.currency.code', 'ARS'),
                        locale: 'es_AR',
                    )
                    ->placeholder('Sin oferta')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('stock')
                    ->label('Stock')
                    ->numeric()
                    ->badge()
                    ->color(fn ($record): string => match (true) {
                        $record->stock <= 0 => 'danger',
                        $record->stock <= $record->minimum_stock => 'warning',
                        default => 'success',
                    })
                    ->formatStateUsing(
                        fn ($state, $record): string => "{$state} {$record->unit}"
                    )
                    ->sortable(),

                TextColumn::make('minimum_stock')
                    ->label('Stock mínimo')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('unit')
                    ->label('Unidad de venta')
                    ->badge()
                    ->toggleable(),

                IconColumn::make('featured')
                    ->label('Destacado')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('active')
                    ->label('Disponible')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('barcode')
                    ->label('Código de barras')
                    ->searchable()
                    ->placeholder('Sin código')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('cost')
                    ->label('Costo')
                    ->money(
                        currency: config('electroshop.currency.code', 'ARS'),
                        locale: 'es_AR',
                    )
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Categoría')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('brand')
                    ->label('Marca')
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('unit')
                    ->label('Unidad de venta')
                    ->options([
                        'Unidad' => 'Unidad',
                        'Metro' => 'Metro',
                        'Rollo' => 'Rollo',
                        'Caja' => 'Caja',
                        'Bobina' => 'Bobina',
                        'Pack' => 'Pack',
                        'Bolsa' => 'Bolsa',
                        'Kit' => 'Kit',
                    ]),

                TernaryFilter::make('active')
                    ->label('Disponibilidad')
                    ->trueLabel('Disponibles para la venta')
                    ->falseLabel('No disponibles')
                    ->placeholder('Todos'),

                TernaryFilter::make('featured')
                    ->label('Destacados')
                    ->trueLabel('Solo destacados')
                    ->falseLabel('No destacados')
                    ->placeholder('Todos'),

                Filter::make('low_stock')
                    ->label('Stock crítico')
                    ->query(
                        fn (Builder $query): Builder =>
                            $query->whereColumn('stock', '<=', 'minimum_stock')
                    ),

                Filter::make('without_stock')
                    ->label('Sin stock')
                    ->query(
                        fn (Builder $query): Builder =>
                            $query->where('stock', '<=', 0)
                    ),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Ver'),

                EditAction::make()
                    ->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Eliminar seleccionados'),
                ]),
            ]);
    }
}