<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Application;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $applications = [
            [
                'id' => 2,
                'name' => 'WhatsApp',
                'developer' => 'WhatsApp LLC',
                'version' => 'Terbaru',
                'description' => 'Aplikasi komunikasi untuk pesan dan panggilan.',
                'image' => 'applications/YnjAAYGgAET9UwxcrAWJbcJZvMiao2fHoHx729zO.png',
            ],
            [
                'id' => 3,
                'name' => 'Spotify',
                'developer' => 'Spotify AB',
                'version' => 'Terbaru',
                'description' => 'Aplikasi streaming musik dan podcast.',
                'image' => 'applications/Je7FmepbohxhLvEuMe1I0OEWPsir6HYgTAGUpKsq.jpg',
            ],
            [
                'id' => 4,
                'name' => 'Instagram',
                'developer' => 'Instagram',
                'version' => 'Terbaru',
                'description' => 'Aplikasi berbagi foto dan video.',
                'image' => 'applications/UUn5cnNKHvfqm1L5839XA44srdmhZHm4ppb4iIJQ.jpg',
            ],
            [
                'id' => 5,
                'name' => 'Google Maps',
                'developer' => 'Google',
                'version' => 'Terbaru',
                'description' => 'Aplikasi navigasi dan peta digital.',
                'image' => 'applications/uy82G8j3QjAOI8bY0tSJeamaEPw7CgDZ3Onfofzt.webp',
            ],
            [
                'id' => 6,
                'name' => 'Canva',
                'developer' => 'Canva',
                'version' => 'Terbaru',
                'description' => 'Aplikasi desain grafis dan editing.',
                'image' => 'applications/nuSbNX9GElaIwF9MQJMja7nLMJ5GyEVhz7kHCFgp.jpg',
            ],
            [
                'id' => 7,
                'name' => 'Shopee',
                'developer' => 'Shopee',
                'version' => 'Terbaru',
                'description' => 'Aplikasi belanja online.',
                'image' => 'applications/Gs8edrz4ZHOBdVKtcRBu6p3q6wyqWP5OtbAiEI2R.jpg',
            ],
            [
                'id' => 8,
                'name' => 'Duolingo',
                'developer' => 'Duolingo',
                'version' => 'Terbaru',
                'description' => 'Aplikasi pembelajaran bahasa.',
                'image' => 'applications/yWjHCtCriWnfccUtwnLKto59ycP48geZ1Bb7Z43E.webp',
            ],
            [
                'id' => 9,
                'name' => 'Google Drive',
                'developer' => 'Google',
                'version' => 'Terbaru',
                'description' => 'Aplikasi penyimpanan file berbasis cloud.',
                'image' => 'applications/PX6AcXuDV6UuwCD2O37Fx761j41TjdqDFcqedsF1.png',
            ],
        ];

        foreach ($applications as $data) {
            Application::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
