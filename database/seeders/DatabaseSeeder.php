<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicDashboardRecord;
use App\Models\ClinicDashboardParty;
use App\Models\ClinicDashboardCash;
use App\Models\ClinicDashboardCrew;
use App\Models\ClinicDashboardSupply;
use App\Models\ClinicDashboardDiary;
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
                'name' => 'Lanternyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000288',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-dashboard.test'],
            [
                'name' => 'Mateo Fernandes Lanternyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000002881',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-dashboard.test'],
            [
                'name' => 'Sofia Ibarra Lanternyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000002882',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanternyard',
            'legal_name' => 'Lanternyard Clinic Dashboard',
            'tagline' => 'Clinic Dashboard in Santiago',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '388 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000288',
            'company_email' => 'hello@clinic-dashboard.test',
            'whatsapp' => '5600000288',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'LANT-0288',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicDashboardRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Dashboard record 1 · Mateo Fernandes Lanternyard · Lanternyard'],
            [
                'chart_no' => 'Clinic Dashboard record 1 · Mateo Fernandes Lanternyard · Lanternyard',
                'clinician_name' => 'Mateo Fernandes Lanternyard',
                'fee_amount' => 712.00,
                'clinical_note' => 'Clinic Dashboard record 1 · Mateo Fernandes Lanternyard · Lanternyard is a healthcare row for Lanternyard in Santiago, Chile. The amount on this row is 712.00 CLP. It belongs on the Clinic Dashboard book and is not reused by another application.',
                'quantity_count' => 20,
                'window_start' => '2026-12-19 08:15:00'
            ]
        );
        ClinicDashboardRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Dashboard record 2 · Sofia Ibarra Lanternyard · Lanternyard'],
            [
                'chart_no' => 'Clinic Dashboard record 2 · Sofia Ibarra Lanternyard · Lanternyard',
                'clinician_name' => 'Sofia Ibarra Lanternyard',
                'fee_amount' => 736.00,
                'clinical_note' => 'Clinic Dashboard record 2 · Sofia Ibarra Lanternyard · Lanternyard is a healthcare row for Lanternyard in Santiago, Chile. The amount on this row is 736.00 CLP. It belongs on the Clinic Dashboard book and is not reused by another application.',
                'quantity_count' => 25,
                'window_start' => '2026-12-20 09:15:00'
            ]
        );
        ClinicDashboardRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Dashboard record 3 · Camila Fernandes Lanternyard · Lanternyard'],
            [
                'chart_no' => 'Clinic Dashboard record 3 · Camila Fernandes Lanternyard · Lanternyard',
                'clinician_name' => 'Camila Fernandes Lanternyard',
                'fee_amount' => 760.00,
                'clinical_note' => 'Clinic Dashboard record 3 · Camila Fernandes Lanternyard · Lanternyard is a healthcare row for Lanternyard in Santiago, Chile. The amount on this row is 760.00 CLP. It belongs on the Clinic Dashboard book and is not reused by another application.',
                'quantity_count' => 30,
                'window_start' => '2026-12-21 10:15:00'
            ]
        );
        ClinicDashboardRecord::query()->updateOrCreate(
            ['chart_no' => 'Clinic Dashboard record 4 · Andre Ibarra Lanternyard · Lanternyard'],
            [
                'chart_no' => 'Clinic Dashboard record 4 · Andre Ibarra Lanternyard · Lanternyard',
                'clinician_name' => 'Andre Ibarra Lanternyard',
                'fee_amount' => 784.00,
                'clinical_note' => 'Clinic Dashboard record 4 · Andre Ibarra Lanternyard · Lanternyard is a healthcare row for Lanternyard in Santiago, Chile. The amount on this row is 784.00 CLP. It belongs on the Clinic Dashboard book and is not reused by another application.',
                'quantity_count' => 35,
                'window_start' => '2026-12-22 11:15:00'
            ]
        );
        ClinicDashboardParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Dashboard party 1 · Lucia Fernandes Lanternyard · Lanternyard'],
            [
                'patient_name' => 'Clinic Dashboard party 1 · Lucia Fernandes Lanternyard · Lanternyard',
                'chart_no' => 'Santiago Chart 1',
                'visit_count' => 20,
                'balance_due' => 723.00,
                'consent_on_file' => true,
                'tax_amount' => 723.00
            ]
        );
        ClinicDashboardParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Dashboard party 2 · Diego Ibarra Lanternyard · Lanternyard'],
            [
                'patient_name' => 'Clinic Dashboard party 2 · Diego Ibarra Lanternyard · Lanternyard',
                'chart_no' => 'Santiago Chart 2',
                'visit_count' => 25,
                'balance_due' => 747.00,
                'consent_on_file' => false,
                'tax_amount' => 747.00
            ]
        );
        ClinicDashboardParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Dashboard party 3 · Valentina Fernandes Lanternyard · Lanternyard'],
            [
                'patient_name' => 'Clinic Dashboard party 3 · Valentina Fernandes Lanternyard · Lanternyard',
                'chart_no' => 'Santiago Chart 3',
                'visit_count' => 30,
                'balance_due' => 771.00,
                'consent_on_file' => true,
                'tax_amount' => 771.00
            ]
        );
        ClinicDashboardParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Dashboard party 4 · Noah Ibarra Lanternyard · Lanternyard'],
            [
                'patient_name' => 'Clinic Dashboard party 4 · Noah Ibarra Lanternyard · Lanternyard',
                'chart_no' => 'Santiago Chart 4',
                'visit_count' => 35,
                'balance_due' => 795.00,
                'consent_on_file' => false,
                'tax_amount' => 795.00
            ]
        );
        ClinicDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Dashboard cash 1 · Isabella Fernandes Lanternyard · Lanternyard'],
            [
                'reference_code' => 'Clinic Dashboard cash 1 · Isabella Fernandes Lanternyard · Lanternyard',
                'receipt_sent' => true,
                'late_fee' => 734.00,
                'issued_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'net_amount' => 734.00
            ]
        );
        ClinicDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Dashboard cash 2 · Leo Ibarra Lanternyard · Lanternyard'],
            [
                'reference_code' => 'Clinic Dashboard cash 2 · Leo Ibarra Lanternyard · Lanternyard',
                'receipt_sent' => false,
                'late_fee' => 758.00,
                'issued_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'net_amount' => 758.00
            ]
        );
        ClinicDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Dashboard cash 3 · Maya Fernandes Lanternyard · Lanternyard'],
            [
                'reference_code' => 'Clinic Dashboard cash 3 · Maya Fernandes Lanternyard · Lanternyard',
                'receipt_sent' => true,
                'late_fee' => 782.00,
                'issued_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'net_amount' => 782.00
            ]
        );
        ClinicDashboardCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Dashboard cash 4 · Owen Ibarra Lanternyard · Lanternyard'],
            [
                'reference_code' => 'Clinic Dashboard cash 4 · Owen Ibarra Lanternyard · Lanternyard',
                'receipt_sent' => false,
                'late_fee' => 806.00,
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'net_amount' => 806.00
            ]
        );
        ClinicDashboardCrew::query()->updateOrCreate(
            ['emergency_name' => 'Clinic Dashboard crew 1 · Mateo Fernandes Lanternyard · Lanternyard'],
            [
                'emergency_name' => 'Clinic Dashboard crew 1 · Mateo Fernandes Lanternyard · Lanternyard',
                'shift_name' => 'open',
                'hourly_rate' => 745.00,
                'hired_on' => '2026-12-19',
                'review_on' => '2026-12-19',
                'overtime_ok' => true
            ]
        );
        ClinicDashboardCrew::query()->updateOrCreate(
            ['emergency_name' => 'Clinic Dashboard crew 2 · Sofia Ibarra Lanternyard · Lanternyard'],
            [
                'emergency_name' => 'Clinic Dashboard crew 2 · Sofia Ibarra Lanternyard · Lanternyard',
                'shift_name' => 'mid',
                'hourly_rate' => 769.00,
                'hired_on' => '2026-12-20',
                'review_on' => '2026-12-20',
                'overtime_ok' => false
            ]
        );
        ClinicDashboardCrew::query()->updateOrCreate(
            ['emergency_name' => 'Clinic Dashboard crew 3 · Camila Fernandes Lanternyard · Lanternyard'],
            [
                'emergency_name' => 'Clinic Dashboard crew 3 · Camila Fernandes Lanternyard · Lanternyard',
                'shift_name' => 'close',
                'hourly_rate' => 793.00,
                'hired_on' => '2026-12-21',
                'review_on' => '2026-12-21',
                'overtime_ok' => true
            ]
        );
        ClinicDashboardCrew::query()->updateOrCreate(
            ['emergency_name' => 'Clinic Dashboard crew 4 · Andre Ibarra Lanternyard · Lanternyard'],
            [
                'emergency_name' => 'Clinic Dashboard crew 4 · Andre Ibarra Lanternyard · Lanternyard',
                'shift_name' => 'night',
                'hourly_rate' => 817.00,
                'hired_on' => '2026-12-22',
                'review_on' => '2026-12-22',
                'overtime_ok' => false
            ]
        );
        ClinicDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Dashboard supply 1 · Lucia Fernandes Lanternyard · Lanternyard'],
            [
                'sku_code' => 'Clinic Dashboard supply 1 · Lucia Fernandes Lanternyard · Lanternyard',
                'pack_qty' => 20,
                'preferred' => true,
                'min_order' => 20,
                'quality_ok' => true,
                'currency_code' => 'Santiago Currency 1'
            ]
        );
        ClinicDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Dashboard supply 2 · Diego Ibarra Lanternyard · Lanternyard'],
            [
                'sku_code' => 'Clinic Dashboard supply 2 · Diego Ibarra Lanternyard · Lanternyard',
                'pack_qty' => 25,
                'preferred' => false,
                'min_order' => 25,
                'quality_ok' => false,
                'currency_code' => 'Santiago Currency 2'
            ]
        );
        ClinicDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Dashboard supply 3 · Valentina Fernandes Lanternyard · Lanternyard'],
            [
                'sku_code' => 'Clinic Dashboard supply 3 · Valentina Fernandes Lanternyard · Lanternyard',
                'pack_qty' => 30,
                'preferred' => true,
                'min_order' => 30,
                'quality_ok' => true,
                'currency_code' => 'Santiago Currency 3'
            ]
        );
        ClinicDashboardSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Dashboard supply 4 · Noah Ibarra Lanternyard · Lanternyard'],
            [
                'sku_code' => 'Clinic Dashboard supply 4 · Noah Ibarra Lanternyard · Lanternyard',
                'pack_qty' => 35,
                'preferred' => false,
                'min_order' => 35,
                'quality_ok' => false,
                'currency_code' => 'Santiago Currency 4'
            ]
        );
        ClinicDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Dashboard diary 1 · Isabella Fernandes Lanternyard · Lanternyard'],
            [
                'location_name' => 'Clinic Dashboard diary 1 · Isabella Fernandes Lanternyard · Lanternyard',
                'follow_up_on' => '2026-12-19',
                'closed_flag' => true,
                'public_flag' => true,
                'diary_note' => 'Clinic Dashboard diary 1 · Isabella Fernandes Lanternyard · Lanternyard is a healthcare row for Lanternyard in Santiago, Chile. The amount on this row is 767.00 CLP. It belongs on the Diary · Lanternyard book and is not reused by another application.',
                'happened_at' => '2026-12-19 08:15:00'
            ]
        );
        ClinicDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Dashboard diary 2 · Leo Ibarra Lanternyard · Lanternyard'],
            [
                'location_name' => 'Clinic Dashboard diary 2 · Leo Ibarra Lanternyard · Lanternyard',
                'follow_up_on' => '2026-12-20',
                'closed_flag' => false,
                'public_flag' => false,
                'diary_note' => 'Clinic Dashboard diary 2 · Leo Ibarra Lanternyard · Lanternyard is a healthcare row for Lanternyard in Santiago, Chile. The amount on this row is 791.00 CLP. It belongs on the Diary · Lanternyard book and is not reused by another application.',
                'happened_at' => '2026-12-20 09:15:00'
            ]
        );
        ClinicDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Dashboard diary 3 · Maya Fernandes Lanternyard · Lanternyard'],
            [
                'location_name' => 'Clinic Dashboard diary 3 · Maya Fernandes Lanternyard · Lanternyard',
                'follow_up_on' => '2026-12-21',
                'closed_flag' => true,
                'public_flag' => true,
                'diary_note' => 'Clinic Dashboard diary 3 · Maya Fernandes Lanternyard · Lanternyard is a healthcare row for Lanternyard in Santiago, Chile. The amount on this row is 815.00 CLP. It belongs on the Diary · Lanternyard book and is not reused by another application.',
                'happened_at' => '2026-12-21 10:15:00'
            ]
        );
        ClinicDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Dashboard diary 4 · Owen Ibarra Lanternyard · Lanternyard'],
            [
                'location_name' => 'Clinic Dashboard diary 4 · Owen Ibarra Lanternyard · Lanternyard',
                'follow_up_on' => '2026-12-22',
                'closed_flag' => false,
                'public_flag' => false,
                'diary_note' => 'Clinic Dashboard diary 4 · Owen Ibarra Lanternyard · Lanternyard is a healthcare row for Lanternyard in Santiago, Chile. The amount on this row is 839.00 CLP. It belongs on the Diary · Lanternyard book and is not reused by another application.',
                'happened_at' => '2026-12-22 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-dashboard-open'],
            [
                'title' => 'How Lanternyard opens Clinic Dashboard',
                'excerpt' => 'For healthcare in Santiago, Lanternyard uses Clinic Dashboard instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Lanternyard in Santiago runs Clinic Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-dashboard-monday'],
            [
                'title' => 'Clinic Dashboard Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Dashboard, then Money · Lanternyard, then Diary · Lanternyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
