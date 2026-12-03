<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SalonFormBuilderRecord;
use App\Models\SalonFormBuilderParty;
use App\Models\SalonFormBuilderCash;
use App\Models\SalonFormBuilderCrew;
use App\Models\SalonFormBuilderSupply;
use App\Models\SalonFormBuilderDiary;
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
                'name' => 'Copperloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000707',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@salon-form-builder.test'],
            [
                'name' => 'Elena Vogel Copperloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000007071',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@salon-form-builder.test'],
            [
                'name' => 'Jonas Novak Copperloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000007072',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperloft',
            'legal_name' => 'Copperloft Salon Form Builder',
            'tagline' => 'Salon Form Builder in Madrid',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '807 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000707',
            'company_email' => 'hello@salon-form-builder.test',
            'whatsapp' => '3400000707',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'COPP-0707',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SalonFormBuilderRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Form Builder record 1 · Elena Vogel Copperloft · Copperloft'],
            [
                'service_name' => 'Salon Form Builder record 1 · Elena Vogel Copperloft · Copperloft',
                'stylist_name' => 'Elena Vogel Copperloft',
                'retail_added' => true,
                'opened_on' => '2026-12-06',
                'tax_amount' => 3873.00,
                'source_name' => 'Elena Vogel Copperloft'
            ]
        );
        SalonFormBuilderRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Form Builder record 2 · Jonas Novak Copperloft · Copperloft'],
            [
                'service_name' => 'Salon Form Builder record 2 · Jonas Novak Copperloft · Copperloft',
                'stylist_name' => 'Jonas Novak Copperloft',
                'retail_added' => false,
                'opened_on' => '2026-12-07',
                'tax_amount' => 3897.00,
                'source_name' => 'Jonas Novak Copperloft'
            ]
        );
        SalonFormBuilderRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Form Builder record 3 · Ines Vogel Copperloft · Copperloft'],
            [
                'service_name' => 'Salon Form Builder record 3 · Ines Vogel Copperloft · Copperloft',
                'stylist_name' => 'Ines Vogel Copperloft',
                'retail_added' => true,
                'opened_on' => '2026-12-08',
                'tax_amount' => 3921.00,
                'source_name' => 'Ines Vogel Copperloft'
            ]
        );
        SalonFormBuilderRecord::query()->updateOrCreate(
            ['service_name' => 'Salon Form Builder record 4 · Hugo Novak Copperloft · Copperloft'],
            [
                'service_name' => 'Salon Form Builder record 4 · Hugo Novak Copperloft · Copperloft',
                'stylist_name' => 'Hugo Novak Copperloft',
                'retail_added' => false,
                'opened_on' => '2026-12-09',
                'tax_amount' => 3945.00,
                'source_name' => 'Hugo Novak Copperloft'
            ]
        );
        SalonFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Salon Form Builder party 1 · Greta Vogel Copperloft · Copperloft'],
            [
                'account_name' => 'Salon Form Builder party 1 · Greta Vogel Copperloft · Copperloft',
                'contact_name' => 'Greta Vogel Copperloft',
                'opened_on' => '2026-12-06',
                'channel_name' => 'Greta Vogel Copperloft',
                'quantity_count' => 79,
                'balance_due' => 3884.00
            ]
        );
        SalonFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Salon Form Builder party 2 · Luca Novak Copperloft · Copperloft'],
            [
                'account_name' => 'Salon Form Builder party 2 · Luca Novak Copperloft · Copperloft',
                'contact_name' => 'Luca Novak Copperloft',
                'opened_on' => '2026-12-07',
                'channel_name' => 'Luca Novak Copperloft',
                'quantity_count' => 84,
                'balance_due' => 3908.00
            ]
        );
        SalonFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Salon Form Builder party 3 · Freya Vogel Copperloft · Copperloft'],
            [
                'account_name' => 'Salon Form Builder party 3 · Freya Vogel Copperloft · Copperloft',
                'contact_name' => 'Freya Vogel Copperloft',
                'opened_on' => '2026-12-08',
                'channel_name' => 'Freya Vogel Copperloft',
                'quantity_count' => 89,
                'balance_due' => 3932.00
            ]
        );
        SalonFormBuilderParty::query()->updateOrCreate(
            ['account_name' => 'Salon Form Builder party 4 · Mateo Novak Copperloft · Copperloft'],
            [
                'account_name' => 'Salon Form Builder party 4 · Mateo Novak Copperloft · Copperloft',
                'contact_name' => 'Mateo Novak Copperloft',
                'opened_on' => '2026-12-09',
                'channel_name' => 'Mateo Novak Copperloft',
                'quantity_count' => 4,
                'balance_due' => 3956.00
            ]
        );
        SalonFormBuilderCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Form Builder cash 1 · Clara Vogel Copperloft · Copperloft'],
            [
                'payer_name' => 'Salon Form Builder cash 1 · Clara Vogel Copperloft · Copperloft',
                'net_amount' => 3895.00,
                'tax_amount' => 3895.00,
                'method_name' => 'cash',
                'reference_code' => 'Madrid Reference 1',
                'chase_on' => '2026-12-06'
            ]
        );
        SalonFormBuilderCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Form Builder cash 2 · Soren Novak Copperloft · Copperloft'],
            [
                'payer_name' => 'Salon Form Builder cash 2 · Soren Novak Copperloft · Copperloft',
                'net_amount' => 3919.00,
                'tax_amount' => 3919.00,
                'method_name' => 'card',
                'reference_code' => 'Madrid Reference 2',
                'chase_on' => '2026-12-07'
            ]
        );
        SalonFormBuilderCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Form Builder cash 3 · Petra Vogel Copperloft · Copperloft'],
            [
                'payer_name' => 'Salon Form Builder cash 3 · Petra Vogel Copperloft · Copperloft',
                'net_amount' => 3943.00,
                'tax_amount' => 3943.00,
                'method_name' => 'transfer',
                'reference_code' => 'Madrid Reference 3',
                'chase_on' => '2026-12-08'
            ]
        );
        SalonFormBuilderCash::query()->updateOrCreate(
            ['payer_name' => 'Salon Form Builder cash 4 · Nolan Novak Copperloft · Copperloft'],
            [
                'payer_name' => 'Salon Form Builder cash 4 · Nolan Novak Copperloft · Copperloft',
                'net_amount' => 3967.00,
                'tax_amount' => 3967.00,
                'method_name' => 'credit',
                'reference_code' => 'Madrid Reference 4',
                'chase_on' => '2026-12-09'
            ]
        );
        SalonFormBuilderCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Form Builder crew 1 · Elena Vogel Copperloft · Copperloft'],
            [
                'role_title' => 'Salon Form Builder crew 1 · Elena Vogel Copperloft · Copperloft',
                'phone_no' => 'Madrid Phone 1',
                'hours_week' => 79,
                'skill_name' => 'Elena Vogel Copperloft',
                'overtime_ok' => true,
                'badge_code' => 'Madrid Badge 1'
            ]
        );
        SalonFormBuilderCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Form Builder crew 2 · Jonas Novak Copperloft · Copperloft'],
            [
                'role_title' => 'Salon Form Builder crew 2 · Jonas Novak Copperloft · Copperloft',
                'phone_no' => 'Madrid Phone 2',
                'hours_week' => 84,
                'skill_name' => 'Jonas Novak Copperloft',
                'overtime_ok' => false,
                'badge_code' => 'Madrid Badge 2'
            ]
        );
        SalonFormBuilderCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Form Builder crew 3 · Ines Vogel Copperloft · Copperloft'],
            [
                'role_title' => 'Salon Form Builder crew 3 · Ines Vogel Copperloft · Copperloft',
                'phone_no' => 'Madrid Phone 3',
                'hours_week' => 89,
                'skill_name' => 'Ines Vogel Copperloft',
                'overtime_ok' => true,
                'badge_code' => 'Madrid Badge 3'
            ]
        );
        SalonFormBuilderCrew::query()->updateOrCreate(
            ['role_title' => 'Salon Form Builder crew 4 · Hugo Novak Copperloft · Copperloft'],
            [
                'role_title' => 'Salon Form Builder crew 4 · Hugo Novak Copperloft · Copperloft',
                'phone_no' => 'Madrid Phone 4',
                'hours_week' => 4,
                'skill_name' => 'Hugo Novak Copperloft',
                'overtime_ok' => false,
                'badge_code' => 'Madrid Badge 4'
            ]
        );
        SalonFormBuilderSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Form Builder supply 1 · Greta Vogel Copperloft · Copperloft'],
            [
                'item_name' => 'Salon Form Builder supply 1 · Greta Vogel Copperloft · Copperloft',
                'last_cost' => 3917.00,
                'min_order' => 79,
                'quality_ok' => true,
                'warehouse_name' => 'Greta Vogel Copperloft',
                'supply_note' => 'Salon Form Builder supply 1 · Greta Vogel Copperloft · Copperloft is a salon and wellness row for Copperloft in Madrid, Spain. The amount on this row is 3917.00 EUR. It belongs on the Suppliers · Salon Form Builder book and is not reused by another application.'
            ]
        );
        SalonFormBuilderSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Form Builder supply 2 · Luca Novak Copperloft · Copperloft'],
            [
                'item_name' => 'Salon Form Builder supply 2 · Luca Novak Copperloft · Copperloft',
                'last_cost' => 3941.00,
                'min_order' => 84,
                'quality_ok' => false,
                'warehouse_name' => 'Luca Novak Copperloft',
                'supply_note' => 'Salon Form Builder supply 2 · Luca Novak Copperloft · Copperloft is a salon and wellness row for Copperloft in Madrid, Spain. The amount on this row is 3941.00 EUR. It belongs on the Suppliers · Salon Form Builder book and is not reused by another application.'
            ]
        );
        SalonFormBuilderSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Form Builder supply 3 · Freya Vogel Copperloft · Copperloft'],
            [
                'item_name' => 'Salon Form Builder supply 3 · Freya Vogel Copperloft · Copperloft',
                'last_cost' => 3965.00,
                'min_order' => 89,
                'quality_ok' => true,
                'warehouse_name' => 'Freya Vogel Copperloft',
                'supply_note' => 'Salon Form Builder supply 3 · Freya Vogel Copperloft · Copperloft is a salon and wellness row for Copperloft in Madrid, Spain. The amount on this row is 3965.00 EUR. It belongs on the Suppliers · Salon Form Builder book and is not reused by another application.'
            ]
        );
        SalonFormBuilderSupply::query()->updateOrCreate(
            ['item_name' => 'Salon Form Builder supply 4 · Mateo Novak Copperloft · Copperloft'],
            [
                'item_name' => 'Salon Form Builder supply 4 · Mateo Novak Copperloft · Copperloft',
                'last_cost' => 3989.00,
                'min_order' => 4,
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Novak Copperloft',
                'supply_note' => 'Salon Form Builder supply 4 · Mateo Novak Copperloft · Copperloft is a salon and wellness row for Copperloft in Madrid, Spain. The amount on this row is 3989.00 EUR. It belongs on the Suppliers · Salon Form Builder book and is not reused by another application.'
            ]
        );
        SalonFormBuilderDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon Form Builder diary 1 · Clara Vogel Copperloft · Copperloft'],
            [
                'witness_name' => 'Salon Form Builder diary 1 · Clara Vogel Copperloft · Copperloft',
                'attachment_ref' => 'Madrid File reference 1',
                'cost_impact' => 3928.00,
                'happened_on' => '2026-12-06',
                'follow_up_on' => '2026-12-06',
                'entry_body' => 'Salon Form Builder diary 1 · Clara Vogel Copperloft · Copperloft is a salon and wellness row for Copperloft in Madrid, Spain. The amount on this row is 3928.00 EUR. It belongs on the Diary · Copperloft book and is not reused by another application.'
            ]
        );
        SalonFormBuilderDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon Form Builder diary 2 · Soren Novak Copperloft · Copperloft'],
            [
                'witness_name' => 'Salon Form Builder diary 2 · Soren Novak Copperloft · Copperloft',
                'attachment_ref' => 'Madrid File reference 2',
                'cost_impact' => 3952.00,
                'happened_on' => '2026-12-07',
                'follow_up_on' => '2026-12-07',
                'entry_body' => 'Salon Form Builder diary 2 · Soren Novak Copperloft · Copperloft is a salon and wellness row for Copperloft in Madrid, Spain. The amount on this row is 3952.00 EUR. It belongs on the Diary · Copperloft book and is not reused by another application.'
            ]
        );
        SalonFormBuilderDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon Form Builder diary 3 · Petra Vogel Copperloft · Copperloft'],
            [
                'witness_name' => 'Salon Form Builder diary 3 · Petra Vogel Copperloft · Copperloft',
                'attachment_ref' => 'Madrid File reference 3',
                'cost_impact' => 3976.00,
                'happened_on' => '2026-12-08',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'Salon Form Builder diary 3 · Petra Vogel Copperloft · Copperloft is a salon and wellness row for Copperloft in Madrid, Spain. The amount on this row is 3976.00 EUR. It belongs on the Diary · Copperloft book and is not reused by another application.'
            ]
        );
        SalonFormBuilderDiary::query()->updateOrCreate(
            ['witness_name' => 'Salon Form Builder diary 4 · Nolan Novak Copperloft · Copperloft'],
            [
                'witness_name' => 'Salon Form Builder diary 4 · Nolan Novak Copperloft · Copperloft',
                'attachment_ref' => 'Madrid File reference 4',
                'cost_impact' => 4000.00,
                'happened_on' => '2026-12-09',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Salon Form Builder diary 4 · Nolan Novak Copperloft · Copperloft is a salon and wellness row for Copperloft in Madrid, Spain. The amount on this row is 4000.00 EUR. It belongs on the Diary · Copperloft book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'salon-form-builder-open'],
            [
                'title' => 'How Copperloft opens Salon Form Builder',
                'excerpt' => 'Copperloft keeps Salon Form Builder on one screen so a salon and wellness team in Madrid can see jobs, stock, and cash together.',
                'body' => 'Copperloft in Madrid runs Salon Form Builder from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'salon-form-builder-monday'],
            [
                'title' => 'Salon Form Builder Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Salon Form Builder, then Money · Copperloft, then Diary · Copperloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
