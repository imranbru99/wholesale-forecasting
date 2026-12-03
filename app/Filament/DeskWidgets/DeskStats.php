<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleForecastingRecord;
use App\Models\WholesaleForecastingParty;
use App\Models\WholesaleForecastingCash;
use App\Models\WholesaleForecastingCrew;
use App\Models\WholesaleForecastingSupply;
use App\Models\WholesaleForecastingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Forecasting', (string) WholesaleForecastingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Forecasting', (string) WholesaleForecastingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Civicdock', (string) WholesaleForecastingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) WholesaleForecastingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Forecasting', (string) WholesaleForecastingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Civicdock', (string) WholesaleForecastingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
