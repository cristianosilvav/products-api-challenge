<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'new',
            'sale',
            'popular',
            'featured',
            'limited',
        ];

        foreach ($names as $name) {
            Tag::create([
                'name' => $name,
            ]);
        }
    }
}