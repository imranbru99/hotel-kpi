<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelKpiRecord;
use App\Models\HotelKpiParty;
use App\Models\HotelKpiCash;
use App\Models\HotelKpiCrew;
use App\Models\HotelKpiSupply;
use App\Models\HotelKpiDiary;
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
                'name' => 'Goldenmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4600000573',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-kpi.test'],
            [
                'name' => 'Elena Keller Goldenmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+46000005731',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-kpi.test'],
            [
                'name' => 'Jonas Lind Goldenmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+46000005732',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldenmill',
            'legal_name' => 'Goldenmill Hotel KPI',
            'tagline' => 'Hotel KPI in Stockholm',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sweden',
            'city' => 'Stockholm',
            'currency' => 'SEK',
            'address' => '673 Drottninggatan, Stockholm, Sweden',
            'timezone' => 'Europe/Stockholm',
            'locale' => 'sv_SE',
            'company_phone' => '+4600000573',
            'company_email' => 'hello@hotel-kpi.test',
            'whatsapp' => '4600000573',
            'service_area' => 'Stockholm, Sweden',
            'tax_name' => 'Moms',
            'tax_rate' => '25',
            'invoice_prefix' => 'GOLD-0573',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelKpiRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel KPI record 1 · Elena Keller Goldenmill · Goldenmill'],
            [
                'folio_no' => 'Hotel KPI record 1 · Elena Keller Goldenmill · Goldenmill',
                'room_code' => 'Stockholm Room 1',
                'checked_in' => true,
                'priority_band' => 'low',
                'money_amount' => 1327.00,
                'sequence_no' => 35
            ]
        );
        HotelKpiRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel KPI record 2 · Jonas Lind Goldenmill · Goldenmill'],
            [
                'folio_no' => 'Hotel KPI record 2 · Jonas Lind Goldenmill · Goldenmill',
                'room_code' => 'Stockholm Room 2',
                'checked_in' => false,
                'priority_band' => 'normal',
                'money_amount' => 1351.00,
                'sequence_no' => 40
            ]
        );
        HotelKpiRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel KPI record 3 · Ines Keller Goldenmill · Goldenmill'],
            [
                'folio_no' => 'Hotel KPI record 3 · Ines Keller Goldenmill · Goldenmill',
                'room_code' => 'Stockholm Room 3',
                'checked_in' => true,
                'priority_band' => 'high',
                'money_amount' => 1375.00,
                'sequence_no' => 45
            ]
        );
        HotelKpiRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel KPI record 4 · Hugo Lind Goldenmill · Goldenmill'],
            [
                'folio_no' => 'Hotel KPI record 4 · Hugo Lind Goldenmill · Goldenmill',
                'room_code' => 'Stockholm Room 4',
                'checked_in' => false,
                'priority_band' => 'urgent',
                'money_amount' => 1399.00,
                'sequence_no' => 50
            ]
        );
        HotelKpiParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel KPI party 1 · Greta Keller Goldenmill · Goldenmill'],
            [
                'guest_name' => 'Hotel KPI party 1 · Greta Keller Goldenmill · Goldenmill',
                'folio_no' => 'Stockholm Folio 1',
                'nights' => 35,
                'due_on' => '2026-12-07',
                'source_name' => 'Greta Keller Goldenmill',
                'sequence_no' => 35
            ]
        );
        HotelKpiParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel KPI party 2 · Luca Lind Goldenmill · Goldenmill'],
            [
                'guest_name' => 'Hotel KPI party 2 · Luca Lind Goldenmill · Goldenmill',
                'folio_no' => 'Stockholm Folio 2',
                'nights' => 40,
                'due_on' => '2026-12-08',
                'source_name' => 'Luca Lind Goldenmill',
                'sequence_no' => 40
            ]
        );
        HotelKpiParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel KPI party 3 · Freya Keller Goldenmill · Goldenmill'],
            [
                'guest_name' => 'Hotel KPI party 3 · Freya Keller Goldenmill · Goldenmill',
                'folio_no' => 'Stockholm Folio 3',
                'nights' => 45,
                'due_on' => '2026-12-09',
                'source_name' => 'Freya Keller Goldenmill',
                'sequence_no' => 45
            ]
        );
        HotelKpiParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel KPI party 4 · Mateo Lind Goldenmill · Goldenmill'],
            [
                'guest_name' => 'Hotel KPI party 4 · Mateo Lind Goldenmill · Goldenmill',
                'folio_no' => 'Stockholm Folio 4',
                'nights' => 50,
                'due_on' => '2026-12-10',
                'source_name' => 'Mateo Lind Goldenmill',
                'sequence_no' => 50
            ]
        );
        HotelKpiCash::query()->updateOrCreate(
            ['money_title' => 'Hotel KPI cash 1 · Clara Keller Goldenmill · Goldenmill'],
            [
                'money_title' => 'Hotel KPI cash 1 · Clara Keller Goldenmill · Goldenmill',
                'due_on' => '2026-12-07',
                'tax_amount' => 1349.00,
                'reference_code' => 'Stockholm Reference 1',
                'late_fee' => 1349.00,
                'approved_flag' => true
            ]
        );
        HotelKpiCash::query()->updateOrCreate(
            ['money_title' => 'Hotel KPI cash 2 · Soren Lind Goldenmill · Goldenmill'],
            [
                'money_title' => 'Hotel KPI cash 2 · Soren Lind Goldenmill · Goldenmill',
                'due_on' => '2026-12-08',
                'tax_amount' => 1373.00,
                'reference_code' => 'Stockholm Reference 2',
                'late_fee' => 1373.00,
                'approved_flag' => false
            ]
        );
        HotelKpiCash::query()->updateOrCreate(
            ['money_title' => 'Hotel KPI cash 3 · Petra Keller Goldenmill · Goldenmill'],
            [
                'money_title' => 'Hotel KPI cash 3 · Petra Keller Goldenmill · Goldenmill',
                'due_on' => '2026-12-09',
                'tax_amount' => 1397.00,
                'reference_code' => 'Stockholm Reference 3',
                'late_fee' => 1397.00,
                'approved_flag' => true
            ]
        );
        HotelKpiCash::query()->updateOrCreate(
            ['money_title' => 'Hotel KPI cash 4 · Nolan Lind Goldenmill · Goldenmill'],
            [
                'money_title' => 'Hotel KPI cash 4 · Nolan Lind Goldenmill · Goldenmill',
                'due_on' => '2026-12-10',
                'tax_amount' => 1421.00,
                'reference_code' => 'Stockholm Reference 4',
                'late_fee' => 1421.00,
                'approved_flag' => false
            ]
        );
        HotelKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel KPI crew 1 · Elena Keller Goldenmill · Goldenmill'],
            [
                'crew_name' => 'Hotel KPI crew 1 · Elena Keller Goldenmill · Goldenmill',
                'hourly_rate' => 1360.00,
                'active_crew' => true,
                'skill_name' => 'Elena Keller Goldenmill',
                'review_on' => '2026-12-07',
                'emergency_name' => 'Elena Keller Goldenmill'
            ]
        );
        HotelKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel KPI crew 2 · Jonas Lind Goldenmill · Goldenmill'],
            [
                'crew_name' => 'Hotel KPI crew 2 · Jonas Lind Goldenmill · Goldenmill',
                'hourly_rate' => 1384.00,
                'active_crew' => false,
                'skill_name' => 'Jonas Lind Goldenmill',
                'review_on' => '2026-12-08',
                'emergency_name' => 'Jonas Lind Goldenmill'
            ]
        );
        HotelKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel KPI crew 3 · Ines Keller Goldenmill · Goldenmill'],
            [
                'crew_name' => 'Hotel KPI crew 3 · Ines Keller Goldenmill · Goldenmill',
                'hourly_rate' => 1408.00,
                'active_crew' => true,
                'skill_name' => 'Ines Keller Goldenmill',
                'review_on' => '2026-12-09',
                'emergency_name' => 'Ines Keller Goldenmill'
            ]
        );
        HotelKpiCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel KPI crew 4 · Hugo Lind Goldenmill · Goldenmill'],
            [
                'crew_name' => 'Hotel KPI crew 4 · Hugo Lind Goldenmill · Goldenmill',
                'hourly_rate' => 1432.00,
                'active_crew' => false,
                'skill_name' => 'Hugo Lind Goldenmill',
                'review_on' => '2026-12-10',
                'emergency_name' => 'Hugo Lind Goldenmill'
            ]
        );
        HotelKpiSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel KPI supply 1 · Greta Keller Goldenmill · Goldenmill'],
            [
                'supplier_name' => 'Hotel KPI supply 1 · Greta Keller Goldenmill · Goldenmill',
                'last_cost' => 1371.00,
                'lead_days' => 35,
                'next_delivery' => '2026-12-07',
                'quality_ok' => true,
                'currency_code' => 'Stockholm Currency 1'
            ]
        );
        HotelKpiSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel KPI supply 2 · Luca Lind Goldenmill · Goldenmill'],
            [
                'supplier_name' => 'Hotel KPI supply 2 · Luca Lind Goldenmill · Goldenmill',
                'last_cost' => 1395.00,
                'lead_days' => 40,
                'next_delivery' => '2026-12-08',
                'quality_ok' => false,
                'currency_code' => 'Stockholm Currency 2'
            ]
        );
        HotelKpiSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel KPI supply 3 · Freya Keller Goldenmill · Goldenmill'],
            [
                'supplier_name' => 'Hotel KPI supply 3 · Freya Keller Goldenmill · Goldenmill',
                'last_cost' => 1419.00,
                'lead_days' => 45,
                'next_delivery' => '2026-12-09',
                'quality_ok' => true,
                'currency_code' => 'Stockholm Currency 3'
            ]
        );
        HotelKpiSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel KPI supply 4 · Mateo Lind Goldenmill · Goldenmill'],
            [
                'supplier_name' => 'Hotel KPI supply 4 · Mateo Lind Goldenmill · Goldenmill',
                'last_cost' => 1443.00,
                'lead_days' => 50,
                'next_delivery' => '2026-12-10',
                'quality_ok' => false,
                'currency_code' => 'Stockholm Currency 4'
            ]
        );
        HotelKpiDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel KPI diary 1 · Clara Keller Goldenmill · Goldenmill'],
            [
                'entry_title' => 'Hotel KPI diary 1 · Clara Keller Goldenmill · Goldenmill',
                'location_name' => 'Clara Keller Goldenmill',
                'closed_flag' => true,
                'severity' => 'info',
                'minutes_spent' => 35,
                'public_flag' => true
            ]
        );
        HotelKpiDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel KPI diary 2 · Soren Lind Goldenmill · Goldenmill'],
            [
                'entry_title' => 'Hotel KPI diary 2 · Soren Lind Goldenmill · Goldenmill',
                'location_name' => 'Soren Lind Goldenmill',
                'closed_flag' => false,
                'severity' => 'watch',
                'minutes_spent' => 40,
                'public_flag' => false
            ]
        );
        HotelKpiDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel KPI diary 3 · Petra Keller Goldenmill · Goldenmill'],
            [
                'entry_title' => 'Hotel KPI diary 3 · Petra Keller Goldenmill · Goldenmill',
                'location_name' => 'Petra Keller Goldenmill',
                'closed_flag' => true,
                'severity' => 'act',
                'minutes_spent' => 45,
                'public_flag' => true
            ]
        );
        HotelKpiDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel KPI diary 4 · Nolan Lind Goldenmill · Goldenmill'],
            [
                'entry_title' => 'Hotel KPI diary 4 · Nolan Lind Goldenmill · Goldenmill',
                'location_name' => 'Nolan Lind Goldenmill',
                'closed_flag' => false,
                'severity' => 'stop',
                'minutes_spent' => 50,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-kpi-open'],
            [
                'title' => 'How Goldenmill opens Hotel KPI',
                'excerpt' => 'Open Goldenmill when the hotel in Stockholm needs Hotel KPI handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Goldenmill in Stockholm runs Hotel KPI from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-kpi-monday'],
            [
                'title' => 'Hotel KPI Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel KPI, then Money · Goldenmill, then Diary · Goldenmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
