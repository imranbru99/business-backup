<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessBackupRecord;
use App\Models\BusinessBackupParty;
use App\Models\BusinessBackupCash;
use App\Models\BusinessBackupCrew;
use App\Models\BusinessBackupSupply;
use App\Models\BusinessBackupDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Nimbuspoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000940',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-backup.test'],
            [
                'name' => 'Elena Horvat Nimbuspoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000009401',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-backup.test'],
            [
                'name' => 'Jonas Silva Nimbuspoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000009402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbuspoint',
            'legal_name' => 'Nimbuspoint Business Backup',
            'tagline' => 'Business Backup in Amsterdam',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '1040 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000940',
            'company_email' => 'hello@business-backup.test',
            'whatsapp' => '3100000940',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'NIMB-0940',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessBackupRecord::query()->updateOrCreate(
            ['job_title' => 'Business Backup record 1 · Elena Horvat Nimbuspoint · Nimbuspoint'],
            [
                'job_title' => 'Business Backup record 1 · Elena Horvat Nimbuspoint · Nimbuspoint',
                'booked_for' => '2026-12-23 08:15:00',
                'due_on' => '2026-12-23',
                'finished' => true,
                'desk_note' => 'Business Backup record 1 · Elena Horvat Nimbuspoint · Nimbuspoint is a local business row for Nimbuspoint in Amsterdam, Netherlands. The amount on this row is 3500.00 EUR. It belongs on the Business Backup book and is not reused by another application.',
                'opened_on' => '2026-12-23'
            ]
        );
        BusinessBackupRecord::query()->updateOrCreate(
            ['job_title' => 'Business Backup record 2 · Jonas Silva Nimbuspoint · Nimbuspoint'],
            [
                'job_title' => 'Business Backup record 2 · Jonas Silva Nimbuspoint · Nimbuspoint',
                'booked_for' => '2026-12-24 09:15:00',
                'due_on' => '2026-12-24',
                'finished' => false,
                'desk_note' => 'Business Backup record 2 · Jonas Silva Nimbuspoint · Nimbuspoint is a local business row for Nimbuspoint in Amsterdam, Netherlands. The amount on this row is 3524.00 EUR. It belongs on the Business Backup book and is not reused by another application.',
                'opened_on' => '2026-12-24'
            ]
        );
        BusinessBackupRecord::query()->updateOrCreate(
            ['job_title' => 'Business Backup record 3 · Ines Horvat Nimbuspoint · Nimbuspoint'],
            [
                'job_title' => 'Business Backup record 3 · Ines Horvat Nimbuspoint · Nimbuspoint',
                'booked_for' => '2026-12-25 10:15:00',
                'due_on' => '2026-12-25',
                'finished' => true,
                'desk_note' => 'Business Backup record 3 · Ines Horvat Nimbuspoint · Nimbuspoint is a local business row for Nimbuspoint in Amsterdam, Netherlands. The amount on this row is 3548.00 EUR. It belongs on the Business Backup book and is not reused by another application.',
                'opened_on' => '2026-12-25'
            ]
        );
        BusinessBackupRecord::query()->updateOrCreate(
            ['job_title' => 'Business Backup record 4 · Hugo Silva Nimbuspoint · Nimbuspoint'],
            [
                'job_title' => 'Business Backup record 4 · Hugo Silva Nimbuspoint · Nimbuspoint',
                'booked_for' => '2026-12-26 11:15:00',
                'due_on' => '2026-12-26',
                'finished' => false,
                'desk_note' => 'Business Backup record 4 · Hugo Silva Nimbuspoint · Nimbuspoint is a local business row for Nimbuspoint in Amsterdam, Netherlands. The amount on this row is 3572.00 EUR. It belongs on the Business Backup book and is not reused by another application.',
                'opened_on' => '2026-12-26'
            ]
        );
        BusinessBackupParty::query()->updateOrCreate(
            ['account_name' => 'Business Backup party 1 · Greta Horvat Nimbuspoint · Nimbuspoint'],
            [
                'account_name' => 'Business Backup party 1 · Greta Horvat Nimbuspoint · Nimbuspoint',
                'phone_no' => 'Amsterdam Phone 1',
                'city_name' => 'Greta Horvat Nimbuspoint',
                'owner_name' => 'Greta Horvat Nimbuspoint',
                'money_amount' => 3511.00,
                'window_end' => '2026-12-23 08:15:00'
            ]
        );
        BusinessBackupParty::query()->updateOrCreate(
            ['account_name' => 'Business Backup party 2 · Luca Silva Nimbuspoint · Nimbuspoint'],
            [
                'account_name' => 'Business Backup party 2 · Luca Silva Nimbuspoint · Nimbuspoint',
                'phone_no' => 'Amsterdam Phone 2',
                'city_name' => 'Luca Silva Nimbuspoint',
                'owner_name' => 'Luca Silva Nimbuspoint',
                'money_amount' => 3535.00,
                'window_end' => '2026-12-24 09:15:00'
            ]
        );
        BusinessBackupParty::query()->updateOrCreate(
            ['account_name' => 'Business Backup party 3 · Freya Horvat Nimbuspoint · Nimbuspoint'],
            [
                'account_name' => 'Business Backup party 3 · Freya Horvat Nimbuspoint · Nimbuspoint',
                'phone_no' => 'Amsterdam Phone 3',
                'city_name' => 'Freya Horvat Nimbuspoint',
                'owner_name' => 'Freya Horvat Nimbuspoint',
                'money_amount' => 3559.00,
                'window_end' => '2026-12-25 10:15:00'
            ]
        );
        BusinessBackupParty::query()->updateOrCreate(
            ['account_name' => 'Business Backup party 4 · Mateo Silva Nimbuspoint · Nimbuspoint'],
            [
                'account_name' => 'Business Backup party 4 · Mateo Silva Nimbuspoint · Nimbuspoint',
                'phone_no' => 'Amsterdam Phone 4',
                'city_name' => 'Mateo Silva Nimbuspoint',
                'owner_name' => 'Mateo Silva Nimbuspoint',
                'money_amount' => 3583.00,
                'window_end' => '2026-12-26 11:15:00'
            ]
        );
        BusinessBackupCash::query()->updateOrCreate(
            ['money_title' => 'Business Backup cash 1 · Clara Horvat Nimbuspoint · Nimbuspoint'],
            [
                'money_title' => 'Business Backup cash 1 · Clara Horvat Nimbuspoint · Nimbuspoint',
                'payer_name' => 'Clara Horvat Nimbuspoint',
                'issued_on' => '2026-12-23',
                'method_name' => 'cash',
                'reference_code' => 'Amsterdam Reference 1',
                'chase_on' => '2026-12-23'
            ]
        );
        BusinessBackupCash::query()->updateOrCreate(
            ['money_title' => 'Business Backup cash 2 · Soren Silva Nimbuspoint · Nimbuspoint'],
            [
                'money_title' => 'Business Backup cash 2 · Soren Silva Nimbuspoint · Nimbuspoint',
                'payer_name' => 'Soren Silva Nimbuspoint',
                'issued_on' => '2026-12-24',
                'method_name' => 'card',
                'reference_code' => 'Amsterdam Reference 2',
                'chase_on' => '2026-12-24'
            ]
        );
        BusinessBackupCash::query()->updateOrCreate(
            ['money_title' => 'Business Backup cash 3 · Petra Horvat Nimbuspoint · Nimbuspoint'],
            [
                'money_title' => 'Business Backup cash 3 · Petra Horvat Nimbuspoint · Nimbuspoint',
                'payer_name' => 'Petra Horvat Nimbuspoint',
                'issued_on' => '2026-12-25',
                'method_name' => 'transfer',
                'reference_code' => 'Amsterdam Reference 3',
                'chase_on' => '2026-12-25'
            ]
        );
        BusinessBackupCash::query()->updateOrCreate(
            ['money_title' => 'Business Backup cash 4 · Nolan Silva Nimbuspoint · Nimbuspoint'],
            [
                'money_title' => 'Business Backup cash 4 · Nolan Silva Nimbuspoint · Nimbuspoint',
                'payer_name' => 'Nolan Silva Nimbuspoint',
                'issued_on' => '2026-12-26',
                'method_name' => 'credit',
                'reference_code' => 'Amsterdam Reference 4',
                'chase_on' => '2026-12-26'
            ]
        );
        BusinessBackupCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Backup crew 1 · Elena Horvat Nimbuspoint · Nimbuspoint'],
            [
                'crew_name' => 'Business Backup crew 1 · Elena Horvat Nimbuspoint · Nimbuspoint',
                'role_title' => 'Amsterdam Role title 1',
                'hourly_rate' => 3533.00,
                'phone_no' => 'Amsterdam Phone 1',
                'emergency_name' => 'Elena Horvat Nimbuspoint',
                'language_name' => 'Elena Horvat Nimbuspoint'
            ]
        );
        BusinessBackupCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Backup crew 2 · Jonas Silva Nimbuspoint · Nimbuspoint'],
            [
                'crew_name' => 'Business Backup crew 2 · Jonas Silva Nimbuspoint · Nimbuspoint',
                'role_title' => 'Amsterdam Role title 2',
                'hourly_rate' => 3557.00,
                'phone_no' => 'Amsterdam Phone 2',
                'emergency_name' => 'Jonas Silva Nimbuspoint',
                'language_name' => 'Jonas Silva Nimbuspoint'
            ]
        );
        BusinessBackupCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Backup crew 3 · Ines Horvat Nimbuspoint · Nimbuspoint'],
            [
                'crew_name' => 'Business Backup crew 3 · Ines Horvat Nimbuspoint · Nimbuspoint',
                'role_title' => 'Amsterdam Role title 3',
                'hourly_rate' => 3581.00,
                'phone_no' => 'Amsterdam Phone 3',
                'emergency_name' => 'Ines Horvat Nimbuspoint',
                'language_name' => 'Ines Horvat Nimbuspoint'
            ]
        );
        BusinessBackupCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Backup crew 4 · Hugo Silva Nimbuspoint · Nimbuspoint'],
            [
                'crew_name' => 'Business Backup crew 4 · Hugo Silva Nimbuspoint · Nimbuspoint',
                'role_title' => 'Amsterdam Role title 4',
                'hourly_rate' => 3605.00,
                'phone_no' => 'Amsterdam Phone 4',
                'emergency_name' => 'Hugo Silva Nimbuspoint',
                'language_name' => 'Hugo Silva Nimbuspoint'
            ]
        );
        BusinessBackupSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Backup supply 1 · Greta Horvat Nimbuspoint · Nimbuspoint'],
            [
                'supplier_name' => 'Business Backup supply 1 · Greta Horvat Nimbuspoint · Nimbuspoint',
                'item_name' => 'Greta Horvat Nimbuspoint',
                'pack_qty' => 42,
                'min_order' => 42,
                'contract_until' => '2026-12-23',
                'quality_ok' => true
            ]
        );
        BusinessBackupSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Backup supply 2 · Luca Silva Nimbuspoint · Nimbuspoint'],
            [
                'supplier_name' => 'Business Backup supply 2 · Luca Silva Nimbuspoint · Nimbuspoint',
                'item_name' => 'Luca Silva Nimbuspoint',
                'pack_qty' => 47,
                'min_order' => 47,
                'contract_until' => '2026-12-24',
                'quality_ok' => false
            ]
        );
        BusinessBackupSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Backup supply 3 · Freya Horvat Nimbuspoint · Nimbuspoint'],
            [
                'supplier_name' => 'Business Backup supply 3 · Freya Horvat Nimbuspoint · Nimbuspoint',
                'item_name' => 'Freya Horvat Nimbuspoint',
                'pack_qty' => 52,
                'min_order' => 52,
                'contract_until' => '2026-12-25',
                'quality_ok' => true
            ]
        );
        BusinessBackupSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Backup supply 4 · Mateo Silva Nimbuspoint · Nimbuspoint'],
            [
                'supplier_name' => 'Business Backup supply 4 · Mateo Silva Nimbuspoint · Nimbuspoint',
                'item_name' => 'Mateo Silva Nimbuspoint',
                'pack_qty' => 57,
                'min_order' => 57,
                'contract_until' => '2026-12-26',
                'quality_ok' => false
            ]
        );
        BusinessBackupDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Backup diary 1 · Clara Horvat Nimbuspoint · Nimbuspoint'],
            [
                'entry_title' => 'Business Backup diary 1 · Clara Horvat Nimbuspoint · Nimbuspoint',
                'happened_on' => '2026-12-23',
                'location_name' => 'Clara Horvat Nimbuspoint',
                'entry_body' => 'Business Backup diary 1 · Clara Horvat Nimbuspoint · Nimbuspoint is a local business row for Nimbuspoint in Amsterdam, Netherlands. The amount on this row is 3555.00 EUR. It belongs on the Diary · Nimbuspoint book and is not reused by another application.',
                'attachment_ref' => 'Amsterdam File reference 1',
                'public_flag' => true
            ]
        );
        BusinessBackupDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Backup diary 2 · Soren Silva Nimbuspoint · Nimbuspoint'],
            [
                'entry_title' => 'Business Backup diary 2 · Soren Silva Nimbuspoint · Nimbuspoint',
                'happened_on' => '2026-12-24',
                'location_name' => 'Soren Silva Nimbuspoint',
                'entry_body' => 'Business Backup diary 2 · Soren Silva Nimbuspoint · Nimbuspoint is a local business row for Nimbuspoint in Amsterdam, Netherlands. The amount on this row is 3579.00 EUR. It belongs on the Diary · Nimbuspoint book and is not reused by another application.',
                'attachment_ref' => 'Amsterdam File reference 2',
                'public_flag' => false
            ]
        );
        BusinessBackupDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Backup diary 3 · Petra Horvat Nimbuspoint · Nimbuspoint'],
            [
                'entry_title' => 'Business Backup diary 3 · Petra Horvat Nimbuspoint · Nimbuspoint',
                'happened_on' => '2026-12-25',
                'location_name' => 'Petra Horvat Nimbuspoint',
                'entry_body' => 'Business Backup diary 3 · Petra Horvat Nimbuspoint · Nimbuspoint is a local business row for Nimbuspoint in Amsterdam, Netherlands. The amount on this row is 3603.00 EUR. It belongs on the Diary · Nimbuspoint book and is not reused by another application.',
                'attachment_ref' => 'Amsterdam File reference 3',
                'public_flag' => true
            ]
        );
        BusinessBackupDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Backup diary 4 · Nolan Silva Nimbuspoint · Nimbuspoint'],
            [
                'entry_title' => 'Business Backup diary 4 · Nolan Silva Nimbuspoint · Nimbuspoint',
                'happened_on' => '2026-12-26',
                'location_name' => 'Nolan Silva Nimbuspoint',
                'entry_body' => 'Business Backup diary 4 · Nolan Silva Nimbuspoint · Nimbuspoint is a local business row for Nimbuspoint in Amsterdam, Netherlands. The amount on this row is 3627.00 EUR. It belongs on the Diary · Nimbuspoint book and is not reused by another application.',
                'attachment_ref' => 'Amsterdam File reference 4',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-backup-open'],
            [
                'title' => 'How Nimbuspoint opens Business Backup',
                'excerpt' => 'Business Backup at Nimbuspoint is how a Amsterdam desk opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Nimbuspoint in Amsterdam runs Business Backup from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-backup-monday'],
            [
                'title' => 'Business Backup Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Backup, then Money · Nimbuspoint, then Diary · Nimbuspoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
