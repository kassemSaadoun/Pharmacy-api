<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BasicDataSeeder extends Seeder
{
    public function run()
    {
        // Dosage Forms
        DB::table('dosage_forms')->insert([
            ['name' => 'أقراص'],
            ['name' => 'كبسولات'],
            ['name' => 'شراب'],
            ['name' => 'حقن'],
            ['name' => 'مرهم'],
        ]);

        // Units
        DB::table('units')->insert([
            ['name' => 'علبة', 'quantity' => 1],
            ['name' => 'شريط', 'quantity' => 10],
            ['name' => 'زجاجة', 'quantity' => 1],
        ]);

        // Therapeutic Classes
        DB::table('therapeutic_classes')->insert([
            ['name' => 'مسكنات', 'description' => 'أدوية لتخفيف الألم'],
            ['name' => 'مضادات حيوية', 'description' => 'أدوية لعلاج الالتهابات'],
            ['name' => 'مضادات التهاب', 'description' => 'أدوية لتقليل الالتهاب'],
        ]);

        // Manufacturers
        DB::table('manufacturers')->insert([
            ['name' => 'شركة جلاكسو', 'address' => 'لندن', 'country' => 'UK', 'contact_info' => 'info@glaxo.com'],
            ['name' => 'شركة فايزر', 'address' => 'نيويورك', 'country' => 'USA', 'contact_info' => 'info@pfizer.com'],
        ]);

        // Suppliers
        DB::table('suppliers')->insert([
            ['name' => 'المورد المحلي', 'address' => 'بغداد', 'phone' => '07701234567', 'email' => 'local@supplier.com'],
            ['name' => 'المورد الدولي', 'address' => 'دبي', 'phone' => '00971501234567', 'email' => 'intl@supplier.com'],
        ]);

        // Drug Locations
        DB::table('drug_locations')->insert([
            ['name' => 'الرف الأول', 'description' => 'رف الأدوية الأساسية'],
            ['name' => 'المخزن', 'description' => 'مخزن الأدوية طويلة الأمد'],
        ]);

        // Payment Methods
        DB::table('payment_methods')->insert([
            ['name' => 'نقدي', 'description' => 'الدفع نقداً'],
            ['name' => 'بطاقة', 'description' => 'الدفع بواسطة بطاقة بنكية'],
            ['name' => 'تحويل إلكتروني', 'description' => 'الدفع عبر التحويل الإلكتروني'],
        ]);
        //User
        DB::table('users')->updateOrInsert(
            ['username' => 'admin'], // شرط التحقق لتفادي التكرار
            [
                'password' => Hash::make('admin123'),
                'role'          => 'admin',
                'created_at'    => now(),
                'updated_at'    => now(),
            ]
        );

    }
}