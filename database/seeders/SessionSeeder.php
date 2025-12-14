<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Session; // 💡 Import your Session model

class SessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define the sessions data including the image paths
        $sessionsData = [
            [
                'title' => "C++ Utils for Problem Solving",
                'speaker' => "Soufyan Rachdi",
                'location' => "Discord",
                'date_scheduled' => "10/11/2025",
                'time_scheduled' => "20:00",
                'is_live' => true,
                'topic' => "Algorithms",
                'image_url' => "/images/image1.jpg", // 💡 Your specified link
            ],
            [
                'title' => "Complexity and search algorithms",
                'speaker' => "Iyed Hassen",
                'location' => "The Hive",
                'date_scheduled' => "15/10/2025",
                'time_scheduled' => "14:00",
                'is_live' => false,
                'topic' => "Data Structures",
                'image_url' => "/images/image2.jpg", // 💡 Your specified link
            ],
            [
                'title' => "Two Pointers Technique Overview",
                'speaker' => "Yahya Drine",
                'location' => "Amphi 4",
                'date_scheduled' => "22/10/2025",
                'time_scheduled' => "14:00",
                'is_live' => false,
                'topic' => "Techniques",
                'image_url' => "/images/image3.jpg", // 💡 Your specified link
            ],
            [
                'title' => "Graphs and DFS/BFS",
                'speaker' => "Soufyan Rachdi",
                'location' => "Online",
                'date_scheduled' => "01/12/2025",
                'time_scheduled' => "10:00",
                'is_live' => false,
                'topic' => "Algorithms",
                'image_url' => "/images/image4.jpg", // Using /images/image4.jpg for the fourth entry
            ],
            // Add more entries here if needed for testing filtering!
        ];

        // 💡 Loop through the array and insert each session into the database
        foreach ($sessionsData as $session) {
            Session::create($session);
        }

        // Alternative: Use the static insert method for better performance if you have hundreds of records
        // Session::insert($sessionsData);
    }
}
