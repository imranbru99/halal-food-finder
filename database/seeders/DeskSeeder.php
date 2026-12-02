<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\HalalPlace::query()->updateOrCreate(
            ['place_name' => 'Restaurant 1'],
            [
                'place_name' => 'Restaurant 1',
                'city_name' => 'City 1',
                'certifier' => 'Certification 1',
                'checked_on' => '2026-12-02',
                'current' => true,
                'cuisine' => 'Cuisine 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\HalalPlace::query()->updateOrCreate(
            ['place_name' => 'Restaurant 2'],
            [
                'place_name' => 'Restaurant 2',
                'city_name' => 'City 2',
                'certifier' => 'Certification 2',
                'checked_on' => '2026-12-03',
                'current' => false,
                'cuisine' => 'Cuisine 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\HalalPlace::query()->updateOrCreate(
            ['place_name' => 'Restaurant 3'],
            [
                'place_name' => 'Restaurant 3',
                'city_name' => 'City 3',
                'certifier' => 'Certification 3',
                'checked_on' => '2026-12-04',
                'current' => true,
                'cuisine' => 'Cuisine 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Halalplate Masjid',
                'reach' => 'desk1@halal-food-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Halalplate Masjid',
                'reach' => 'desk2@halal-food-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Halalplate Masjid',
                'reach' => 'desk3@halal-food-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
