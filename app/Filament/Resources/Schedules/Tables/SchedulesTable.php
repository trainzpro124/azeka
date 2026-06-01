<?php

namespace App\Filament\Resources\Schedules\Tables;

use App\Models\Schedule;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                IconColumn::make('is_wfa')
                    ->label('WFA')
                    ->boolean(),

                TextColumn::make('shift.name')
                    ->label('Shift')
                    ->description(function (Schedule $schedule) {
                        if (! $schedule->shift) {
                            return '';
                        }

                        return date('H:i', strtotime($schedule->shift->start_time))
                            . ' - ' .
                            date('H:i', strtotime($schedule->shift->end_time));
                    })
                    ->searchable(),

                TextColumn::make('office.name')
                    ->label('Office')
                    ->searchable(),
                ToggleColumn::make('is_banned')
                    ->hidden(fn () => ! Auth::user()->hasRole('super_admin')),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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