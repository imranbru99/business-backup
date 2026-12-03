<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessBackupRecord;
use App\Models\BusinessBackupParty;
use App\Models\BusinessBackupCash;
use App\Models\BusinessBackupCrew;
use App\Models\BusinessBackupSupply;
use App\Models\BusinessBackupDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Backup', (string) BusinessBackupRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Backup', (string) BusinessBackupParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbuspoint', (string) BusinessBackupCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) BusinessBackupCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Backup', (string) BusinessBackupSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbuspoint', (string) BusinessBackupDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
