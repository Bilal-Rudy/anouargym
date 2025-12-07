<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use Illuminate\Support\Str;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $membersData = [
            ['name'=>'Ali Boulanouar','email'=>'ali@example.com','phone'=>'0600000001','age'=>25],
            ['name'=>'Sara Hammi','email'=>'sara@example.com','phone'=>'0600000002','age'=>22],
            ['name'=>'Mohamed Idrissi','email'=>'mohamed@example.com','phone'=>'0600000003','age'=>30],
            ['name'=>'Youssef Bensaid','email'=>'youssef@example.com','phone'=>'0600000004','age'=>28],
            ['name'=>'Leila Fassi','email'=>'leila@example.com','phone'=>'0600000005','age'=>26],
            ['name'=>'Rachid Kabbaj','email'=>'rachid@example.com','phone'=>'0600000006','age'=>35],
            ['name'=>'Fatima Zahra','email'=>'fatima@example.com','phone'=>'0600000007','age'=>24],
            ['name'=>'Hassan Amrani','email'=>'hassan@example.com','phone'=>'0600000008','age'=>27],
            ['name'=>'Najat El Idrissi','email'=>'najat@example.com','phone'=>'0600000009','age'=>29],
            ['name'=>'Karim Benjelloun','email'=>'karim@example.com','phone'=>'0600000010','age'=>31],
        ];

        $genders = ['male', 'female'];
        $placeholderImages = [
            'members/placeholder1.jpg',
            'members/placeholder2.jpg',
            'members/placeholder3.jpg'
        ];

        foreach ($membersData as $data) {
            Member::create([
                'name' => $data['name'],
                'gender' => $genders[array_rand($genders)], // genre aléatoire
                'email' => $data['email'],
                'phone' => $data['phone'],
                'age' => $data['age'],
                'image' => $placeholderImages[array_rand($placeholderImages)], // image aléatoire
                'registration_date' => now()->subDays(rand(0,30)),
                'renewal_date' => now()->addMonths(rand(1,12)),
                'end_date' => now()->addMonths(rand(12,24)),
            ]);
        }
    }
}
