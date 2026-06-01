<?php

namespace App\Filament\Resources\Attendances\Tables;

use App\Models\Attendance;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('schedule_latitude')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('schedule_longitude')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('schedule_start_time')
                    ->time()
                    ->sortable(),
                TextColumn::make('schedule_end_time')
                    ->time()
                    ->sortable(),
                TextColumn::make('latitude')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('longitude')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('start_time')
                    ->time()
                    ->sortable(),
                TextColumn::make('end_time')
                    ->time()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('is_late')
                     ->label('Status')
                     ->badge()
                     ->getStateUsing(function ($record) {
                         return $record->isLate() ? 'Terlambat' : 'Tepat Waktu';
                        })
                    ->color(fn (string $state): string => match ($state) {
                    'Tepat Waktu' => 'success',
                    'Terlambat' => 'danger',
                    
                        })
                        ->description(function (Attendance $record) {
    return 'Durasi: ' . $record->workDuration();
}),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
