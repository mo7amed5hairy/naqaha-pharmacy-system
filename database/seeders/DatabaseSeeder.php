<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Stock;
use App\Models\UnitType;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['employee_code' => '1001'],
            [
                'name' => 'مدير النظام',
                'password_hash' => '12345678',
            ]
        );

        $units = collect([
            'علبة',
            'شريط',
            'قرص',
            'زجاجة',
            'أمبول',
        ])->mapWithKeys(function ($name) {
            $unit = UnitType::query()->firstOrCreate(['name' => $name]);
            return [$name => $unit->id];
        });

        $medicines = [
            ['name' => 'باراسيتامول 500 مجم', 'unit' => 'علبة', 'price_hotline' => 25, 'price_contract' => 20, 'price_clinic' => 30],
            ['name' => 'أموكسيسيلين 500 مجم', 'unit' => 'علبة', 'price_hotline' => 45, 'price_contract' => 38, 'price_clinic' => 55],
            ['name' => 'فيتامين سي 1000 مجم', 'unit' => 'زجاجة', 'price_hotline' => 60, 'price_contract' => 52, 'price_clinic' => 75],
            ['name' => 'إيبوبروفين 400 مجم', 'unit' => 'شريط', 'price_hotline' => 18, 'price_contract' => 15, 'price_clinic' => 22],
            ['name' => 'أوميبرازول 20 مجم', 'unit' => 'علبة', 'price_hotline' => 35, 'price_contract' => 30, 'price_clinic' => 42],
        ];

        foreach ($medicines as $item) {
            $medicine = Medicine::query()->firstOrCreate(
                ['name' => $item['name']],
                [
                    'unit_type_id' => $units[$item['unit']],
                    'price_hotline' => $item['price_hotline'],
                    'price_contract' => $item['price_contract'],
                    'price_clinic' => $item['price_clinic'],
                ]
            );

            Stock::query()->firstOrCreate(
                [
                    'user_id' => $admin->id,
                    'medicine_id' => $medicine->id,
                    'stock_date' => now()->toDateString(),
                    'is_init' => true,
                ],
                [
                    'quantity' => 100,
                ]
            );
        }
    }
}
