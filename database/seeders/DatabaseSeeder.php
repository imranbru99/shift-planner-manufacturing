<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ShiftPlannerManufacturingRecord;
use App\Models\ShiftPlannerManufacturingParty;
use App\Models\ShiftPlannerManufacturingCash;
use App\Models\ShiftPlannerManufacturingCrew;
use App\Models\ShiftPlannerManufacturingSupply;
use App\Models\ShiftPlannerManufacturingDiary;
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
                'name' => 'Pioneerhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23300000170',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shift-planner-manufacturing.test'],
            [
                'name' => 'Amara Boateng Pioneerhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+233000001701',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@shift-planner-manufacturing.test'],
            [
                'name' => 'Chika Osei Pioneerhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+233000001702',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerhouse',
            'legal_name' => 'Pioneerhouse Shift Planner Manufacturing',
            'tagline' => 'Shift Planner Manufacturing in Accra',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ghana',
            'city' => 'Accra',
            'currency' => 'GHS',
            'address' => '270 Oxford Street, Accra, Ghana',
            'timezone' => 'Africa/Accra',
            'locale' => 'en_GH',
            'company_phone' => '+23300000170',
            'company_email' => 'hello@shift-planner-manufacturing.test',
            'whatsapp' => '23300000170',
            'service_area' => 'Accra, Ghana',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'PION-0170',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ShiftPlannerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Shift Planner Manufacturing record 1 · Amara Boateng Pioneerhouse · Pioneerhouse'],
            [
                'work_order_no' => 'Shift Planner Manufacturing record 1 · Amara Boateng Pioneerhouse · Pioneerhouse',
                'batch_code' => 'Accra Batch 1',
                'qty_good' => 82,
                'released' => true,
                'due_on' => '2026-12-09',
                'sequence_no' => 82
            ]
        );
        ShiftPlannerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Shift Planner Manufacturing record 2 · Chika Osei Pioneerhouse · Pioneerhouse'],
            [
                'work_order_no' => 'Shift Planner Manufacturing record 2 · Chika Osei Pioneerhouse · Pioneerhouse',
                'batch_code' => 'Accra Batch 2',
                'qty_good' => 87,
                'released' => false,
                'due_on' => '2026-12-10',
                'sequence_no' => 87
            ]
        );
        ShiftPlannerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Shift Planner Manufacturing record 3 · Kwame Boateng Pioneerhouse · Pioneerhouse'],
            [
                'work_order_no' => 'Shift Planner Manufacturing record 3 · Kwame Boateng Pioneerhouse · Pioneerhouse',
                'batch_code' => 'Accra Batch 3',
                'qty_good' => 2,
                'released' => true,
                'due_on' => '2026-12-11',
                'sequence_no' => 2
            ]
        );
        ShiftPlannerManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'Shift Planner Manufacturing record 4 · Amina Osei Pioneerhouse · Pioneerhouse'],
            [
                'work_order_no' => 'Shift Planner Manufacturing record 4 · Amina Osei Pioneerhouse · Pioneerhouse',
                'batch_code' => 'Accra Batch 4',
                'qty_good' => 7,
                'released' => false,
                'due_on' => '2026-12-12',
                'sequence_no' => 7
            ]
        );
        ShiftPlannerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Shift Planner Manufacturing party 1 · Jelani Boateng Pioneerhouse · Pioneerhouse'],
            [
                'account_name' => 'Shift Planner Manufacturing party 1 · Jelani Boateng Pioneerhouse · Pioneerhouse',
                'contact_name' => 'Jelani Boateng Pioneerhouse',
                'city_name' => 'Jelani Boateng Pioneerhouse',
                'account_note' => 'Shift Planner Manufacturing party 1 · Jelani Boateng Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3281.00 GHS. It belongs on the Accounts · Shift Planner Manufacturing book and is not reused by another application.',
                'reference_code' => 'Accra Reference 1',
                'window_end' => '2026-12-09 08:15:00'
            ]
        );
        ShiftPlannerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Shift Planner Manufacturing party 2 · Zuri Osei Pioneerhouse · Pioneerhouse'],
            [
                'account_name' => 'Shift Planner Manufacturing party 2 · Zuri Osei Pioneerhouse · Pioneerhouse',
                'contact_name' => 'Zuri Osei Pioneerhouse',
                'city_name' => 'Zuri Osei Pioneerhouse',
                'account_note' => 'Shift Planner Manufacturing party 2 · Zuri Osei Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3305.00 GHS. It belongs on the Accounts · Shift Planner Manufacturing book and is not reused by another application.',
                'reference_code' => 'Accra Reference 2',
                'window_end' => '2026-12-10 09:15:00'
            ]
        );
        ShiftPlannerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Shift Planner Manufacturing party 3 · Kofi Boateng Pioneerhouse · Pioneerhouse'],
            [
                'account_name' => 'Shift Planner Manufacturing party 3 · Kofi Boateng Pioneerhouse · Pioneerhouse',
                'contact_name' => 'Kofi Boateng Pioneerhouse',
                'city_name' => 'Kofi Boateng Pioneerhouse',
                'account_note' => 'Shift Planner Manufacturing party 3 · Kofi Boateng Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3329.00 GHS. It belongs on the Accounts · Shift Planner Manufacturing book and is not reused by another application.',
                'reference_code' => 'Accra Reference 3',
                'window_end' => '2026-12-11 10:15:00'
            ]
        );
        ShiftPlannerManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Shift Planner Manufacturing party 4 · Ayo Osei Pioneerhouse · Pioneerhouse'],
            [
                'account_name' => 'Shift Planner Manufacturing party 4 · Ayo Osei Pioneerhouse · Pioneerhouse',
                'contact_name' => 'Ayo Osei Pioneerhouse',
                'city_name' => 'Ayo Osei Pioneerhouse',
                'account_note' => 'Shift Planner Manufacturing party 4 · Ayo Osei Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3353.00 GHS. It belongs on the Accounts · Shift Planner Manufacturing book and is not reused by another application.',
                'reference_code' => 'Accra Reference 4',
                'window_end' => '2026-12-12 11:15:00'
            ]
        );
        ShiftPlannerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Shift Planner Manufacturing cash 1 · Imani Boateng Pioneerhouse · Pioneerhouse'],
            [
                'payer_name' => 'Shift Planner Manufacturing cash 1 · Imani Boateng Pioneerhouse · Pioneerhouse',
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'paid_amount' => 3292.00,
                'currency_code' => 'Accra Currency 1',
                'money_note' => 'Shift Planner Manufacturing cash 1 · Imani Boateng Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3292.00 GHS. It belongs on the Money · Pioneerhouse book and is not reused by another application.'
            ]
        );
        ShiftPlannerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Shift Planner Manufacturing cash 2 · Thabo Osei Pioneerhouse · Pioneerhouse'],
            [
                'payer_name' => 'Shift Planner Manufacturing cash 2 · Thabo Osei Pioneerhouse · Pioneerhouse',
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'paid_amount' => 3316.00,
                'currency_code' => 'Accra Currency 2',
                'money_note' => 'Shift Planner Manufacturing cash 2 · Thabo Osei Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3316.00 GHS. It belongs on the Money · Pioneerhouse book and is not reused by another application.'
            ]
        );
        ShiftPlannerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Shift Planner Manufacturing cash 3 · Nia Boateng Pioneerhouse · Pioneerhouse'],
            [
                'payer_name' => 'Shift Planner Manufacturing cash 3 · Nia Boateng Pioneerhouse · Pioneerhouse',
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'paid_amount' => 3340.00,
                'currency_code' => 'Accra Currency 3',
                'money_note' => 'Shift Planner Manufacturing cash 3 · Nia Boateng Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3340.00 GHS. It belongs on the Money · Pioneerhouse book and is not reused by another application.'
            ]
        );
        ShiftPlannerManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Shift Planner Manufacturing cash 4 · Sefu Osei Pioneerhouse · Pioneerhouse'],
            [
                'payer_name' => 'Shift Planner Manufacturing cash 4 · Sefu Osei Pioneerhouse · Pioneerhouse',
                'issued_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'paid_amount' => 3364.00,
                'currency_code' => 'Accra Currency 4',
                'money_note' => 'Shift Planner Manufacturing cash 4 · Sefu Osei Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3364.00 GHS. It belongs on the Money · Pioneerhouse book and is not reused by another application.'
            ]
        );
        ShiftPlannerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Shift Planner Manufacturing crew 1 · Amara Boateng Pioneerhouse · Pioneerhouse'],
            [
                'role_title' => 'Shift Planner Manufacturing crew 1 · Amara Boateng Pioneerhouse · Pioneerhouse',
                'shift_name' => 'open',
                'phone_no' => 'Accra Phone 1',
                'hired_on' => '2026-12-09',
                'crew_note' => 'Shift Planner Manufacturing crew 1 · Amara Boateng Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3303.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'language_name' => 'Amara Boateng Pioneerhouse'
            ]
        );
        ShiftPlannerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Shift Planner Manufacturing crew 2 · Chika Osei Pioneerhouse · Pioneerhouse'],
            [
                'role_title' => 'Shift Planner Manufacturing crew 2 · Chika Osei Pioneerhouse · Pioneerhouse',
                'shift_name' => 'mid',
                'phone_no' => 'Accra Phone 2',
                'hired_on' => '2026-12-10',
                'crew_note' => 'Shift Planner Manufacturing crew 2 · Chika Osei Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3327.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'language_name' => 'Chika Osei Pioneerhouse'
            ]
        );
        ShiftPlannerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Shift Planner Manufacturing crew 3 · Kwame Boateng Pioneerhouse · Pioneerhouse'],
            [
                'role_title' => 'Shift Planner Manufacturing crew 3 · Kwame Boateng Pioneerhouse · Pioneerhouse',
                'shift_name' => 'close',
                'phone_no' => 'Accra Phone 3',
                'hired_on' => '2026-12-11',
                'crew_note' => 'Shift Planner Manufacturing crew 3 · Kwame Boateng Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3351.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'language_name' => 'Kwame Boateng Pioneerhouse'
            ]
        );
        ShiftPlannerManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Shift Planner Manufacturing crew 4 · Amina Osei Pioneerhouse · Pioneerhouse'],
            [
                'role_title' => 'Shift Planner Manufacturing crew 4 · Amina Osei Pioneerhouse · Pioneerhouse',
                'shift_name' => 'night',
                'phone_no' => 'Accra Phone 4',
                'hired_on' => '2026-12-12',
                'crew_note' => 'Shift Planner Manufacturing crew 4 · Amina Osei Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3375.00 GHS. It belongs on the Crew · Accra book and is not reused by another application.',
                'language_name' => 'Amina Osei Pioneerhouse'
            ]
        );
        ShiftPlannerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Shift Planner Manufacturing supply 1 · Jelani Boateng Pioneerhouse · Pioneerhouse'],
            [
                'item_name' => 'Shift Planner Manufacturing supply 1 · Jelani Boateng Pioneerhouse · Pioneerhouse',
                'sku_code' => 'Accra Supplier SKU 1',
                'lead_days' => 82,
                'next_delivery' => '2026-12-09',
                'contact_name' => 'Jelani Boateng Pioneerhouse',
                'contract_until' => '2026-12-09'
            ]
        );
        ShiftPlannerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Shift Planner Manufacturing supply 2 · Zuri Osei Pioneerhouse · Pioneerhouse'],
            [
                'item_name' => 'Shift Planner Manufacturing supply 2 · Zuri Osei Pioneerhouse · Pioneerhouse',
                'sku_code' => 'Accra Supplier SKU 2',
                'lead_days' => 87,
                'next_delivery' => '2026-12-10',
                'contact_name' => 'Zuri Osei Pioneerhouse',
                'contract_until' => '2026-12-10'
            ]
        );
        ShiftPlannerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Shift Planner Manufacturing supply 3 · Kofi Boateng Pioneerhouse · Pioneerhouse'],
            [
                'item_name' => 'Shift Planner Manufacturing supply 3 · Kofi Boateng Pioneerhouse · Pioneerhouse',
                'sku_code' => 'Accra Supplier SKU 3',
                'lead_days' => 2,
                'next_delivery' => '2026-12-11',
                'contact_name' => 'Kofi Boateng Pioneerhouse',
                'contract_until' => '2026-12-11'
            ]
        );
        ShiftPlannerManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Shift Planner Manufacturing supply 4 · Ayo Osei Pioneerhouse · Pioneerhouse'],
            [
                'item_name' => 'Shift Planner Manufacturing supply 4 · Ayo Osei Pioneerhouse · Pioneerhouse',
                'sku_code' => 'Accra Supplier SKU 4',
                'lead_days' => 7,
                'next_delivery' => '2026-12-12',
                'contact_name' => 'Ayo Osei Pioneerhouse',
                'contract_until' => '2026-12-12'
            ]
        );
        ShiftPlannerManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Shift Planner Manufacturing diary 1 · Imani Boateng Pioneerhouse · Pioneerhouse'],
            [
                'next_step' => 'Shift Planner Manufacturing diary 1 · Imani Boateng Pioneerhouse · Pioneerhouse',
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 08:15:00',
                'closed_flag' => true,
                'entry_body' => 'Shift Planner Manufacturing diary 1 · Imani Boateng Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3325.00 GHS. It belongs on the Diary · Pioneerhouse book and is not reused by another application.',
                'minutes_spent' => 82
            ]
        );
        ShiftPlannerManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Shift Planner Manufacturing diary 2 · Thabo Osei Pioneerhouse · Pioneerhouse'],
            [
                'next_step' => 'Shift Planner Manufacturing diary 2 · Thabo Osei Pioneerhouse · Pioneerhouse',
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 09:15:00',
                'closed_flag' => false,
                'entry_body' => 'Shift Planner Manufacturing diary 2 · Thabo Osei Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3349.00 GHS. It belongs on the Diary · Pioneerhouse book and is not reused by another application.',
                'minutes_spent' => 87
            ]
        );
        ShiftPlannerManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Shift Planner Manufacturing diary 3 · Nia Boateng Pioneerhouse · Pioneerhouse'],
            [
                'next_step' => 'Shift Planner Manufacturing diary 3 · Nia Boateng Pioneerhouse · Pioneerhouse',
                'happened_on' => '2026-12-11',
                'happened_at' => '2026-12-11 10:15:00',
                'closed_flag' => true,
                'entry_body' => 'Shift Planner Manufacturing diary 3 · Nia Boateng Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3373.00 GHS. It belongs on the Diary · Pioneerhouse book and is not reused by another application.',
                'minutes_spent' => 2
            ]
        );
        ShiftPlannerManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Shift Planner Manufacturing diary 4 · Sefu Osei Pioneerhouse · Pioneerhouse'],
            [
                'next_step' => 'Shift Planner Manufacturing diary 4 · Sefu Osei Pioneerhouse · Pioneerhouse',
                'happened_on' => '2026-12-12',
                'happened_at' => '2026-12-12 11:15:00',
                'closed_flag' => false,
                'entry_body' => 'Shift Planner Manufacturing diary 4 · Sefu Osei Pioneerhouse · Pioneerhouse is a manufacturing row for Pioneerhouse in Accra, Ghana. The amount on this row is 3397.00 GHS. It belongs on the Diary · Pioneerhouse book and is not reused by another application.',
                'minutes_spent' => 7
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'shift-planner-manufacturing-open'],
            [
                'title' => 'How Pioneerhouse opens Shift Planner Manufacturing',
                'excerpt' => 'In Accra, Pioneerhouse runs Shift Planner Manufacturing as the daily book of the plant, from the first quote to the paid invoice.',
                'body' => 'Pioneerhouse in Accra runs Shift Planner Manufacturing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'shift-planner-manufacturing-monday'],
            [
                'title' => 'Shift Planner Manufacturing Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Shift Planner Manufacturing, then Money · Pioneerhouse, then Diary · Pioneerhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
