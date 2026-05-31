<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\DoctorSlots;

class DoctorSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $doctors = User::where('role', 'doctor')->get();

    foreach($doctors as $doctor) {
            for($i = 1; $i <= 5; $i++) {
            DoctorSlots::create([
                'doctor_id'  => $doctor->id,
                'date'       => now()->addDays($i)->format('Y-m-d'),
                'start_time' => '09:00:00',
                'end_time'   => '09:30:00',
                'room_name'  => 'Room ' . rand(1, 10),
                'status'     => 'available',
            ]);

            DoctorSlots::create([
                'doctor_id'  => $doctor->id,
                'date'       => now()->addDays($i)->format('Y-m-d'),
                'start_time' => '10:00:00',
                'end_time'   => '10:30:00',
                'room_name'  => 'Room ' . rand(1, 10),
                'status'     => 'available',
            ]);
            }
        }
    }
}
