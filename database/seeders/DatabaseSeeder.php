<?php

namespace Database\Seeders;

use App\Models\DispensedMedicine;
use App\Models\Invoice;
use App\Models\InvoiceItem;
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

        $pharmacist = User::query()->firstOrCreate(
            ['employee_code' => '1002'],
            [
                'name' => 'أحمد محمد',
                'password_hash' => '12345678',
            ]
        );

        $assistant = User::query()->firstOrCreate(
            ['employee_code' => '1003'],
            [
                'name' => 'سارة علي',
                'password_hash' => '12345678',
            ]
        );

        $units = collect([
            'علبة',
            'شريط',
            'قرص',
            'زجاجة',
            'أمبول',
            'كبسولة',
            'عبوة',
            'أنبوب',
        ])->mapWithKeys(function ($name) {
            $unit = UnitType::query()->firstOrCreate(['name' => $name]);
            return [$name => $unit->id];
        });

        $medicinesData = [
            ['name' => 'باراسيتامول 500 مجم', 'unit' => 'علبة', 'price_hotline' => 25, 'price_contract' => 20, 'price_clinic' => 30],
            ['name' => 'أموكسيسيلين 500 مجم', 'unit' => 'علبة', 'price_hotline' => 45, 'price_contract' => 38, 'price_clinic' => 55],
            ['name' => 'فيتامين سي 1000 مجم', 'unit' => 'زجاجة', 'price_hotline' => 60, 'price_contract' => 52, 'price_clinic' => 75],
            ['name' => 'إيبوبروفين 400 مجم', 'unit' => 'شريط', 'price_hotline' => 18, 'price_contract' => 15, 'price_clinic' => 22],
            ['name' => 'أوميبرازول 20 مجم', 'unit' => 'علبة', 'price_hotline' => 35, 'price_contract' => 30, 'price_clinic' => 42],
            ['name' => 'أزيثرومايسين 500 مجم', 'unit' => 'علبة', 'price_hotline' => 70, 'price_contract' => 62, 'price_clinic' => 85],
            ['name' => 'ميتفورمين 850 مجم', 'unit' => 'علبة', 'price_hotline' => 40, 'price_contract' => 34, 'price_clinic' => 48],
            ['name' => 'لوسارتان 50 مجم', 'unit' => 'علبة', 'price_hotline' => 55, 'price_contract' => 48, 'price_clinic' => 65],
            ['name' => 'أتورفاستاتين 20 مجم', 'unit' => 'علبة', 'price_hotline' => 65, 'price_contract' => 58, 'price_clinic' => 78],
            ['name' => 'كيتوبروفين 100 مجم', 'unit' => 'شريط', 'price_hotline' => 22, 'price_contract' => 18, 'price_clinic' => 28],
            ['name' => 'ديكلوفيناك 50 مجم', 'unit' => 'شريط', 'price_hotline' => 20, 'price_contract' => 16, 'price_clinic' => 26],
            ['name' => 'سيتريزين 10 مجم', 'unit' => 'علبة', 'price_hotline' => 28, 'price_contract' => 24, 'price_clinic' => 35],
            ['name' => 'شراب كحة أطفال', 'unit' => 'زجاجة', 'price_hotline' => 32, 'price_contract' => 27, 'price_clinic' => 40],
            ['name' => 'محلول ملح للأنف', 'unit' => 'زجاجة', 'price_hotline' => 30, 'price_contract' => 25, 'price_clinic' => 36],
            ['name' => 'حقنة فيتامين ب12', 'unit' => 'أمبول', 'price_hotline' => 15, 'price_contract' => 12, 'price_clinic' => 20],
            ['name' => 'مضاد حيوي موضعي', 'unit' => 'أنبوب', 'price_hotline' => 38, 'price_contract' => 32, 'price_clinic' => 45],
            ['name' => 'مرهم حروق', 'unit' => 'أنبوب', 'price_hotline' => 42, 'price_contract' => 36, 'price_clinic' => 50],
            ['name' => 'مغنيسيوم 400 مجم', 'unit' => 'عبوة', 'price_hotline' => 75, 'price_contract' => 68, 'price_clinic' => 90],
            ['name' => 'كالسيوم وفيتامين د', 'unit' => 'عبوة', 'price_hotline' => 85, 'price_contract' => 75, 'price_clinic' => 100],
            ['name' => 'دواء ضغط دم 10 مجم', 'unit' => 'علبة', 'price_hotline' => 50, 'price_contract' => 44, 'price_clinic' => 60],
            ['name' => 'دواء سكر 5 مجم', 'unit' => 'علبة', 'price_hotline' => 48, 'price_contract' => 42, 'price_clinic' => 58],
            ['name' => 'قطرة عين مرطبة', 'unit' => 'زجاجة', 'price_hotline' => 35, 'price_contract' => 30, 'price_clinic' => 42],
            ['name' => 'بخاخ صدر', 'unit' => 'زجاجة', 'price_hotline' => 95, 'price_contract' => 85, 'price_clinic' => 115],
            ['name' => 'أقراص زنك 50 مجم', 'unit' => 'علبة', 'price_hotline' => 45, 'price_contract' => 39, 'price_clinic' => 55],
            ['name' => 'مضاد للحموضة', 'unit' => 'شريط', 'price_hotline' => 16, 'price_contract' => 13, 'price_clinic' => 20],
            ['name' => 'جل مسكن للآلام', 'unit' => 'أنبوب', 'price_hotline' => 55, 'price_contract' => 48, 'price_clinic' => 65],
            ['name' => 'فيتامين د 5000 وحدة', 'unit' => 'عبوة', 'price_hotline' => 70, 'price_contract' => 62, 'price_clinic' => 85],
            ['name' => 'أوميغا 3', 'unit' => 'عبوة', 'price_hotline' => 120, 'price_contract' => 105, 'price_clinic' => 145],
            ['name' => 'حبوب الحديد', 'unit' => 'علبة', 'price_hotline' => 33, 'price_contract' => 28, 'price_clinic' => 40],
            ['name' => 'شراب فيتامين للأطفال', 'unit' => 'زجاجة', 'price_hotline' => 58, 'price_contract' => 50, 'price_clinic' => 70],
        ];

        $medicineModels = [];
        foreach ($medicinesData as $item) {
            $medicine = Medicine::query()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'unit_type_id' => $units[$item['unit']],
                    'price_hotline' => $item['price_hotline'],
                    'price_contract' => $item['price_contract'],
                    'price_clinic' => $item['price_clinic'],
                ]
            );
            $medicineModels[] = $medicine;

            Stock::query()->updateOrCreate(
                [
                    'user_id' => $admin->id,
                    'medicine_id' => $medicine->id,
                    'stock_date' => now()->startOfMonth()->toDateString(),
                    'is_init' => true,
                ],
                [
                    'quantity' => rand(50, 300),
                ]
            );
        }

        $patients = [
            'محمد أحمد', 'أحمد حسن', 'سارة محمود', 'فاطمة علي', 'خالد إبراهيم',
            'منى عبد الله', 'يوسف عمر', 'نور حسين', 'مريم سعيد', 'عبد الرحمن طارق',
            'هبة مصطفى', 'علي كمال', 'دينا سمير', 'حسن فتحي', 'إيمان وليد'
        ];

        for ($i = 1; $i <= 18; $i++) {
            $invoice = Invoice::query()->updateOrCreate(
                ['user_id' => $admin->id, 'referral_number' => (string) (1000 + $i)],
                ['patient_name' => $patients[($i - 1) % count($patients)]]
            );

            $itemsCount = rand(1, 4);
            $picked = collect($medicineModels)->random($itemsCount);
            foreach ($picked as $med) {
                InvoiceItem::query()->updateOrCreate(
                    [
                        'invoice_id' => $invoice->id,
                        'medicine_id' => $med->id,
                    ],
                    [
                        'quantity' => rand(1, 5),
                        'price_at_dispense' => $med->price_clinic,
                    ]
                );
            }
        }

        for ($i = 1; $i <= 20; $i++) {
            $med = $medicineModels[array_rand($medicineModels)];
            DispensedMedicine::query()->updateOrCreate(
                [
                    'user_id' => $admin->id,
                    'referral_number' => (string) (2000 + $i),
                    'medicine_id' => $med->id,
                ],
                [
                    'dispense_date' => now()->subDays($i)->toDateString(),
                    'quantity' => rand(1, 6),
                ]
            );
        }
    }
}
