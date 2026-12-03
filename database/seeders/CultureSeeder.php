<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Maqam'],
            [
                'title' => 'Maqam',
                'happened_on' => 'A mode, not a song',
                'place' => 'Arab, Turkish, and Persian music',
                'summary' => 'A maqam is a path of notes. The oud, the nay, and the setar do not play the same repertoire.',
                'practice' => 'Name the instrument and the tradition.',
                'source' => 'Music practice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A thousand nights, one tale'],
            [
                'title' => 'A thousand nights, one tale',
                'happened_on' => 'For children',
                'place' => 'Arabic story tradition',
                'summary' => 'Shahrazad tells stories to stay alive. Pick one short public tale, such as the fisherman, and stop.',
                'practice' => 'Do not paste a modern translation.',
                'source' => 'Public tale tradition',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Friday'],
            [
                'title' => 'Friday',
                'happened_on' => 'Jumu\'ah',
                'place' => 'Muslim communities',
                'summary' => 'The congregational prayer. A cultural calendar can note it without replacing a mosque\'s timetable.',
                'practice' => 'Prayer times are local. Do not print Makkah\'s clock for another city.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hospitality tea is not a cure'],
            [
                'title' => 'Hospitality tea is not a cure',
                'happened_on' => 'Mint, sage, or cardamom',
                'place' => 'Houses differ',
                'summary' => 'Tea is how a guest is received. It is not a prescription.',
                'practice' => 'This desk does not treat illness.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A family name and a city'],
            [
                'title' => 'A family name and a city',
                'happened_on' => 'The introduction',
                'place' => 'MENA households',
                'summary' => 'People introduce a father and a city. That is not permission to publish a tree.',
                'practice' => 'Sample names in this app are fiction.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ramadan 2026'],
            [
                'title' => 'Ramadan 2026',
                'happened_on' => 'From about 18–20 February',
                'place' => 'Muslim communities',
                'summary' => 'The fast month. Listings used here put the start around 18–20 February 2026. The night is local.',
                'practice' => 'Suhoor before dawn, iftar at maghrib. A guest does not eat in front of a fasting person in their house.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
    }
}
