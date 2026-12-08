<?php

namespace Database\Seeders;

use App\Models\DispensedMedicine;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Medicine;
use App\Models\Stock;
use App\Models\UnitType;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['employee_code' => '1001'],
            ['name' => 'مدير النظام', 'password_hash' => Hash::make('12345678')]
        );
        $pharmacist = User::updateOrCreate(
            ['employee_code' => '1002'],
            ['name' => 'صيدلي المناوبة', 'password_hash' => Hash::make('12345678')]
        );
        $accountant = User::updateOrCreate(
            ['employee_code' => '1003'],
            ['name' => 'مسؤول المخزون', 'password_hash' => Hash::make('12345678')]
        );

        $allModules = [
            'drafts','dashboard','users','medicines','units','stock','stock_transfer',
            'dispensed_medicines','invoice_create','invoice_list','report_monthly','report_inventory'
        ];
        foreach ($allModules as $module) {
            UserPermission::updateOrCreate(['user_id' => $admin->id, 'module' => $module], ['is_granted' => true]);
        }
        foreach (['dashboard','medicines','stock','dispensed_medicines','invoice_create','invoice_list','report_monthly','report_inventory'] as $module) {
            UserPermission::updateOrCreate(['user_id' => $pharmacist->id, 'module' => $module], ['is_granted' => true]);
        }
        foreach (['dashboard','medicines','units','stock','stock_transfer','report_inventory'] as $module) {
            UserPermission::updateOrCreate(['user_id' => $accountant->id, 'module' => $module], ['is_granted' => true]);
        }

        $unitNames = ['قرص', 'كبسولة', 'شراب', 'أمبول', 'فيال', 'عبوة', 'قطرة', 'مرهم'];
        $units = [];
        foreach ($unitNames as $name) {
            $units[] = UnitType::updateOrCreate(['name' => $name]);
        }

        $medicineNames = [
            'باراسيتامول 500 مجم','إيبوبروفين 400 مجم','أموكسيسيلين 500 مجم','أزيثروميسين 250 مجم',
            'أوميبرازول 20 مجم','ميتوكلوبراميد 10 مجم','لوراتادين 10 مجم','سيتريزين 10 مجم',
            'فيتامين سي 1000 مجم','فيتامين د3 5000 وحدة','كالسيوم 600 مجم','مغنيسيوم 200 مجم',
            'إنسولين عادي','إنسولين مخلوط','ميتفورمين 500 مجم','جليبنكلاميد 5 مجم',
            'كابتوبريل 25 مجم','أملوديبين 5 مجم','أتورفاستاتين 20 مجم','فوروسيميد 40 مجم',
            'سالبوتامول بخاخ','بوديزونيد بخاخ','ديكساميثازون أمبول','هيدروكورتيزون أمبول',
            'محلول ملح 0.9%','محلول جلوكوز 5%','بيتادين مطهر','كحول طبي 70%','شراب كحة أطفال','قطرة عين مرطبة'
        ];

        $medicineModels = [];
        foreach ($medicineNames as $i => $name) {
            $medicineModels[] = Medicine::updateOrCreate(
                ['name' => $name],
                ['unit_type_id' => $units[$i % count($units)]->id]
            );
        }

        $stockDate = now()->startOfMonth()->toDateString();
        foreach ($medicineModels as $idx => $medicine) {
            Stock::updateOrCreate(
                ['medicine_id' => $medicine->id, 'stock_date' => $stockDate, 'user_id' => $admin->id],
                ['quantity' => 100 + ($idx * 5), 'dispensed' => ($idx % 7) * 2, 'is_init' => false]
            );
            Stock::updateOrCreate(
                ['medicine_id' => $medicine->id, 'stock_date' => $stockDate, 'user_id' => $pharmacist->id],
                ['quantity' => 40 + ($idx * 2), 'dispensed' => ($idx % 5), 'is_init' => false]
            );
        }

        $patients = ['أحمد محمد علي','فاطمة حسن إبراهيم','محمود عبدالسلام','سارة خالد','يوسف عمر','منة الله أحمد','حسن محمود','نورهان سمير','عبدالرحمن طارق','مريم سعيد','كريم حسين','هدى مصطفى','إسلام فتحي','سلمى عادل','رامي ناصر'];

        for ($i = 1; $i <= 18; $i++) {
            $owner = $i % 2 === 0 ? $admin : $pharmacist;
            $invoice = Invoice::create([
                'client_uuid' => (string) Str::uuid(),
                'user_id' => $owner->id,
                'patient_name' => $patients[$i % count($patients)],
                'referral_number' => 'REF-' . str_pad((string)(2000 + $i), 5, '0', STR_PAD_LEFT),
            ]);
            $itemsCount = 2 + ($i % 3);
            for ($j = 0; $j < $itemsCount; $j++) {
                $medicine = $medicineModels[($i + $j) % count($medicineModels)];
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'medicine_id' => $medicine->id,
                    'quantity' => 1 + (($i + $j) % 5),
                    'price_at_dispense' => 10 + (($i + $j) * 2),
                ]);
            }
        }

        for ($i = 1; $i <= 20; $i++) {
            $medicine = $medicineModels[$i % count($medicineModels)];
            $owner = $i % 2 === 0 ? $admin : $pharmacist;
            DispensedMedicine::create([
                'medicine_id' => $medicine->id,
                'user_id' => $owner->id,
                'referral_number' => 'DISP-' . str_pad((string)(3000 + $i), 5, '0', STR_PAD_LEFT),
                'dispense_date' => now()->subDays($i)->toDateString(),
                'quantity' => 1 + ($i % 4),
            ]);
        }
    }
}
