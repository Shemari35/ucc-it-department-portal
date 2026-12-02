<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\message;

class MessageSeeder extends Seeder
{
    public function run(): void
    { 
        $SentMessages = [
            [
                'name' => 'David Johnson',
                'email' => 'david.johnson@ucc.edu.jm',
                'subject' => 'Annoyances with the IT Department',
                'message' => 'Please address the ongoing issues with the IT department.',
            ],
            [
                'name' => 'Lisa Thompson',
                'email' => 'lisa.thompson@ucc.edu.jm',
                'subject' => 'I am Pleased to be on your Team',
                'message' => 'During my time here, I have been able to learn a lot and I am grateful for the opportunity to be a part of this team.',
            ],
            [
                'name' => 'Dean Gracie',
                'email' => 'dean.gracie@ucc.edu.jm',
                'subject' => 'Classes are too Difficult',
                'message' => 'I am here to complain about the length and difficulty of Mr. David  Johnsons\' classes. They are too long and I am finding it difficult to keep up with the workload.',
            ],
        ];

        foreach ($SentMessages as $messages) {
            message::updateOrCreate(
                ['email' => $messages['email']],
                $messages
            );
        }
    }
}
