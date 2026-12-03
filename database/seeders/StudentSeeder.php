<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['nis' => '12510807', 'name' => 'Ahmad Rhezki Prasetya'],
            ['nis' => '12510943', 'name' => 'Faiz Alin Nuha'],
            ['nis' => '12511180', 'name' => 'Muhammad Gerrard Habibie', 'role' => 'admin'],
            ['nis' => '12511362', 'name' => 'Shofia Kamilah Wahyudi'],
            ['nis' => '12511114', 'name' => 'Muhamad Iqbal Ramadan'],
            ['nis' => '12511123', 'name' => 'Muhamad Rafi Aenal Yakin'],
            ['nis' => '12510899', 'name' => 'Daniyal Hafiidz Prasetyo'],
            ['nis' => '12510929', 'name' => 'Eka Nurfitria Septiani'],
            ['nis' => '12510917', 'name' => 'Dimas Hadi Syandana'],
            ['nis' => '12511080', 'name' => 'Mochammad Hifzhi Syaukani'],
            ['nis' => '12511411', 'name' => 'Yazid Diansyah'],
            ['nis' => '12510955', 'name' => 'Franda Green Aurora'],
            ['nis' => '12511066', 'name' => 'Maulana Ibrahim Hadad'],
            ['nis' => '12511143', 'name' => 'Muhammad Agha'],
            ['nis' => '12510821', 'name' => 'Alfira Ramadhani'],
            ['nis' => '12511245', 'name' => 'Nara Andra Tyaga'],
            ['nis' => '12511309', 'name' => 'Raffasya Javas Niscala Widjaja'],
            ['nis' => '12510817', 'name' => 'Albertus Pandu Wiyanto'],
            ['nis' => '12511108', 'name' => 'Muhamad Fedliansyah Ilham'],
            ['nis' => '12511234', 'name' => 'Nadirat Rakha Hafidzan'],
            ['nis' => '12511082', 'name' => 'Moh. Khanapi'],
            ['nis' => '12510810', 'name' => 'Aina Azani Prasanti'],
            ['nis' => '12511243', 'name' => 'Nandio Difanusantara Maftuh'],
            ['nis' => '12511334', 'name' => 'Richou Alberto Gani'],
            ['nis' => '12511279', 'name' => 'Prabu Alexandria Ardev'],
            ['nis' => '12511058', 'name' => 'Manu Caimpiyana Bhimasena'],
            ['nis' => '12511314', 'name' => 'Rafli Halomoan'],
            ['nis' => '12510927', 'name' => 'Dyaza Iftikhar Amriel'],
            ['nis' => '12510780', 'name' => 'Achiera Qanita Fasyqila'],
            ['nis' => '12510977', 'name' => 'Hannan Azizie Muharyo'],
            ['nis' => '12510779', 'name' => 'Abdurrafi Firlan Putra'],
            ['nis' => '12510985', 'name' => 'Ihsan Mubina'],
            ['nis' => '12510890', 'name' => 'Cendikia Prananta Ardian'],
            ['nis' => '12510860', 'name' => 'Audrico Keena Setiadi'],
            ['nis' => '12510803', 'name' => 'Ahmad Adjie Megananda'],
        ];

        foreach ($students as $student) {
            User::updateOrCreate(
                ['nis' => $student['nis']],
                [
                    'name' => $student['name'],
                    'email' => null,
                    'password' => $student['nis'],
                    'role' => $student['role'] ?? 'siswa',
                ]
            );
        }
    }
}
