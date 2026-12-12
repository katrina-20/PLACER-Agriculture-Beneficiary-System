<?php

namespace Database\Seeders;

use App\Models\AssistanceProgram;
use App\Models\Barangay;
use App\Models\Distribution;
use App\Models\Farm;
use App\Models\Farmer;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@placer.gov.ph'], ['name' => 'Juan Santos', 'role' => 'Administrator', 'barangay' => null, 'contact' => '09171234567', 'password' => Hash::make('admin123')]);
        foreach (['San Isidro', 'San Roque', 'Payapag'] as $barangayName) {
            Barangay::firstOrCreate(['name' => $barangayName], ['created_by' => $admin->id]);
        }
        $secretary = User::updateOrCreate(['email' => 'user@placer.gov.ph'], ['name' => 'Maria Dela Cruz', 'role' => 'Barangay Secretary', 'barangay' => 'San Isidro', 'contact' => '09181234567', 'password' => Hash::make('user123')]);

        $samples = [
            ['PLR-26-000101', 'Juan Dela Cruz', 'Male', 48, '09170000001', 5, 'Purok 2', 'San Isidro', 'Active'],
            ['PLR-26-000102', 'Maria L. Santos', 'Female', 42, '09170000002', 4, 'Purok 1', 'San Isidro', 'Active'],
            ['PLR-26-000103', 'Pedro M. Ramos', 'Male', 55, '09170000003', 6, 'Purok 3', 'San Isidro', 'Active'],
            ['PLR-26-000104', 'Ana B. Garcia', 'Female', 37, '09170000004', 3, 'Purok 4', 'San Isidro', 'Active'],
            ['PLR-26-000105', 'Ramon C. Flores', 'Male', 50, '09170000005', 5, 'Poblacion', 'San Isidro', 'Inactive'],
            ['PLR-26-000106', 'Lina D. Reyes', 'Female', 44, '09170000006', 4, 'Sitio Riverside', 'San Isidro', 'Active'],
            ['PLR-26-000107', 'Mario P. Lopez', 'Male', 52, '09170000007', 6, 'Centro', 'San Roque', 'Active'],
            ['PLR-26-000108', 'Elena V. Cruz', 'Female', 39, '09170000008', 3, 'Purok 2', 'Payapag', 'Active'],
        ];
        foreach ($samples as [$code,$name,$sex,$age,$contact,$household,$address,$barangay,$status]) {
            $farmer = Farmer::updateOrCreate(['beneficiary_code' => $code], ['name' => $name, 'sex' => $sex, 'age' => $age, 'contact' => $contact, 'household_size' => $household, 'address' => $address, 'barangay' => $barangay, 'status' => $status, 'registered_by' => $barangay === 'San Isidro' ? $secretary->id : $admin->id]);
            Farm::updateOrCreate(['farmer_id' => $farmer->id, 'crop_type' => 'Rice'], ['area_ha' => 1.20, 'location' => $barangay, 'season' => 'Wet Season', 'notes' => 'Irrigated parcel']);
        }

        $fertilizer = AssistanceProgram::updateOrCreate(['program_name' => '2026 Rice Fertilizer Support'], ['item' => 'Organic fertilizer', 'release_date' => now()->toDateString(), 'quantity' => 460, 'unit' => 'bags', 'status' => 'Ongoing', 'notes' => 'Municipal agriculture assistance', 'created_by' => $admin->id]);
        $seeds = AssistanceProgram::updateOrCreate(['program_name' => '2026 Certified Seed Distribution'], ['item' => 'Rice seeds', 'release_date' => now()->addDays(14)->toDateString(), 'quantity' => 300, 'unit' => 'packs', 'status' => 'Scheduled', 'notes' => 'Certified rice seeds', 'created_by' => $admin->id]);
        AssistanceProgram::updateOrCreate(['program_name' => 'Small Farm Tools Program'], ['item' => 'Farm tools', 'release_date' => now()->addDays(30)->toDateString(), 'quantity' => 120, 'unit' => 'sets', 'status' => 'Scheduled', 'created_by' => $admin->id]);
        $juan = Farmer::where('beneficiary_code', 'PLR-26-000101')->firstOrFail();
        $maria = Farmer::where('beneficiary_code', 'PLR-26-000102')->firstOrFail();
        Distribution::updateOrCreate(['farmer_id' => $juan->id, 'assistance_program_id' => $fertilizer->id, 'distribution_date' => now()->subDays(12)->toDateString()], ['quantity' => 1, 'status' => 'Distributed', 'received_by' => $juan->name, 'recorded_by' => $secretary->id]);
        Distribution::updateOrCreate(['farmer_id' => $maria->id, 'assistance_program_id' => $seeds->id, 'distribution_date' => now()->addDays(14)->toDateString()], ['quantity' => 2, 'status' => 'Pending', 'received_by' => $maria->name, 'recorded_by' => $secretary->id]);
        SystemNotification::firstOrCreate(['user_id' => $secretary->id, 'title' => 'New assistance program'], ['body' => '2026 Certified Seed Distribution is now scheduled.', 'kind' => 'info']);
    }
}
