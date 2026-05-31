<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\DoctorProfile;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
   {
    
    User::create([
        'name'          => 'Admin User',
        'email'         => 'admin@hospital.com',
        'password'      => bcrypt('12345678'),
        'role'          => 'admin',
        'date_of_birth' => '1985-01-01',
        'phone'         => '01000000001',
        'gender'        => 'male',
        'is_active'     => true,
    ]);

    
    $doctor1 = User::create([
        'name'          => 'Dr. Ahmed Ali',
        'email'         => 'ahmed@hospital.com',
        'password'      => bcrypt('12345678'),
        'role'          => 'doctor',
        'date_of_birth' => '1980-05-15',
        'phone'         => '01000000002',
        'gender'        => 'male',
        'is_active'     => true,
    ]);

    DoctorProfile::create([
        'user_id'             => $doctor1->id,
        'specialization'      => 'Cardiology',
        'bio'                 => 'Experienced cardiologist with 15 years of practice.',
       
    ]);

    // Doctor 2
    $doctor2 = User::create([
        'name'          => 'Dr. Sara Mohamed',
        'email'         => 'sara@hospital.com',
        'password'      => bcrypt('12345678'),
        'role'          => 'doctor',
        'date_of_birth' => '1985-08-20',
        'phone'         => '01000000003',
        'gender'        => 'female',
        'is_active'     => true,
    ]);

    DoctorProfile::create([
        'user_id'             => $doctor2->id,
        'specialization'      => 'Neurology',
        'bio'                 => 'Specialist in neurological disorders.',
    ]);

    // Patient
    User::create([
        'name'          => 'John Patient',
        'email'         => 'patient@hospital.com',
        'password'      => bcrypt('12345678'),
        'role'          => 'patient',
        'date_of_birth' => '1995-03-10',
        'phone'         => '01000000004',
        'gender'        => 'male',
        'is_active'     => true,
    ]);

    // Lab Supervisor
    User::create([
        'name'          => 'Lab Supervisor',
        'email'         => 'lab@hospital.com',
        'password'      => bcrypt('12345678'),
        'role'          => 'lab_supervisor',
        'date_of_birth' => '1990-07-25',
        'phone'         => '01000000005',
        'gender'        => 'female',
        'is_active'     => true,
    ]);

    //Pharmacist
    User::create([
    'name'          => 'Pharmacist User',
    'email'         => 'pharmacist@hospital.com',
    'password'      => bcrypt('12345678'),
    'role'          => 'pharmacist',
    'date_of_birth' => '1990-01-01',
    'phone'         => '01000000006',
    'gender'        => 'male',
    'is_active'     => true,
]);
}
}

