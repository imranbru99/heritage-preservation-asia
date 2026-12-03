<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Guqin'],
            [
                'title' => 'Guqin',
                'happened_on' => 'Scholar\'s zither',
                'place' => 'China',
                'summary' => 'A seven-string zither with a written repertoire. Playing it is a studied art, not background music for a shop.',
                'practice' => 'Name the piece and the player if you record a note. Do not upload a commercial recording.',
                'source' => 'Instrument history',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Jingju'],
            [
                'title' => 'Jingju',
                'happened_on' => 'Opera archive',
                'place' => 'Beijing and beyond',
                'summary' => 'Peking opera: sheng, dan, jing, chou. The painted face is a role, not a costume party.',
                'practice' => 'Archive the play, the role, and the company. Do not store a bootleg.',
                'source' => 'Opera reference',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'New Year greetings'],
            [
                'title' => 'New Year greetings',
                'happened_on' => 'The visit week',
                'place' => 'Chinese households',
                'summary' => 'Gong xi fa cai is a wish for the new year, not a demand.',
                'practice' => 'Elders sit. Younger people pour tea where that is the house custom.',
                'source' => 'Everyday custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'New Year phrase'],
            [
                'title' => 'New Year phrase',
                'happened_on' => '春节快乐',
                'place' => 'Mandarin',
                'summary' => 'Chūnjié kuàilè means Happy Spring Festival. 你好 is the ordinary hello.',
                'practice' => 'Tone marks matter. Do not teach a phrase you have not heard spoken.',
                'source' => 'Standard Mandarin',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Gift with both hands'],
            [
                'title' => 'Gift with both hands',
                'happened_on' => 'A visit',
                'place' => 'East Asian hosts differ',
                'summary' => 'Presenting an object with both hands is common courtesy in many Chinese, Korean, and Japanese rooms. The words that go with it are not the same.',
                'practice' => 'Learn the phrase of the house you are entering. Do not use one bow for three countries.',
                'source' => 'Etiquette guides',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Paper couplets'],
            [
                'title' => 'Paper couplets',
                'happened_on' => 'Before New Year',
                'place' => 'China',
                'summary' => 'Duilian are written and pasted before the reunion dinner.',
                'practice' => 'Practice on scrap. A crooked couplet is a draft, not a door.',
                'source' => 'Festival custom',
            ]
        );
    }
}
