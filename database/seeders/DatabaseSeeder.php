<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleForecastingRecord;
use App\Models\WholesaleForecastingParty;
use App\Models\WholesaleForecastingCash;
use App\Models\WholesaleForecastingCrew;
use App\Models\WholesaleForecastingSupply;
use App\Models\WholesaleForecastingDiary;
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
                'name' => 'Civicdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000818',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-forecasting.test'],
            [
                'name' => 'Hana Kim Civicdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000008181',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-forecasting.test'],
            [
                'name' => 'Kenji Park Civicdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000008182',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicdock',
            'legal_name' => 'Civicdock Wholesale Forecasting',
            'tagline' => 'Wholesale Forecasting in Busan',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '918 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000818',
            'company_email' => 'hello@wholesale-forecasting.test',
            'whatsapp' => '8200000818',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'CIVI-0818',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleForecastingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Forecasting record 1 · Hana Kim Civicdock · Civicdock'],
            [
                'order_no' => 'Wholesale Forecasting record 1 · Hana Kim Civicdock · Civicdock',
                'account_name' => 'Hana Kim Civicdock',
                'channel_name' => 'Hana Kim Civicdock',
                'window_end' => '2026-12-09 08:15:00',
                'condition_note' => 'Wholesale Forecasting record 1 · Hana Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1182.00 KRW. It belongs on the Wholesale Forecasting book and is not reused by another application.',
                'sequence_no' => 10
            ]
        );
        WholesaleForecastingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Forecasting record 2 · Kenji Park Civicdock · Civicdock'],
            [
                'order_no' => 'Wholesale Forecasting record 2 · Kenji Park Civicdock · Civicdock',
                'account_name' => 'Kenji Park Civicdock',
                'channel_name' => 'Kenji Park Civicdock',
                'window_end' => '2026-12-10 09:15:00',
                'condition_note' => 'Wholesale Forecasting record 2 · Kenji Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1206.00 KRW. It belongs on the Wholesale Forecasting book and is not reused by another application.',
                'sequence_no' => 15
            ]
        );
        WholesaleForecastingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Forecasting record 3 · Mei Kim Civicdock · Civicdock'],
            [
                'order_no' => 'Wholesale Forecasting record 3 · Mei Kim Civicdock · Civicdock',
                'account_name' => 'Mei Kim Civicdock',
                'channel_name' => 'Mei Kim Civicdock',
                'window_end' => '2026-12-11 10:15:00',
                'condition_note' => 'Wholesale Forecasting record 3 · Mei Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1230.00 KRW. It belongs on the Wholesale Forecasting book and is not reused by another application.',
                'sequence_no' => 20
            ]
        );
        WholesaleForecastingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Forecasting record 4 · Sora Park Civicdock · Civicdock'],
            [
                'order_no' => 'Wholesale Forecasting record 4 · Sora Park Civicdock · Civicdock',
                'account_name' => 'Sora Park Civicdock',
                'channel_name' => 'Sora Park Civicdock',
                'window_end' => '2026-12-12 11:15:00',
                'condition_note' => 'Wholesale Forecasting record 4 · Sora Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1254.00 KRW. It belongs on the Wholesale Forecasting book and is not reused by another application.',
                'sequence_no' => 25
            ]
        );
        WholesaleForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Forecasting party 1 · Minh Kim Civicdock · Civicdock'],
            [
                'account_name' => 'Wholesale Forecasting party 1 · Minh Kim Civicdock · Civicdock',
                'contact_name' => 'Minh Kim Civicdock',
                'location_name' => 'Minh Kim Civicdock',
                'money_amount' => 1193.00,
                'handler_name' => 'Minh Kim Civicdock',
                'external_ref' => 'Busan External reference 1'
            ]
        );
        WholesaleForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Forecasting party 2 · Aya Park Civicdock · Civicdock'],
            [
                'account_name' => 'Wholesale Forecasting party 2 · Aya Park Civicdock · Civicdock',
                'contact_name' => 'Aya Park Civicdock',
                'location_name' => 'Aya Park Civicdock',
                'money_amount' => 1217.00,
                'handler_name' => 'Aya Park Civicdock',
                'external_ref' => 'Busan External reference 2'
            ]
        );
        WholesaleForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Forecasting party 3 · Wei Kim Civicdock · Civicdock'],
            [
                'account_name' => 'Wholesale Forecasting party 3 · Wei Kim Civicdock · Civicdock',
                'contact_name' => 'Wei Kim Civicdock',
                'location_name' => 'Wei Kim Civicdock',
                'money_amount' => 1241.00,
                'handler_name' => 'Wei Kim Civicdock',
                'external_ref' => 'Busan External reference 3'
            ]
        );
        WholesaleForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Forecasting party 4 · Haruto Park Civicdock · Civicdock'],
            [
                'account_name' => 'Wholesale Forecasting party 4 · Haruto Park Civicdock · Civicdock',
                'contact_name' => 'Haruto Park Civicdock',
                'location_name' => 'Haruto Park Civicdock',
                'money_amount' => 1265.00,
                'handler_name' => 'Haruto Park Civicdock',
                'external_ref' => 'Busan External reference 4'
            ]
        );
        WholesaleForecastingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Forecasting cash 1 · Linh Kim Civicdock · Civicdock'],
            [
                'reference_code' => 'Wholesale Forecasting cash 1 · Linh Kim Civicdock · Civicdock',
                'receipt_sent' => true,
                'currency_code' => 'Busan Currency 1',
                'money_note' => 'Wholesale Forecasting cash 1 · Linh Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1204.00 KRW. It belongs on the Money · Civicdock book and is not reused by another application.',
                'issued_on' => '2026-12-09',
                'paid_amount' => 1204.00
            ]
        );
        WholesaleForecastingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Forecasting cash 2 · Jiwoo Park Civicdock · Civicdock'],
            [
                'reference_code' => 'Wholesale Forecasting cash 2 · Jiwoo Park Civicdock · Civicdock',
                'receipt_sent' => false,
                'currency_code' => 'Busan Currency 2',
                'money_note' => 'Wholesale Forecasting cash 2 · Jiwoo Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1228.00 KRW. It belongs on the Money · Civicdock book and is not reused by another application.',
                'issued_on' => '2026-12-10',
                'paid_amount' => 1228.00
            ]
        );
        WholesaleForecastingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Forecasting cash 3 · An Kim Civicdock · Civicdock'],
            [
                'reference_code' => 'Wholesale Forecasting cash 3 · An Kim Civicdock · Civicdock',
                'receipt_sent' => true,
                'currency_code' => 'Busan Currency 3',
                'money_note' => 'Wholesale Forecasting cash 3 · An Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1252.00 KRW. It belongs on the Money · Civicdock book and is not reused by another application.',
                'issued_on' => '2026-12-11',
                'paid_amount' => 1252.00
            ]
        );
        WholesaleForecastingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Forecasting cash 4 · Riku Park Civicdock · Civicdock'],
            [
                'reference_code' => 'Wholesale Forecasting cash 4 · Riku Park Civicdock · Civicdock',
                'receipt_sent' => false,
                'currency_code' => 'Busan Currency 4',
                'money_note' => 'Wholesale Forecasting cash 4 · Riku Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1276.00 KRW. It belongs on the Money · Civicdock book and is not reused by another application.',
                'issued_on' => '2026-12-12',
                'paid_amount' => 1276.00
            ]
        );
        WholesaleForecastingCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Forecasting crew 1 · Hana Kim Civicdock · Civicdock'],
            [
                'skill_name' => 'Wholesale Forecasting crew 1 · Hana Kim Civicdock · Civicdock',
                'review_on' => '2026-12-09',
                'overtime_ok' => true,
                'crew_note' => 'Wholesale Forecasting crew 1 · Hana Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1215.00 KRW. It belongs on the Crew · Busan book and is not reused by another application.',
                'emergency_name' => 'Hana Kim Civicdock',
                'shift_name' => 'open'
            ]
        );
        WholesaleForecastingCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Forecasting crew 2 · Kenji Park Civicdock · Civicdock'],
            [
                'skill_name' => 'Wholesale Forecasting crew 2 · Kenji Park Civicdock · Civicdock',
                'review_on' => '2026-12-10',
                'overtime_ok' => false,
                'crew_note' => 'Wholesale Forecasting crew 2 · Kenji Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1239.00 KRW. It belongs on the Crew · Busan book and is not reused by another application.',
                'emergency_name' => 'Kenji Park Civicdock',
                'shift_name' => 'mid'
            ]
        );
        WholesaleForecastingCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Forecasting crew 3 · Mei Kim Civicdock · Civicdock'],
            [
                'skill_name' => 'Wholesale Forecasting crew 3 · Mei Kim Civicdock · Civicdock',
                'review_on' => '2026-12-11',
                'overtime_ok' => true,
                'crew_note' => 'Wholesale Forecasting crew 3 · Mei Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1263.00 KRW. It belongs on the Crew · Busan book and is not reused by another application.',
                'emergency_name' => 'Mei Kim Civicdock',
                'shift_name' => 'close'
            ]
        );
        WholesaleForecastingCrew::query()->updateOrCreate(
            ['skill_name' => 'Wholesale Forecasting crew 4 · Sora Park Civicdock · Civicdock'],
            [
                'skill_name' => 'Wholesale Forecasting crew 4 · Sora Park Civicdock · Civicdock',
                'review_on' => '2026-12-12',
                'overtime_ok' => false,
                'crew_note' => 'Wholesale Forecasting crew 4 · Sora Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1287.00 KRW. It belongs on the Crew · Busan book and is not reused by another application.',
                'emergency_name' => 'Sora Park Civicdock',
                'shift_name' => 'night'
            ]
        );
        WholesaleForecastingSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Forecasting supply 1 · Minh Kim Civicdock · Civicdock'],
            [
                'tax_number' => 'Wholesale Forecasting supply 1 · Minh Kim Civicdock · Civicdock',
                'pack_qty' => 10,
                'last_cost' => 1226.00,
                'lead_days' => 10,
                'quality_ok' => true,
                'supply_note' => 'Wholesale Forecasting supply 1 · Minh Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1226.00 KRW. It belongs on the Suppliers · Wholesale Forecasting book and is not reused by another application.'
            ]
        );
        WholesaleForecastingSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Forecasting supply 2 · Aya Park Civicdock · Civicdock'],
            [
                'tax_number' => 'Wholesale Forecasting supply 2 · Aya Park Civicdock · Civicdock',
                'pack_qty' => 15,
                'last_cost' => 1250.00,
                'lead_days' => 15,
                'quality_ok' => false,
                'supply_note' => 'Wholesale Forecasting supply 2 · Aya Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1250.00 KRW. It belongs on the Suppliers · Wholesale Forecasting book and is not reused by another application.'
            ]
        );
        WholesaleForecastingSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Forecasting supply 3 · Wei Kim Civicdock · Civicdock'],
            [
                'tax_number' => 'Wholesale Forecasting supply 3 · Wei Kim Civicdock · Civicdock',
                'pack_qty' => 20,
                'last_cost' => 1274.00,
                'lead_days' => 20,
                'quality_ok' => true,
                'supply_note' => 'Wholesale Forecasting supply 3 · Wei Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1274.00 KRW. It belongs on the Suppliers · Wholesale Forecasting book and is not reused by another application.'
            ]
        );
        WholesaleForecastingSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Forecasting supply 4 · Haruto Park Civicdock · Civicdock'],
            [
                'tax_number' => 'Wholesale Forecasting supply 4 · Haruto Park Civicdock · Civicdock',
                'pack_qty' => 25,
                'last_cost' => 1298.00,
                'lead_days' => 25,
                'quality_ok' => false,
                'supply_note' => 'Wholesale Forecasting supply 4 · Haruto Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1298.00 KRW. It belongs on the Suppliers · Wholesale Forecasting book and is not reused by another application.'
            ]
        );
        WholesaleForecastingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Forecasting diary 1 · Linh Kim Civicdock · Civicdock'],
            [
                'owner_name' => 'Wholesale Forecasting diary 1 · Linh Kim Civicdock · Civicdock',
                'location_name' => 'Linh Kim Civicdock',
                'entry_body' => 'Wholesale Forecasting diary 1 · Linh Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1237.00 KRW. It belongs on the Diary · Civicdock book and is not reused by another application.',
                'attachment_ref' => 'Busan File reference 1',
                'cost_impact' => 1237.00,
                'public_flag' => true
            ]
        );
        WholesaleForecastingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Forecasting diary 2 · Jiwoo Park Civicdock · Civicdock'],
            [
                'owner_name' => 'Wholesale Forecasting diary 2 · Jiwoo Park Civicdock · Civicdock',
                'location_name' => 'Jiwoo Park Civicdock',
                'entry_body' => 'Wholesale Forecasting diary 2 · Jiwoo Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1261.00 KRW. It belongs on the Diary · Civicdock book and is not reused by another application.',
                'attachment_ref' => 'Busan File reference 2',
                'cost_impact' => 1261.00,
                'public_flag' => false
            ]
        );
        WholesaleForecastingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Forecasting diary 3 · An Kim Civicdock · Civicdock'],
            [
                'owner_name' => 'Wholesale Forecasting diary 3 · An Kim Civicdock · Civicdock',
                'location_name' => 'An Kim Civicdock',
                'entry_body' => 'Wholesale Forecasting diary 3 · An Kim Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1285.00 KRW. It belongs on the Diary · Civicdock book and is not reused by another application.',
                'attachment_ref' => 'Busan File reference 3',
                'cost_impact' => 1285.00,
                'public_flag' => true
            ]
        );
        WholesaleForecastingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Forecasting diary 4 · Riku Park Civicdock · Civicdock'],
            [
                'owner_name' => 'Wholesale Forecasting diary 4 · Riku Park Civicdock · Civicdock',
                'location_name' => 'Riku Park Civicdock',
                'entry_body' => 'Wholesale Forecasting diary 4 · Riku Park Civicdock · Civicdock is a wholesale row for Civicdock in Busan, South Korea. The amount on this row is 1309.00 KRW. It belongs on the Diary · Civicdock book and is not reused by another application.',
                'attachment_ref' => 'Busan File reference 4',
                'cost_impact' => 1309.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-forecasting-open'],
            [
                'title' => 'How Civicdock opens Wholesale Forecasting',
                'excerpt' => 'In Busan, Civicdock runs Wholesale Forecasting as the daily book of the warehouse, from the first quote to the paid invoice.',
                'body' => 'Civicdock in Busan runs Wholesale Forecasting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-forecasting-monday'],
            [
                'title' => 'Wholesale Forecasting Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Forecasting, then Money · Civicdock, then Diary · Civicdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
