<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PurchaseOrderPropertyRecord;
use App\Models\PurchaseOrderPropertyParty;
use App\Models\PurchaseOrderPropertyCash;
use App\Models\PurchaseOrderPropertyCrew;
use App\Models\PurchaseOrderPropertySupply;
use App\Models\PurchaseOrderPropertyDiary;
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
                'name' => 'Silvertable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5200000422',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@purchase-order-property.test'],
            [
                'name' => 'Mateo Costa Silvertable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+52000004221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@purchase-order-property.test'],
            [
                'name' => 'Sofia Almeida Silvertable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+52000004222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silvertable',
            'legal_name' => 'Silvertable Purchase Order Property',
            'tagline' => 'Purchase Order Property in Mexico City',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Mexico',
            'city' => 'Mexico City',
            'currency' => 'MXN',
            'address' => '522 Avenida Reforma, Mexico City, Mexico',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es_MX',
            'company_phone' => '+5200000422',
            'company_email' => 'hello@purchase-order-property.test',
            'whatsapp' => '5200000422',
            'service_area' => 'Mexico City, Mexico',
            'tax_name' => 'IVA',
            'tax_rate' => '16',
            'invoice_prefix' => 'SILV-0422',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PurchaseOrderPropertyRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Property record 1 · Mateo Costa Silvertable · Silvertable'],
            [
                'po_number' => 'Purchase Order Property record 1 · Mateo Costa Silvertable · Silvertable',
                'vendor_name' => 'Mateo Costa Silvertable',
                'needed_by' => '2026-12-18',
                'due_on' => '2026-12-18',
                'handler_name' => 'Mateo Costa Silvertable',
                'tax_amount' => 3258.00
            ]
        );
        PurchaseOrderPropertyRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Property record 2 · Sofia Almeida Silvertable · Silvertable'],
            [
                'po_number' => 'Purchase Order Property record 2 · Sofia Almeida Silvertable · Silvertable',
                'vendor_name' => 'Sofia Almeida Silvertable',
                'needed_by' => '2026-12-19',
                'due_on' => '2026-12-19',
                'handler_name' => 'Sofia Almeida Silvertable',
                'tax_amount' => 3282.00
            ]
        );
        PurchaseOrderPropertyRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Property record 3 · Camila Costa Silvertable · Silvertable'],
            [
                'po_number' => 'Purchase Order Property record 3 · Camila Costa Silvertable · Silvertable',
                'vendor_name' => 'Camila Costa Silvertable',
                'needed_by' => '2026-12-20',
                'due_on' => '2026-12-20',
                'handler_name' => 'Camila Costa Silvertable',
                'tax_amount' => 3306.00
            ]
        );
        PurchaseOrderPropertyRecord::query()->updateOrCreate(
            ['po_number' => 'Purchase Order Property record 4 · Andre Almeida Silvertable · Silvertable'],
            [
                'po_number' => 'Purchase Order Property record 4 · Andre Almeida Silvertable · Silvertable',
                'vendor_name' => 'Andre Almeida Silvertable',
                'needed_by' => '2026-12-21',
                'due_on' => '2026-12-21',
                'handler_name' => 'Andre Almeida Silvertable',
                'tax_amount' => 3330.00
            ]
        );
        PurchaseOrderPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Property party 1 · Lucia Costa Silvertable · Silvertable'],
            [
                'account_name' => 'Purchase Order Property party 1 · Lucia Costa Silvertable · Silvertable',
                'contact_name' => 'Lucia Costa Silvertable',
                'since_on' => '2026-12-18',
                'location_name' => 'Lucia Costa Silvertable',
                'money_amount' => 3269.00,
                'approved_flag' => true
            ]
        );
        PurchaseOrderPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Property party 2 · Diego Almeida Silvertable · Silvertable'],
            [
                'account_name' => 'Purchase Order Property party 2 · Diego Almeida Silvertable · Silvertable',
                'contact_name' => 'Diego Almeida Silvertable',
                'since_on' => '2026-12-19',
                'location_name' => 'Diego Almeida Silvertable',
                'money_amount' => 3293.00,
                'approved_flag' => false
            ]
        );
        PurchaseOrderPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Property party 3 · Valentina Costa Silvertable · Silvertable'],
            [
                'account_name' => 'Purchase Order Property party 3 · Valentina Costa Silvertable · Silvertable',
                'contact_name' => 'Valentina Costa Silvertable',
                'since_on' => '2026-12-20',
                'location_name' => 'Valentina Costa Silvertable',
                'money_amount' => 3317.00,
                'approved_flag' => true
            ]
        );
        PurchaseOrderPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Purchase Order Property party 4 · Noah Almeida Silvertable · Silvertable'],
            [
                'account_name' => 'Purchase Order Property party 4 · Noah Almeida Silvertable · Silvertable',
                'contact_name' => 'Noah Almeida Silvertable',
                'since_on' => '2026-12-21',
                'location_name' => 'Noah Almeida Silvertable',
                'money_amount' => 3341.00,
                'approved_flag' => false
            ]
        );
        PurchaseOrderPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Purchase Order Property cash 1 · Isabella Costa Silvertable · Silvertable'],
            [
                'currency_code' => 'Purchase Order Property cash 1 · Isabella Costa Silvertable · Silvertable',
                'late_fee' => 3280.00,
                'approved_flag' => true,
                'money_note' => 'Purchase Order Property cash 1 · Isabella Costa Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3280.00 MXN. It belongs on the Money · Silvertable book and is not reused by another application.',
                'net_amount' => 3280.00,
                'paid_amount' => 3280.00
            ]
        );
        PurchaseOrderPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Purchase Order Property cash 2 · Leo Almeida Silvertable · Silvertable'],
            [
                'currency_code' => 'Purchase Order Property cash 2 · Leo Almeida Silvertable · Silvertable',
                'late_fee' => 3304.00,
                'approved_flag' => false,
                'money_note' => 'Purchase Order Property cash 2 · Leo Almeida Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3304.00 MXN. It belongs on the Money · Silvertable book and is not reused by another application.',
                'net_amount' => 3304.00,
                'paid_amount' => 3304.00
            ]
        );
        PurchaseOrderPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Purchase Order Property cash 3 · Maya Costa Silvertable · Silvertable'],
            [
                'currency_code' => 'Purchase Order Property cash 3 · Maya Costa Silvertable · Silvertable',
                'late_fee' => 3328.00,
                'approved_flag' => true,
                'money_note' => 'Purchase Order Property cash 3 · Maya Costa Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3328.00 MXN. It belongs on the Money · Silvertable book and is not reused by another application.',
                'net_amount' => 3328.00,
                'paid_amount' => 3328.00
            ]
        );
        PurchaseOrderPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Purchase Order Property cash 4 · Owen Almeida Silvertable · Silvertable'],
            [
                'currency_code' => 'Purchase Order Property cash 4 · Owen Almeida Silvertable · Silvertable',
                'late_fee' => 3352.00,
                'approved_flag' => false,
                'money_note' => 'Purchase Order Property cash 4 · Owen Almeida Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3352.00 MXN. It belongs on the Money · Silvertable book and is not reused by another application.',
                'net_amount' => 3352.00,
                'paid_amount' => 3352.00
            ]
        );
        PurchaseOrderPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Purchase Order Property crew 1 · Mateo Costa Silvertable · Silvertable'],
            [
                'station_name' => 'Purchase Order Property crew 1 · Mateo Costa Silvertable · Silvertable',
                'skill_name' => 'Mateo Costa Silvertable',
                'emergency_name' => 'Mateo Costa Silvertable',
                'hired_on' => '2026-12-18',
                'hours_week' => 64,
                'active_crew' => true
            ]
        );
        PurchaseOrderPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Purchase Order Property crew 2 · Sofia Almeida Silvertable · Silvertable'],
            [
                'station_name' => 'Purchase Order Property crew 2 · Sofia Almeida Silvertable · Silvertable',
                'skill_name' => 'Sofia Almeida Silvertable',
                'emergency_name' => 'Sofia Almeida Silvertable',
                'hired_on' => '2026-12-19',
                'hours_week' => 69,
                'active_crew' => false
            ]
        );
        PurchaseOrderPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Purchase Order Property crew 3 · Camila Costa Silvertable · Silvertable'],
            [
                'station_name' => 'Purchase Order Property crew 3 · Camila Costa Silvertable · Silvertable',
                'skill_name' => 'Camila Costa Silvertable',
                'emergency_name' => 'Camila Costa Silvertable',
                'hired_on' => '2026-12-20',
                'hours_week' => 74,
                'active_crew' => true
            ]
        );
        PurchaseOrderPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Purchase Order Property crew 4 · Andre Almeida Silvertable · Silvertable'],
            [
                'station_name' => 'Purchase Order Property crew 4 · Andre Almeida Silvertable · Silvertable',
                'skill_name' => 'Andre Almeida Silvertable',
                'emergency_name' => 'Andre Almeida Silvertable',
                'hired_on' => '2026-12-21',
                'hours_week' => 79,
                'active_crew' => false
            ]
        );
        PurchaseOrderPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Purchase Order Property supply 1 · Lucia Costa Silvertable · Silvertable'],
            [
                'contact_name' => 'Purchase Order Property supply 1 · Lucia Costa Silvertable · Silvertable',
                'min_order' => 64,
                'warehouse_name' => 'Lucia Costa Silvertable',
                'supply_note' => 'Purchase Order Property supply 1 · Lucia Costa Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3302.00 MXN. It belongs on the Suppliers · Purchase Order Property book and is not reused by another application.',
                'lead_days' => 64,
                'preferred' => true
            ]
        );
        PurchaseOrderPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Purchase Order Property supply 2 · Diego Almeida Silvertable · Silvertable'],
            [
                'contact_name' => 'Purchase Order Property supply 2 · Diego Almeida Silvertable · Silvertable',
                'min_order' => 69,
                'warehouse_name' => 'Diego Almeida Silvertable',
                'supply_note' => 'Purchase Order Property supply 2 · Diego Almeida Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3326.00 MXN. It belongs on the Suppliers · Purchase Order Property book and is not reused by another application.',
                'lead_days' => 69,
                'preferred' => false
            ]
        );
        PurchaseOrderPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Purchase Order Property supply 3 · Valentina Costa Silvertable · Silvertable'],
            [
                'contact_name' => 'Purchase Order Property supply 3 · Valentina Costa Silvertable · Silvertable',
                'min_order' => 74,
                'warehouse_name' => 'Valentina Costa Silvertable',
                'supply_note' => 'Purchase Order Property supply 3 · Valentina Costa Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3350.00 MXN. It belongs on the Suppliers · Purchase Order Property book and is not reused by another application.',
                'lead_days' => 74,
                'preferred' => true
            ]
        );
        PurchaseOrderPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Purchase Order Property supply 4 · Noah Almeida Silvertable · Silvertable'],
            [
                'contact_name' => 'Purchase Order Property supply 4 · Noah Almeida Silvertable · Silvertable',
                'min_order' => 79,
                'warehouse_name' => 'Noah Almeida Silvertable',
                'supply_note' => 'Purchase Order Property supply 4 · Noah Almeida Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3374.00 MXN. It belongs on the Suppliers · Purchase Order Property book and is not reused by another application.',
                'lead_days' => 79,
                'preferred' => false
            ]
        );
        PurchaseOrderPropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Purchase Order Property diary 1 · Isabella Costa Silvertable · Silvertable'],
            [
                'witness_name' => 'Purchase Order Property diary 1 · Isabella Costa Silvertable · Silvertable',
                'next_step' => 'Mexico City Next step 1',
                'diary_note' => 'Purchase Order Property diary 1 · Isabella Costa Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3313.00 MXN. It belongs on the Diary · Silvertable book and is not reused by another application.',
                'closed_flag' => true,
                'entry_body' => 'Purchase Order Property diary 1 · Isabella Costa Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3313.00 MXN. It belongs on the Diary · Silvertable book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        PurchaseOrderPropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Purchase Order Property diary 2 · Leo Almeida Silvertable · Silvertable'],
            [
                'witness_name' => 'Purchase Order Property diary 2 · Leo Almeida Silvertable · Silvertable',
                'next_step' => 'Mexico City Next step 2',
                'diary_note' => 'Purchase Order Property diary 2 · Leo Almeida Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3337.00 MXN. It belongs on the Diary · Silvertable book and is not reused by another application.',
                'closed_flag' => false,
                'entry_body' => 'Purchase Order Property diary 2 · Leo Almeida Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3337.00 MXN. It belongs on the Diary · Silvertable book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        PurchaseOrderPropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Purchase Order Property diary 3 · Maya Costa Silvertable · Silvertable'],
            [
                'witness_name' => 'Purchase Order Property diary 3 · Maya Costa Silvertable · Silvertable',
                'next_step' => 'Mexico City Next step 3',
                'diary_note' => 'Purchase Order Property diary 3 · Maya Costa Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3361.00 MXN. It belongs on the Diary · Silvertable book and is not reused by another application.',
                'closed_flag' => true,
                'entry_body' => 'Purchase Order Property diary 3 · Maya Costa Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3361.00 MXN. It belongs on the Diary · Silvertable book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        PurchaseOrderPropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Purchase Order Property diary 4 · Owen Almeida Silvertable · Silvertable'],
            [
                'witness_name' => 'Purchase Order Property diary 4 · Owen Almeida Silvertable · Silvertable',
                'next_step' => 'Mexico City Next step 4',
                'diary_note' => 'Purchase Order Property diary 4 · Owen Almeida Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3385.00 MXN. It belongs on the Diary · Silvertable book and is not reused by another application.',
                'closed_flag' => false,
                'entry_body' => 'Purchase Order Property diary 4 · Owen Almeida Silvertable · Silvertable is a real estate row for Silvertable in Mexico City, Mexico. The amount on this row is 3385.00 MXN. It belongs on the Diary · Silvertable book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'purchase-order-property-open'],
            [
                'title' => 'How Silvertable opens Purchase Order Property',
                'excerpt' => 'Mexico City is where Silvertable put Purchase Order Property. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Silvertable in Mexico City runs Purchase Order Property from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'purchase-order-property-monday'],
            [
                'title' => 'Purchase Order Property Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Purchase Order Property, then Money · Silvertable, then Diary · Silvertable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
