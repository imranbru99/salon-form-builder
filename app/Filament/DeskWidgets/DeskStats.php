<?php

namespace App\Filament\DeskWidgets;

use App\Models\SalonFormBuilderRecord;
use App\Models\SalonFormBuilderParty;
use App\Models\SalonFormBuilderCash;
use App\Models\SalonFormBuilderCrew;
use App\Models\SalonFormBuilderSupply;
use App\Models\SalonFormBuilderDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Salon Form Builder', (string) SalonFormBuilderRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Salon Form Builder', (string) SalonFormBuilderParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Copperloft', (string) SalonFormBuilderCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) SalonFormBuilderCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Salon Form Builder', (string) SalonFormBuilderSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Copperloft', (string) SalonFormBuilderDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
