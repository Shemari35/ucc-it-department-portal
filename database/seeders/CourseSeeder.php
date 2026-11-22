<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'course_code' => 'CIT101',
                'course_name' => 'Introduction to Computing',
                'credits' => 3,
                'prerequisites' => 'None',
                'description' => 'An introduction to computer systems, hardware, software and information technology.',
            ],
            [
                'course_code' => 'CIT102',
                'course_name' => 'Computer Programming',
                'credits' => 3,
                'prerequisites' => 'None',
                'description' => 'Introduces programming concepts, problem solving and basic software development.',
            ],
            [
                'course_code' => 'CIT103',
                'course_name' => 'Database Management',
                'credits' => 3,
                'prerequisites' => 'CIT101',
                'description' => 'Covers database concepts, relational databases, SQL and database design.',
            ],
            [
                'course_code' => 'CIT104',
                'course_name' => 'Networking Fundamentals',
                'credits' => 3,
                'prerequisites' => 'CIT101',
                'description' => 'Introduces computer networks, network devices, protocols and communication.',
            ],
            [
                'course_code' => 'CIT105',
                'course_name' => 'Web Development',
                'credits' => 3,
                'prerequisites' => 'CIT102',
                'description' => 'Covers HTML, CSS, JavaScript and the fundamentals of developing websites.',
            ],
            [
                'course_code' => 'CIT106',
                'course_name' => 'Operating Systems',
                'credits' => 3,
                'prerequisites' => 'CIT101',
                'description' => 'Explores operating system functions, processes, memory and file management.',
            ],
            [
                'course_code' => 'CIT107',
                'course_name' => 'Systems Analysis and Design',
                'credits' => 3,
                'prerequisites' => 'CIT102',
                'description' => 'Introduces system development methods, requirements gathering and system design.',
            ],
            [
                'course_code' => 'CIT108',
                'course_name' => 'Cybersecurity Fundamentals',
                'credits' => 3,
                'prerequisites' => 'CIT104',
                'description' => 'Introduces information security, threats, vulnerabilities and security controls.',
            ],
            [
                'course_code' => 'CIT109',
                'course_name' => 'Cloud Computing',
                'credits' => 3,
                'prerequisites' => 'CIT104',
                'description' => 'Explores cloud services, deployment models, virtualisation and cloud infrastructure.',
            ],
            [
                'course_code' => 'CIT110',
                'course_name' => 'Software Engineering',
                'credits' => 3,
                'prerequisites' => 'CIT102',
                'description' => 'Covers software development processes, testing, maintenance and project management.',
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['course_code' => $course['course_code']],
                $course
            );
        }
    }
}
