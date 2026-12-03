<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicDashboardRecord;
use App\Models\ClinicDashboardParty;
use App\Models\ClinicDashboardCash;
use App\Models\ClinicDashboardCrew;
use App\Models\ClinicDashboardSupply;
use App\Models\ClinicDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Dashboard', (string) ClinicDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Dashboard', (string) ClinicDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanternyard', (string) ClinicDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) ClinicDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Dashboard', (string) ClinicDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanternyard', (string) ClinicDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
