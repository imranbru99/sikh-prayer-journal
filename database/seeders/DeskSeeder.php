<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ArdasPage::query()->updateOrCreate(
            ['page_title' => 'Page 1'],
            [
                'page_title' => 'Page 1',
                'offered_on' => '2026-12-02',
                'included_name' => 'Included 1',
                'private' => true,
                'at_gurdwara' => true,
                'minutes' => 3,
                'words' => 'Notes for words on record 1.'
            ]
        );
        \App\Models\ArdasPage::query()->updateOrCreate(
            ['page_title' => 'Page 2'],
            [
                'page_title' => 'Page 2',
                'offered_on' => '2026-12-03',
                'included_name' => 'Included 2',
                'private' => false,
                'at_gurdwara' => false,
                'minutes' => 7,
                'words' => 'Notes for words on record 2.'
            ]
        );
        \App\Models\ArdasPage::query()->updateOrCreate(
            ['page_title' => 'Page 3'],
            [
                'page_title' => 'Page 3',
                'offered_on' => '2026-12-04',
                'included_name' => 'Included 3',
                'private' => true,
                'at_gurdwara' => true,
                'minutes' => 11,
                'words' => 'Notes for words on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Ardaspage Gurdwara',
                'reach' => 'desk1@sikh-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Ardaspage Gurdwara',
                'reach' => 'desk2@sikh-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Ardaspage Gurdwara',
                'reach' => 'desk3@sikh-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
