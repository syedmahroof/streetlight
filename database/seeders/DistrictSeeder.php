<?php

namespace Database\Seeders;

use App\Models\Constituency;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            ['name' => 'Thiruvananthapuram', 'name_ml' => 'തിരുവനന്തപുരം'],
            ['name' => 'Kollam',              'name_ml' => 'കൊല്ലം'],
            ['name' => 'Pathanamthitta',     'name_ml' => 'പത്തനംതിട്ട'],
            ['name' => 'Alappuzha',          'name_ml' => 'ആലപ്പുഴ'],
            ['name' => 'Kottayam',           'name_ml' => 'കോട്ടയം'],
            ['name' => 'Idukki',             'name_ml' => 'ഇടുക്കി'],
            ['name' => 'Ernakulam',          'name_ml' => 'എറണാകുളം'],
            ['name' => 'Thrissur',           'name_ml' => 'തൃശ്ശൂർ'],
            ['name' => 'Palakkad',           'name_ml' => 'പാലക്കാട്'],
            ['name' => 'Malappuram',         'name_ml' => 'മലപ്പുറം'],
            ['name' => 'Kozhikode',          'name_ml' => 'കോഴിക്കോട്'],
            ['name' => 'Wayanad',            'name_ml' => 'വയനാട്'],
            ['name' => 'Kannur',             'name_ml' => 'കണ്ണൂർ'],
            ['name' => 'Kasaragod',          'name_ml' => 'കാസർഗോഡ്'],
        ];

        foreach ($districts as $i => $district) {
            $d = District::create($district);

            // Create sample MLA constituencies per district
            $constituencies = [
                ['name' => "{$district['name']} North", 'name_ml' => "{$district['name_ml']} വടക്ക്", 'type' => 'mla', 'number' => ($i * 10) + 1],
                ['name' => "{$district['name']} South", 'name_ml' => "{$district['name_ml']} തെക്ക്", 'type' => 'mla', 'number' => ($i * 10) + 2],
                ['name' => "{$district['name']} Central", 'name_ml' => "{$district['name_ml']} മദ്ധ്യം", 'type' => 'mla', 'number' => ($i * 10) + 3],
            ];

            foreach ($constituencies as $constituency) {
                Constituency::create(array_merge($constituency, ['district_id' => $d->id]));
            }

            // One MP constituency per district
            Constituency::create([
                'name'        => $district['name'],
                'name_ml'     => $district['name_ml'],
                'type'        => 'mp',
                'number'      => $i + 1,
                'district_id' => $d->id,
            ]);
        }
    }
}
