<?php

namespace App\Filament\Resources\Reservations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('date', 'desc')
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('fullname')->label('Nom')->searchable()->sortable(),
                TextColumn::make('phone')->label('Téléphone'),
                TextColumn::make('date')->label('Date')->date('d/m/Y')->sortable(),
                TextColumn::make('heure_debut')->label('Départ'),
                TextColumn::make('heure_fin')->label('Retour'),
                TextColumn::make('parcours')->label('Type')->sortable(),
                TextColumn::make('adults')->label('Personnes')->sortable(),
                TextColumn::make('nb_jours')->label('Jours')->sortable(),
                TextColumn::make('total_price')->label('Prix')->formatStateUsing(fn($state) => $state . ' $')->sortable(),
            ])
            ->filters([
                SelectFilter::make('parcours')
                    ->label('Type de location')
                    ->options([
                        'journee' => 'Journée',
                        'multi' => 'Plusieurs jours',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
