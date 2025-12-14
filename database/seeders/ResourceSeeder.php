<?php
// database/seeders/ResourceSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Resource;

class ResourceSeeder extends Seeder
{
    public function run(): void
    {
        Resource::create([
            'title' => 'The Competitive Programmer’s Handbook',
            'description' => 'A comprehensive free book covering all fundamental algorithms and data structures.',
            'link' => 'https://cp-algorithms.com/',
            'topic' => 'Algorithms',
        ]);

        Resource::create([
            'title' => 'Awesome C++',
            'description' => 'A curated list of awesome C++ libraries, resources and software.',
            'link' => 'https://github.com/fffaraz/awesome-cpp',
            'topic' => 'C++',
        ]);

        Resource::create([
            'title' => 'VisuAlgo',
            'description' => 'An engaging visualizer for common data structures and algorithms.',
            'link' => 'https://visualgo.net/',
            'topic' => 'Data Structures',
        ]);
    }
}
