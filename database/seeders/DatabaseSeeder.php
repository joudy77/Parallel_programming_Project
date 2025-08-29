<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Certificate;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Image;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Secretary;
use App\Models\Supervising_doctor;
use App\Models\Treatment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
            private array $department_images=[
                '/images/departments/Untitled.jpg',
                '/images/departments/images-6.jpg',
                '/images/departments/images-6.jpg',
                '/images/departments/images-6.jpg',
                '/images/departments/images-6.jpg'
            ];
    public function run(): void
    {

        User::create([
                //'name' => "Admin",
                'email' => "admin@example.com",
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
            $patients = collect();
        for ($i = 1; $i <=30; $i++) {
            $user = User::create([
                //'name' => "Patient $i",
                'email' => "patient$i@example.com",
                'password' => Hash::make('password'),
                'role' => 'patient',
                'email_verified_at' => now(),
            ]);

            $patient = Patient::create([
                'user_id' => $user->id,
                'name' => "patient $i",
                'location' => "المدينة $i",
                'gender' => $i % 2 === 0 ? 'female' : 'male',
                'Eyestrain' => false,
                'Astigmatism' => true,
                'pressure' => false,
                'diabtes' => true,
                'Color_blindness' => false,
                'Strabismus' => false,
                'Dry_eye' => false,
                'allergy' => false,
                'Retinal_detachment' => false,
                'Keratoconus'=>true,
                'Conjunctivitis'=>false,
                'Cataract'=>true,
                'Glaucoma'=>false,
                'birth_date' => now()->subYears(20 + $i),
                'phone'=>'0998058177'
            ]);
            $patients->push($patient);
        }
        for($k=1;$k<5;$k++){
        Department::create([
        'name'=>"Department $k"
        ]);
        
        // === إنشاء الأطباء ===
        $doctors = collect();
        for ($i = 1; $i <= 6; $i++) {
            $user = User::create([
                //'name' => "Doctor $i",
                'email' => "doctor$k+$i@example.com",
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'email_verified_at' => now(),
            ]);
        
            $graduationYear = rand(1990, 2020); 
            $experience = now()->year - $graduationYear;
            $doctor = Doctor::create([
                'user_id' => $user->id,
                'department_id'=>$k,
                'name' =>"Doctor $i$k" ,
                'birth_date' => now()->subYears(30 + $i),
                'image' => "/images/doctors/image.png",
                //'salary' => 5000 + ($i * 1000),
                'graduation_date'=>$graduationYear,
                'years_of_experience'=>$experience
            ]);

            
            $doctors->push($doctor);
        }
        foreach ($doctors as $doctor) {
            for($i=0;$i<3;$i++){
            Certificate::create([
            'doctor_id' => $doctor->id,
            'name'=>"certificate $i"
            ]);
        }
    }
    
    foreach ($patients as $patient) {
                foreach ($doctors as $doctor) {
                $date = Carbon::createFromTimestamp(rand(strtotime('2024-01-01'), strtotime('2026-12-31')));
$time = now()->startOfDay()->addHours(rand(9, 17))->format('H:i:s');
$appointmentDateTime = Carbon::parse($date->format('Y-m-d') . ' ' . $time);
                $appointments = collect();
                $appointment=Appointment::create([
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'time' => $time,
                    'date' =>$date->toDateString(),
                    'appointment_time' => $appointmentDateTime
                    //'month' => rand(1, 12),
                ]);
                $appointments->push($appointment);
                $prescriptions=collect();
                $prescription=Prescription::create([
                    'doctor_id' => $doctor->id,
                    'patient_id' => $patient->id,
                    'date' =>$date->toDateString(),
                ]);
                $prescriptions->push($prescription);
            Supervising_doctor::create([
                'doctor_id' => $doctor->id,
                'patient_id' => $patient->id,
            ]);
            
            $treatments=collect();
        foreach($appointments as $appointment){
                $treatment=Treatment::create([
                    'appointment_id' => $appointment->id,
                    'description'=>"check",
                    'x_ray'=>rand(false,true),
                    'recovered_disease'=>"Astigmatism",
                    'diagnosed_disease'=>"Eyestrain",
                    'bill'=>35000
                ]);
                $treatments->push($treatment);
            }
            }}
            
            
        $numImages = rand(3,6);
        for($i=1;$i<$numImages;$i++)
        Image::create([
        'department_id'=>$k,
        'path'=>$this->department_images[array_rand($this->department_images)]
        ]);

    
        }
        // === إنشاء المرضى ===
        
            
        for ($i = 1; $i <= 30; $i++) {
            $medicine = Medicine::create([
                'patient_id'=>rand(1,30),
                'trade_name' => "medicine $i",
                'scientific_name'=>"medicine $i",
                'image'=>"/images/medicines/images.jpeg",
                'quantity'=>rand(10,100),
                'price'=>rand(1000,100000)
            ]);
        }
        $secretaries= collect();
        for ($i = 1; $i <= 6; $i++) {
            $user = User::create([
                //'name' => "Doctor $i",
                'email' => "secretary$i@example.com",
                'password' => Hash::make('password'),
                'role' => 'secretary',
                'email_verified_at' => now(),
            ]);
        
            $graduationYear = rand(1990, 2020); 
            $experience = now()->year - $graduationYear;
            $secretary = Secretary::create([
                'user_id' => $user->id,
                'name' =>"Doctor $i$k" ,
                'birth_date' => now()->subYears(30 + $i),
                'image' => "/images/doctors/image.png",
                'salary' => 5000 + ($i * 1000),
                
            ]);

            
            $doctors->push($secretary);
        }
        foreach ($secretaries as $secretary) {
            for($i=0;$i<3;$i++){
            Certificate::create([
            'doctor_id' => $doctor->id,
            'name'=>"certificate $i"
            ]);
        }
    }
    for($i=1;$i<4;$i++)
    $appointment=Appointment::create([
                    'doctor_id' => 1,
                    'patient_id' => 1,
                    'time' => $time,
                    'date' =>$date->toDateString(),
                    'appointment_time' => $appointmentDateTime
                    //'month' => rand(1, 12),
                ]);
    for($i=1;$i<4;$i++){

        $a=720+$i;
        $treatment=Treatment::create([
                    'appointment_id' => $a,
                    'description'=>"check",
                    'x_ray'=>rand(false,true),
                    'recovered_disease'=>"Astigmatism",
                    'diagnosed_disease'=>"Eyestrain",
                    'bill'=>35000
                ]);}
                $medicines = Medicine::inRandomOrder()->take(3)->get();

// اربطهم بالجدول الوسيط مع بيانات إضافية
foreach ($medicines as $medicine) {
    $prescription->medicines()->attach($medicine->id, [
        'dose'        => rand(1, 3),
        'instructions'=> 'خذ الدواء بعد الأكل',
        'finish_date' => now()->addDays(rand(5, 20))->toDateString(),
    ]);
    }

}
}