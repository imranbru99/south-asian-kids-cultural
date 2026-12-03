<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Birbal at the court'],
            [
                'title' => 'Birbal at the court',
                'happened_on' => 'A children\'s tale',
                'place' => 'North India',
                'summary' => 'A witty minister at Akbar\'s court. The jokes are told, not archived as minutes.',
                'practice' => 'Pick one short public joke. Do not add a moral the story does not have.',
                'source' => 'Public folktale',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ganga aarti'],
            [
                'title' => 'Ganga aarti',
                'happened_on' => 'Dusk',
                'place' => 'Varanasi and Haridwar',
                'summary' => 'Lamps at the river. The two cities do not hold the same gathering.',
                'practice' => 'Name the ghat.',
                'source' => 'Public rite',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Alpana and kolam'],
            [
                'title' => 'Alpana and kolam',
                'happened_on' => 'Drawn at dawn',
                'place' => 'Bengal and Tamil homes',
                'summary' => 'Rice-flour drawings at the door. The motif is regional.',
                'practice' => 'Use powder on the ground, not paint on a neighbour\'s step.',
                'source' => 'House craft',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Bharatanatyam and Kathak'],
            [
                'title' => 'Bharatanatyam and Kathak',
                'happened_on' => 'Two stages',
                'place' => 'Tamil Nadu and the north',
                'summary' => 'Bharatanatyam is a temple-descended solo form. Kathak is a storytelling form with a different spine.',
                'practice' => 'Name the form and the teacher. Do not call both belly dance.',
                'source' => 'Dance lineages',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A kitchen spice is not a cure'],
            [
                'title' => 'A kitchen spice is not a cure',
                'happened_on' => 'Ayurveda in the house',
                'place' => 'South Asia',
                'summary' => 'Turmeric and tulsi sit in kitchens. A vaidya\'s prescription is a different document.',
                'practice' => 'This desk stores the cultural place of a ingredient. It does not dose anyone.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A gotra is not a hobby'],
            [
                'title' => 'A gotra is not a hobby',
                'happened_on' => 'Clan name',
                'place' => 'Some Hindu families',
                'summary' => 'A gotra is recited at a wedding to check a marriage rule. It is not a quiz answer.',
                'practice' => 'Leave it blank unless the family wants it written.',
                'source' => 'Family record',
            ]
        );
    }
}
