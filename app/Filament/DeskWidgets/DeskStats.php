<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerDatabaseRetailRecord;
use App\Models\CustomerDatabaseRetailParty;
use App\Models\CustomerDatabaseRetailCash;
use App\Models\CustomerDatabaseRetailCrew;
use App\Models\CustomerDatabaseRetailSupply;
use App\Models\CustomerDatabaseRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Customer Database Retail', (string) CustomerDatabaseRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Customer Database Retail', (string) CustomerDatabaseRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Grovelane', (string) CustomerDatabaseRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Johannesburg', (string) CustomerDatabaseRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Customer Database Retail', (string) CustomerDatabaseRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Grovelane', (string) CustomerDatabaseRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
