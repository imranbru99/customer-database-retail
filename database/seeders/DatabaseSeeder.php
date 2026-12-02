<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerDatabaseRetailRecord;
use App\Models\CustomerDatabaseRetailParty;
use App\Models\CustomerDatabaseRetailCash;
use App\Models\CustomerDatabaseRetailCrew;
use App\Models\CustomerDatabaseRetailSupply;
use App\Models\CustomerDatabaseRetailDiary;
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
                'name' => 'Grovelane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000033',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@customer-database-retail.test'],
            [
                'name' => 'Amara Diallo Grovelane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000000331',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@customer-database-retail.test'],
            [
                'name' => 'Chika Bello Grovelane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000000332',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Grovelane',
            'legal_name' => 'Grovelane Customer Database Retail',
            'tagline' => 'Customer Database Retail in Johannesburg',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '133 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000033',
            'company_email' => 'hello@customer-database-retail.test',
            'whatsapp' => '2700000033',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'GROV-0033',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CustomerDatabaseRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Database Retail record 1 · Amara Diallo · Grovelane'],
            [
                'counter_name' => 'Customer Database Retail record 1 · Amara Diallo · Grovelane',
                'sku_code' => 'Johannesburg SKU 1',
                'aisle_code' => 'Johannesburg Aisle 1',
                'sold_on' => '2026-12-07',
                'taxable_item' => true,
                'approved_flag' => true
            ]
        );
        CustomerDatabaseRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Database Retail record 2 · Chika Bello · Grovelane'],
            [
                'counter_name' => 'Customer Database Retail record 2 · Chika Bello · Grovelane',
                'sku_code' => 'Johannesburg SKU 2',
                'aisle_code' => 'Johannesburg Aisle 2',
                'sold_on' => '2026-12-08',
                'taxable_item' => false,
                'approved_flag' => false
            ]
        );
        CustomerDatabaseRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Database Retail record 3 · Kwame Diallo · Grovelane'],
            [
                'counter_name' => 'Customer Database Retail record 3 · Kwame Diallo · Grovelane',
                'sku_code' => 'Johannesburg SKU 3',
                'aisle_code' => 'Johannesburg Aisle 3',
                'sold_on' => '2026-12-09',
                'taxable_item' => true,
                'approved_flag' => true
            ]
        );
        CustomerDatabaseRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Database Retail record 4 · Amina Bello · Grovelane'],
            [
                'counter_name' => 'Customer Database Retail record 4 · Amina Bello · Grovelane',
                'sku_code' => 'Johannesburg SKU 4',
                'aisle_code' => 'Johannesburg Aisle 4',
                'sold_on' => '2026-12-10',
                'taxable_item' => false,
                'approved_flag' => false
            ]
        );
        CustomerDatabaseRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Database Retail party 1 · Jelani Diallo · Grovelane'],
            [
                'shopper_name' => 'Customer Database Retail party 1 · Jelani Diallo · Grovelane',
                'loyalty_code' => 'Johannesburg Loyalty code 1',
                'visit_count' => 35,
                'preferred_aisle' => 'Johannesburg Preferred aisle 1',
                'city_name' => 'Jelani Diallo',
                'window_start' => '2026-12-07 08:15:00'
            ]
        );
        CustomerDatabaseRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Database Retail party 2 · Zuri Bello · Grovelane'],
            [
                'shopper_name' => 'Customer Database Retail party 2 · Zuri Bello · Grovelane',
                'loyalty_code' => 'Johannesburg Loyalty code 2',
                'visit_count' => 40,
                'preferred_aisle' => 'Johannesburg Preferred aisle 2',
                'city_name' => 'Zuri Bello',
                'window_start' => '2026-12-08 09:15:00'
            ]
        );
        CustomerDatabaseRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Database Retail party 3 · Kofi Diallo · Grovelane'],
            [
                'shopper_name' => 'Customer Database Retail party 3 · Kofi Diallo · Grovelane',
                'loyalty_code' => 'Johannesburg Loyalty code 3',
                'visit_count' => 45,
                'preferred_aisle' => 'Johannesburg Preferred aisle 3',
                'city_name' => 'Kofi Diallo',
                'window_start' => '2026-12-09 10:15:00'
            ]
        );
        CustomerDatabaseRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Database Retail party 4 · Ayo Bello · Grovelane'],
            [
                'shopper_name' => 'Customer Database Retail party 4 · Ayo Bello · Grovelane',
                'loyalty_code' => 'Johannesburg Loyalty code 4',
                'visit_count' => 50,
                'preferred_aisle' => 'Johannesburg Preferred aisle 4',
                'city_name' => 'Ayo Bello',
                'window_start' => '2026-12-10 11:15:00'
            ]
        );
        CustomerDatabaseRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Database Retail cash 1 · Imani Diallo · Grovelane'],
            [
                'money_title' => 'Customer Database Retail cash 1 · Imani Diallo · Grovelane',
                'payer_name' => 'Imani Diallo',
                'paid_amount' => 689.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-07',
                'late_fee' => 689.00
            ]
        );
        CustomerDatabaseRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Database Retail cash 2 · Thabo Bello · Grovelane'],
            [
                'money_title' => 'Customer Database Retail cash 2 · Thabo Bello · Grovelane',
                'payer_name' => 'Thabo Bello',
                'paid_amount' => 713.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-08',
                'late_fee' => 713.00
            ]
        );
        CustomerDatabaseRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Database Retail cash 3 · Nia Diallo · Grovelane'],
            [
                'money_title' => 'Customer Database Retail cash 3 · Nia Diallo · Grovelane',
                'payer_name' => 'Nia Diallo',
                'paid_amount' => 737.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-09',
                'late_fee' => 737.00
            ]
        );
        CustomerDatabaseRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Database Retail cash 4 · Sefu Bello · Grovelane'],
            [
                'money_title' => 'Customer Database Retail cash 4 · Sefu Bello · Grovelane',
                'payer_name' => 'Sefu Bello',
                'paid_amount' => 761.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-10',
                'late_fee' => 761.00
            ]
        );
        CustomerDatabaseRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Database Retail crew 1 · Amara Diallo Grovelane · Grovelane'],
            [
                'crew_name' => 'Customer Database Retail crew 1 · Amara Diallo Grovelane · Grovelane',
                'role_title' => 'Johannesburg Role title 1',
                'station_name' => 'Amara Diallo Grovelane',
                'skill_name' => 'Amara Diallo Grovelane',
                'overtime_ok' => true,
                'crew_note' => 'Customer Database Retail crew 1 · Amara Diallo Grovelane · Grovelane is a retail row for Grovelane in Johannesburg, South Africa. The amount on this row is 700.00 ZAR. It belongs on the Crew · Johannesburg book and is not reused by another application.'
            ]
        );
        CustomerDatabaseRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Database Retail crew 2 · Chika Bello Grovelane · Grovelane'],
            [
                'crew_name' => 'Customer Database Retail crew 2 · Chika Bello Grovelane · Grovelane',
                'role_title' => 'Johannesburg Role title 2',
                'station_name' => 'Chika Bello Grovelane',
                'skill_name' => 'Chika Bello Grovelane',
                'overtime_ok' => false,
                'crew_note' => 'Customer Database Retail crew 2 · Chika Bello Grovelane · Grovelane is a retail row for Grovelane in Johannesburg, South Africa. The amount on this row is 724.00 ZAR. It belongs on the Crew · Johannesburg book and is not reused by another application.'
            ]
        );
        CustomerDatabaseRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Database Retail crew 3 · Kwame Diallo Grovelane · Grovelane'],
            [
                'crew_name' => 'Customer Database Retail crew 3 · Kwame Diallo Grovelane · Grovelane',
                'role_title' => 'Johannesburg Role title 3',
                'station_name' => 'Kwame Diallo Grovelane',
                'skill_name' => 'Kwame Diallo Grovelane',
                'overtime_ok' => true,
                'crew_note' => 'Customer Database Retail crew 3 · Kwame Diallo Grovelane · Grovelane is a retail row for Grovelane in Johannesburg, South Africa. The amount on this row is 748.00 ZAR. It belongs on the Crew · Johannesburg book and is not reused by another application.'
            ]
        );
        CustomerDatabaseRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Database Retail crew 4 · Amina Bello Grovelane · Grovelane'],
            [
                'crew_name' => 'Customer Database Retail crew 4 · Amina Bello Grovelane · Grovelane',
                'role_title' => 'Johannesburg Role title 4',
                'station_name' => 'Amina Bello Grovelane',
                'skill_name' => 'Amina Bello Grovelane',
                'overtime_ok' => false,
                'crew_note' => 'Customer Database Retail crew 4 · Amina Bello Grovelane · Grovelane is a retail row for Grovelane in Johannesburg, South Africa. The amount on this row is 772.00 ZAR. It belongs on the Crew · Johannesburg book and is not reused by another application.'
            ]
        );
        CustomerDatabaseRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Database Retail supply 1 · Jelani Diallo Grovelane · Grovelane'],
            [
                'supplier_name' => 'Customer Database Retail supply 1 · Jelani Diallo Grovelane · Grovelane',
                'sku_code' => 'Johannesburg Supplier SKU 1',
                'pack_qty' => 35,
                'lead_days' => 35,
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        CustomerDatabaseRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Database Retail supply 2 · Zuri Bello Grovelane · Grovelane'],
            [
                'supplier_name' => 'Customer Database Retail supply 2 · Zuri Bello Grovelane · Grovelane',
                'sku_code' => 'Johannesburg Supplier SKU 2',
                'pack_qty' => 40,
                'lead_days' => 40,
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        CustomerDatabaseRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Database Retail supply 3 · Kofi Diallo Grovelane · Grovelane'],
            [
                'supplier_name' => 'Customer Database Retail supply 3 · Kofi Diallo Grovelane · Grovelane',
                'sku_code' => 'Johannesburg Supplier SKU 3',
                'pack_qty' => 45,
                'lead_days' => 45,
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        CustomerDatabaseRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Database Retail supply 4 · Ayo Bello Grovelane · Grovelane'],
            [
                'supplier_name' => 'Customer Database Retail supply 4 · Ayo Bello Grovelane · Grovelane',
                'sku_code' => 'Johannesburg Supplier SKU 4',
                'pack_qty' => 50,
                'lead_days' => 50,
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        CustomerDatabaseRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Database Retail diary 1 · Imani Diallo Grovelane · Grovelane'],
            [
                'entry_title' => 'Customer Database Retail diary 1 · Imani Diallo Grovelane · Grovelane',
                'happened_at' => '2026-12-07 08:15:00',
                'owner_name' => 'Imani Diallo Grovelane',
                'witness_name' => 'Imani Diallo Grovelane',
                'public_flag' => true,
                'diary_note' => 'Customer Database Retail diary 1 · Imani Diallo Grovelane · Grovelane is a retail row for Grovelane in Johannesburg, South Africa. The amount on this row is 722.00 ZAR. It belongs on the Diary · Grovelane book and is not reused by another application.'
            ]
        );
        CustomerDatabaseRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Database Retail diary 2 · Thabo Bello Grovelane · Grovelane'],
            [
                'entry_title' => 'Customer Database Retail diary 2 · Thabo Bello Grovelane · Grovelane',
                'happened_at' => '2026-12-08 09:15:00',
                'owner_name' => 'Thabo Bello Grovelane',
                'witness_name' => 'Thabo Bello Grovelane',
                'public_flag' => false,
                'diary_note' => 'Customer Database Retail diary 2 · Thabo Bello Grovelane · Grovelane is a retail row for Grovelane in Johannesburg, South Africa. The amount on this row is 746.00 ZAR. It belongs on the Diary · Grovelane book and is not reused by another application.'
            ]
        );
        CustomerDatabaseRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Database Retail diary 3 · Nia Diallo Grovelane · Grovelane'],
            [
                'entry_title' => 'Customer Database Retail diary 3 · Nia Diallo Grovelane · Grovelane',
                'happened_at' => '2026-12-09 10:15:00',
                'owner_name' => 'Nia Diallo Grovelane',
                'witness_name' => 'Nia Diallo Grovelane',
                'public_flag' => true,
                'diary_note' => 'Customer Database Retail diary 3 · Nia Diallo Grovelane · Grovelane is a retail row for Grovelane in Johannesburg, South Africa. The amount on this row is 770.00 ZAR. It belongs on the Diary · Grovelane book and is not reused by another application.'
            ]
        );
        CustomerDatabaseRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Database Retail diary 4 · Sefu Bello Grovelane · Grovelane'],
            [
                'entry_title' => 'Customer Database Retail diary 4 · Sefu Bello Grovelane · Grovelane',
                'happened_at' => '2026-12-10 11:15:00',
                'owner_name' => 'Sefu Bello Grovelane',
                'witness_name' => 'Sefu Bello Grovelane',
                'public_flag' => false,
                'diary_note' => 'Customer Database Retail diary 4 · Sefu Bello Grovelane · Grovelane is a retail row for Grovelane in Johannesburg, South Africa. The amount on this row is 794.00 ZAR. It belongs on the Diary · Grovelane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'customer-database-retail-open'],
            [
                'title' => 'How Grovelane opens Customer Database Retail',
                'excerpt' => 'Customer Database Retail is the operating desk Grovelane uses in Johannesburg for retail work: customers, stock, money, and the people on the shop.',
                'body' => 'Grovelane in Johannesburg runs Customer Database Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'customer-database-retail-monday'],
            [
                'title' => 'Customer Database Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Customer Database Retail, then Money · Grovelane, then Diary · Grovelane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
