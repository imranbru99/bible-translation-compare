<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ParallelVerse::query()->updateOrCreate(
            ['verse_ref' => 'Verse 1'],
            [
                'verse_ref' => 'Verse 1',
                'left_text' => 'First translation 1',
                'right_name' => 'kjv',
                'compared_on' => '2026-12-02',
                'difference' => 'Difference you noticed 1',
                'teach' => true,
                'comment' => 'Notes for comment on record 1.'
            ]
        );
        \App\Models\ParallelVerse::query()->updateOrCreate(
            ['verse_ref' => 'Verse 2'],
            [
                'verse_ref' => 'Verse 2',
                'left_text' => 'First translation 2',
                'right_name' => 'esv',
                'compared_on' => '2026-12-03',
                'difference' => 'Difference you noticed 2',
                'teach' => false,
                'comment' => 'Notes for comment on record 2.'
            ]
        );
        \App\Models\ParallelVerse::query()->updateOrCreate(
            ['verse_ref' => 'Verse 3'],
            [
                'verse_ref' => 'Verse 3',
                'left_text' => 'First translation 3',
                'right_name' => 'niv',
                'compared_on' => '2026-12-04',
                'difference' => 'Difference you noticed 3',
                'teach' => true,
                'comment' => 'Notes for comment on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Parallelpage Ministry',
                'reach' => 'desk1@bible-translation-compare.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Parallelpage Ministry',
                'reach' => 'desk2@bible-translation-compare.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Parallelpage Ministry',
                'reach' => 'desk3@bible-translation-compare.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
