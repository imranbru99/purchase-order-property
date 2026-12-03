<?php

namespace App\Filament\DeskWidgets;

use App\Models\PurchaseOrderPropertyRecord;
use App\Models\PurchaseOrderPropertyParty;
use App\Models\PurchaseOrderPropertyCash;
use App\Models\PurchaseOrderPropertyCrew;
use App\Models\PurchaseOrderPropertySupply;
use App\Models\PurchaseOrderPropertyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Purchase Order Property', (string) PurchaseOrderPropertyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Purchase Order Property', (string) PurchaseOrderPropertyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live party rows')->color('primary'),            Stat::make('Money · Silvertable', (string) PurchaseOrderPropertyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mexico City', (string) PurchaseOrderPropertyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Purchase Order Property', (string) PurchaseOrderPropertySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silvertable', (string) PurchaseOrderPropertyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live diary rows')->color('primary'),
        ];
    }
}
