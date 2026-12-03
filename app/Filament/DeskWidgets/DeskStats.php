<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManufacturingIntegrationRecord;
use App\Models\ManufacturingIntegrationParty;
use App\Models\ManufacturingIntegrationCash;
use App\Models\ManufacturingIntegrationCrew;
use App\Models\ManufacturingIntegrationSupply;
use App\Models\ManufacturingIntegrationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manufacturing Integration', (string) ManufacturingIntegrationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manufacturing Integration', (string) ManufacturingIntegrationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Metroforge', (string) ManufacturingIntegrationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) ManufacturingIntegrationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manufacturing Integration', (string) ManufacturingIntegrationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metroforge', (string) ManufacturingIntegrationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
