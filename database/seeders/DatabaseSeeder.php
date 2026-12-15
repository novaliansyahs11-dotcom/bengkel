<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Customer,Motorcycle,Mechanic,Service,Schedule};

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create(['name'=>'Administrator Bintang Motor','email'=>'admin@bintangmotor.com','password'=>Hash::make('Admin123!'),'role'=>'admin','phone'=>'081234567890']);
        $customerUser = User::create(['name'=>'Pelanggan Demo','email'=>'pelanggan@bintangmotor.com','password'=>Hash::make('Pelanggan123!'),'role'=>'pelanggan','phone'=>'081298765432','address'=>'Jl. Raya Motor No. 10']);
        $customer = Customer::create(['user_id'=>$customerUser->id,'phone'=>'081298765432','address'=>'Jl. Raya Motor No. 10']);
        Motorcycle::create(['customer_id'=>$customer->id,'brand'=>'Honda','type'=>'Vario 160','year'=>2024,'plate_number'=>'B 1234 BM','frame_number'=>'MH1RKA214PK000001','engine_number'=>'K2FA1000001']);

        Mechanic::insert([
            ['name'=>'Ahmad Santoso','phone'=>'081111111111','specialization'=>'Mesin','is_active'=>true,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Dwi Prasetyo','phone'=>'082222222222','specialization'=>'Rem & CVT','is_active'=>true,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Rudi Hartono','phone'=>'083333333333','specialization'=>'Kelistrikan','is_active'=>true,'created_at'=>now(),'updated_at'=>now()],
        ]);

        foreach ([
            ['Service Ringan','Pemeriksaan umum dan penyesuaian kendaraan',75000,45],
            ['Service Lengkap','Pemeriksaan menyeluruh sistem mesin dan keselamatan',250000,120],
            ['Ganti Oli','Penggantian oli mesin dengan oli berkualitas',65000,30],
            ['Tune Up','Penyetelan mesin untuk performa optimal',175000,90],
            ['Pemeriksaan Rem','Pemeriksaan kampas, cakram, dan sistem pengereman',50000,30],
            ['Pemeriksaan CVT','Pemeriksaan dan penyetelan sistem transmisi otomatis',85000,60],
        ] as $service) {
            Service::create(['name'=>$service[0],'description'=>$service[1],'estimated_price'=>$service[2],'duration_minutes'=>$service[3],'is_active'=>true]);
        }
        for ($i=0;$i<14;$i++) {
            $date=now()->addDays($i)->toDateString();
            foreach(['08:00','10:00','13:00','15:00'] as $time) Schedule::create(['date'=>$date,'time'=>$time,'capacity'=>4]);
        }
    }
}
