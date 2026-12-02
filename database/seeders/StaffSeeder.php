<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffSeeder extends Seeder
{
    public function run(): void
    { 
        $staffMembers = [
            [
                'name' => 'Dr. Michael Brown',
                'position' => 'Head of Department',
                'department' => 'Information Technology',
                'email' => 'michael.brown@ucc.edu.jm',
                'phone' => '876-555-1001',
                'photo' => 'staff/michael_brown.jpg',
                'bio' => 'Head of the Information Technology Department.',
            ],
            [
                'name' => 'Mrs. Karen Williams',
                'position' => 'Senior Lecturer',
                'department' => 'Information Technology',
                'email' => 'karen.williams@ucc.edu.jm',
                'phone' => '876-555-1002',
                'photo' => 'staff/karen_williams.jpg',
                'bio' => 'Lecturer specialising in software development.',
            ],
            [
                'name' => 'Mr. David Johnson',
                'position' => 'Lecturer',
                'department' => 'Information Technology',
                'email' => 'david.johnson@ucc.edu.jm',
                'phone' => '876-555-1003',
                'photo' => 'staff/david_johnson.jpg',
                'bio' => 'Lecturer specialising in computer networking.',
            ],
            [
                'name' => 'Mrs. Lisa Thompson',
                'position' => 'Lecturer',
                'department' => 'Information Technology',
                'email' => 'lisa.thompson@ucc.edu.jm',
                'phone' => '876-555-1004',
                'photo' => 'staff/lisa_thompson.jpg',
                'bio' => 'Lecturer specialising in database management.',
            ],
            [
                'name' => 'Mr. Andre Campbell',
                'position' => 'IT Technician',
                'department' => 'Information Technology',
                'email' => 'andre.campbell@ucc.edu.jm',
                'phone' => '876-555-1005',
                'photo' => 'staff/andre_campbell.jpg',
                'bio' => 'Provides technical support for the department.',
            ],
        ];

        foreach ($staffMembers as $staff) {
            Staff::updateOrCreate(
                ['email' => $staff['email']],
                $staff
            );
        }
    }
}
