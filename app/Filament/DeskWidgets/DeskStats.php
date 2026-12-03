<?php

namespace App\Filament\DeskWidgets;

use App\Models\ShiftPlannerManufacturingRecord;
use App\Models\ShiftPlannerManufacturingParty;
use App\Models\ShiftPlannerManufacturingCash;
use App\Models\ShiftPlannerManufacturingCrew;
use App\Models\ShiftPlannerManufacturingSupply;
use App\Models\ShiftPlannerManufacturingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Shift Planner Manufacturing', (string) ShiftPlannerManufacturingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Shift Planner Manufacturing', (string) ShiftPlannerManufacturingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerhouse', (string) ShiftPlannerManufacturingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) ShiftPlannerManufacturingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Shift Planner Manufacturing', (string) ShiftPlannerManufacturingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerhouse', (string) ShiftPlannerManufacturingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
