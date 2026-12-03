<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManufacturingIntegrationRecord;
use App\Models\ManufacturingIntegrationParty;
use App\Models\ManufacturingIntegrationCash;
use App\Models\ManufacturingIntegrationCrew;
use App\Models\ManufacturingIntegrationSupply;
use App\Models\ManufacturingIntegrationDiary;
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
                'name' => 'Metroforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000219',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manufacturing-integration.test'],
            [
                'name' => 'Hana Wong Metroforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000002191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manufacturing-integration.test'],
            [
                'name' => 'Kenji Chen Metroforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000002192',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metroforge',
            'legal_name' => 'Metroforge Manufacturing Integration',
            'tagline' => 'Manufacturing Integration in Osaka',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '319 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000219',
            'company_email' => 'hello@manufacturing-integration.test',
            'whatsapp' => '8100000219',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'METR-0219',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManufacturingIntegrationRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Integration record 1 · Hana Wong Metroforge · Metroforge'],
            [
                'work_order_no' => 'Manufacturing Integration record 1 · Hana Wong Metroforge · Metroforge',
                'batch_code' => 'Osaka Batch 1',
                'qty_good' => 41,
                'due_on' => '2026-12-04',
                'money_amount' => 4201.00,
                'renewal_on' => '2026-12-04'
            ]
        );
        ManufacturingIntegrationRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Integration record 2 · Kenji Chen Metroforge · Metroforge'],
            [
                'work_order_no' => 'Manufacturing Integration record 2 · Kenji Chen Metroforge · Metroforge',
                'batch_code' => 'Osaka Batch 2',
                'qty_good' => 46,
                'due_on' => '2026-12-05',
                'money_amount' => 4225.00,
                'renewal_on' => '2026-12-05'
            ]
        );
        ManufacturingIntegrationRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Integration record 3 · Mei Wong Metroforge · Metroforge'],
            [
                'work_order_no' => 'Manufacturing Integration record 3 · Mei Wong Metroforge · Metroforge',
                'batch_code' => 'Osaka Batch 3',
                'qty_good' => 51,
                'due_on' => '2026-12-06',
                'money_amount' => 4249.00,
                'renewal_on' => '2026-12-06'
            ]
        );
        ManufacturingIntegrationRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Integration record 4 · Sora Chen Metroforge · Metroforge'],
            [
                'work_order_no' => 'Manufacturing Integration record 4 · Sora Chen Metroforge · Metroforge',
                'batch_code' => 'Osaka Batch 4',
                'qty_good' => 56,
                'due_on' => '2026-12-07',
                'money_amount' => 4273.00,
                'renewal_on' => '2026-12-07'
            ]
        );
        ManufacturingIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Integration party 1 · Minh Wong Metroforge · Metroforge'],
            [
                'account_name' => 'Manufacturing Integration party 1 · Minh Wong Metroforge · Metroforge',
                'contact_name' => 'Minh Wong Metroforge',
                'city_name' => 'Minh Wong Metroforge',
                'priority_band' => 'low',
                'window_end' => '2026-12-04 08:15:00',
                'condition_note' => 'Manufacturing Integration party 1 · Minh Wong Metroforge · Metroforge is a manufacturing row for Metroforge in Osaka, Japan. The amount on this row is 4212.00 JPY. It belongs on the Accounts · Manufacturing Integration book and is not reused by another application.'
            ]
        );
        ManufacturingIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Integration party 2 · Aya Chen Metroforge · Metroforge'],
            [
                'account_name' => 'Manufacturing Integration party 2 · Aya Chen Metroforge · Metroforge',
                'contact_name' => 'Aya Chen Metroforge',
                'city_name' => 'Aya Chen Metroforge',
                'priority_band' => 'normal',
                'window_end' => '2026-12-05 09:15:00',
                'condition_note' => 'Manufacturing Integration party 2 · Aya Chen Metroforge · Metroforge is a manufacturing row for Metroforge in Osaka, Japan. The amount on this row is 4236.00 JPY. It belongs on the Accounts · Manufacturing Integration book and is not reused by another application.'
            ]
        );
        ManufacturingIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Integration party 3 · Wei Wong Metroforge · Metroforge'],
            [
                'account_name' => 'Manufacturing Integration party 3 · Wei Wong Metroforge · Metroforge',
                'contact_name' => 'Wei Wong Metroforge',
                'city_name' => 'Wei Wong Metroforge',
                'priority_band' => 'high',
                'window_end' => '2026-12-06 10:15:00',
                'condition_note' => 'Manufacturing Integration party 3 · Wei Wong Metroforge · Metroforge is a manufacturing row for Metroforge in Osaka, Japan. The amount on this row is 4260.00 JPY. It belongs on the Accounts · Manufacturing Integration book and is not reused by another application.'
            ]
        );
        ManufacturingIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Integration party 4 · Haruto Chen Metroforge · Metroforge'],
            [
                'account_name' => 'Manufacturing Integration party 4 · Haruto Chen Metroforge · Metroforge',
                'contact_name' => 'Haruto Chen Metroforge',
                'city_name' => 'Haruto Chen Metroforge',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-07 11:15:00',
                'condition_note' => 'Manufacturing Integration party 4 · Haruto Chen Metroforge · Metroforge is a manufacturing row for Metroforge in Osaka, Japan. The amount on this row is 4284.00 JPY. It belongs on the Accounts · Manufacturing Integration book and is not reused by another application.'
            ]
        );
        ManufacturingIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Integration cash 1 · Linh Wong Metroforge · Metroforge'],
            [
                'payer_name' => 'Manufacturing Integration cash 1 · Linh Wong Metroforge · Metroforge',
                'due_on' => '2026-12-04',
                'tax_amount' => 4223.00,
                'reference_code' => 'Osaka Reference 1',
                'chase_on' => '2026-12-04',
                'receipt_sent' => true
            ]
        );
        ManufacturingIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Integration cash 2 · Jiwoo Chen Metroforge · Metroforge'],
            [
                'payer_name' => 'Manufacturing Integration cash 2 · Jiwoo Chen Metroforge · Metroforge',
                'due_on' => '2026-12-05',
                'tax_amount' => 4247.00,
                'reference_code' => 'Osaka Reference 2',
                'chase_on' => '2026-12-05',
                'receipt_sent' => false
            ]
        );
        ManufacturingIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Integration cash 3 · An Wong Metroforge · Metroforge'],
            [
                'payer_name' => 'Manufacturing Integration cash 3 · An Wong Metroforge · Metroforge',
                'due_on' => '2026-12-06',
                'tax_amount' => 4271.00,
                'reference_code' => 'Osaka Reference 3',
                'chase_on' => '2026-12-06',
                'receipt_sent' => true
            ]
        );
        ManufacturingIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Integration cash 4 · Riku Chen Metroforge · Metroforge'],
            [
                'payer_name' => 'Manufacturing Integration cash 4 · Riku Chen Metroforge · Metroforge',
                'due_on' => '2026-12-07',
                'tax_amount' => 4295.00,
                'reference_code' => 'Osaka Reference 4',
                'chase_on' => '2026-12-07',
                'receipt_sent' => false
            ]
        );
        ManufacturingIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Integration crew 1 · Hana Wong Metroforge · Metroforge'],
            [
                'role_title' => 'Manufacturing Integration crew 1 · Hana Wong Metroforge · Metroforge',
                'hourly_rate' => 4234.00,
                'active_crew' => true,
                'station_name' => 'Hana Wong Metroforge',
                'overtime_ok' => true,
                'crew_note' => 'Manufacturing Integration crew 1 · Hana Wong Metroforge · Metroforge is a manufacturing row for Metroforge in Osaka, Japan. The amount on this row is 4234.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.'
            ]
        );
        ManufacturingIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Integration crew 2 · Kenji Chen Metroforge · Metroforge'],
            [
                'role_title' => 'Manufacturing Integration crew 2 · Kenji Chen Metroforge · Metroforge',
                'hourly_rate' => 4258.00,
                'active_crew' => false,
                'station_name' => 'Kenji Chen Metroforge',
                'overtime_ok' => false,
                'crew_note' => 'Manufacturing Integration crew 2 · Kenji Chen Metroforge · Metroforge is a manufacturing row for Metroforge in Osaka, Japan. The amount on this row is 4258.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.'
            ]
        );
        ManufacturingIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Integration crew 3 · Mei Wong Metroforge · Metroforge'],
            [
                'role_title' => 'Manufacturing Integration crew 3 · Mei Wong Metroforge · Metroforge',
                'hourly_rate' => 4282.00,
                'active_crew' => true,
                'station_name' => 'Mei Wong Metroforge',
                'overtime_ok' => true,
                'crew_note' => 'Manufacturing Integration crew 3 · Mei Wong Metroforge · Metroforge is a manufacturing row for Metroforge in Osaka, Japan. The amount on this row is 4282.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.'
            ]
        );
        ManufacturingIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Integration crew 4 · Sora Chen Metroforge · Metroforge'],
            [
                'role_title' => 'Manufacturing Integration crew 4 · Sora Chen Metroforge · Metroforge',
                'hourly_rate' => 4306.00,
                'active_crew' => false,
                'station_name' => 'Sora Chen Metroforge',
                'overtime_ok' => false,
                'crew_note' => 'Manufacturing Integration crew 4 · Sora Chen Metroforge · Metroforge is a manufacturing row for Metroforge in Osaka, Japan. The amount on this row is 4306.00 JPY. It belongs on the Crew · Osaka book and is not reused by another application.'
            ]
        );
        ManufacturingIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Integration supply 1 · Minh Wong Metroforge · Metroforge'],
            [
                'item_name' => 'Manufacturing Integration supply 1 · Minh Wong Metroforge · Metroforge',
                'last_cost' => 4245.00,
                'lead_days' => 41,
                'next_delivery' => '2026-12-04',
                'min_order' => 41,
                'warehouse_name' => 'Minh Wong Metroforge'
            ]
        );
        ManufacturingIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Integration supply 2 · Aya Chen Metroforge · Metroforge'],
            [
                'item_name' => 'Manufacturing Integration supply 2 · Aya Chen Metroforge · Metroforge',
                'last_cost' => 4269.00,
                'lead_days' => 46,
                'next_delivery' => '2026-12-05',
                'min_order' => 46,
                'warehouse_name' => 'Aya Chen Metroforge'
            ]
        );
        ManufacturingIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Integration supply 3 · Wei Wong Metroforge · Metroforge'],
            [
                'item_name' => 'Manufacturing Integration supply 3 · Wei Wong Metroforge · Metroforge',
                'last_cost' => 4293.00,
                'lead_days' => 51,
                'next_delivery' => '2026-12-06',
                'min_order' => 51,
                'warehouse_name' => 'Wei Wong Metroforge'
            ]
        );
        ManufacturingIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Integration supply 4 · Haruto Chen Metroforge · Metroforge'],
            [
                'item_name' => 'Manufacturing Integration supply 4 · Haruto Chen Metroforge · Metroforge',
                'last_cost' => 4317.00,
                'lead_days' => 56,
                'next_delivery' => '2026-12-07',
                'min_order' => 56,
                'warehouse_name' => 'Haruto Chen Metroforge'
            ]
        );
        ManufacturingIntegrationDiary::query()->updateOrCreate(
            ['location_name' => 'Manufacturing Integration diary 1 · Linh Wong Metroforge · Metroforge'],
            [
                'location_name' => 'Manufacturing Integration diary 1 · Linh Wong Metroforge · Metroforge',
                'closed_flag' => true,
                'severity' => 'info',
                'witness_name' => 'Linh Wong Metroforge',
                'attachment_ref' => 'Osaka File reference 1',
                'happened_on' => '2026-12-04'
            ]
        );
        ManufacturingIntegrationDiary::query()->updateOrCreate(
            ['location_name' => 'Manufacturing Integration diary 2 · Jiwoo Chen Metroforge · Metroforge'],
            [
                'location_name' => 'Manufacturing Integration diary 2 · Jiwoo Chen Metroforge · Metroforge',
                'closed_flag' => false,
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Chen Metroforge',
                'attachment_ref' => 'Osaka File reference 2',
                'happened_on' => '2026-12-05'
            ]
        );
        ManufacturingIntegrationDiary::query()->updateOrCreate(
            ['location_name' => 'Manufacturing Integration diary 3 · An Wong Metroforge · Metroforge'],
            [
                'location_name' => 'Manufacturing Integration diary 3 · An Wong Metroforge · Metroforge',
                'closed_flag' => true,
                'severity' => 'act',
                'witness_name' => 'An Wong Metroforge',
                'attachment_ref' => 'Osaka File reference 3',
                'happened_on' => '2026-12-06'
            ]
        );
        ManufacturingIntegrationDiary::query()->updateOrCreate(
            ['location_name' => 'Manufacturing Integration diary 4 · Riku Chen Metroforge · Metroforge'],
            [
                'location_name' => 'Manufacturing Integration diary 4 · Riku Chen Metroforge · Metroforge',
                'closed_flag' => false,
                'severity' => 'stop',
                'witness_name' => 'Riku Chen Metroforge',
                'attachment_ref' => 'Osaka File reference 4',
                'happened_on' => '2026-12-07'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manufacturing-integration-open'],
            [
                'title' => 'How Metroforge opens Manufacturing Integration',
                'excerpt' => 'Metroforge keeps Manufacturing Integration on one screen so a manufacturing team in Osaka can see jobs, stock, and cash together.',
                'body' => 'Metroforge in Osaka runs Manufacturing Integration from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manufacturing-integration-monday'],
            [
                'title' => 'Manufacturing Integration Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Manufacturing Integration, then Money · Metroforge, then Diary · Metroforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
