<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\District;
use App\Models\Representative;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $citizens = User::factory(12)->create(['role' => 'citizen']);
        $districts = District::all();
        $categories = Category::all();
        $representatives = Representative::all();

        // Kerala coordinates: [lat, lng] for realistic placement
        $keralaLocations = [
            ['lat' => 10.8505, 'lng' => 76.2711, 'name' => 'Thrissur'],
            ['lat' => 9.9312,  'lng' => 76.2673, 'name' => 'Ernakulam'],
            ['lat' => 11.2588, 'lng' => 75.7804, 'name' => 'Kozhikode'],
            ['lat' => 8.5241,  'lng' => 76.9366, 'name' => 'Thiruvananthapuram'],
            ['lat' => 11.8745, 'lng' => 75.3704, 'name' => 'Kannur'],
            ['lat' => 10.5276, 'lng' => 76.2144, 'name' => 'Palakkad'],
            ['lat' => 9.5916,  'lng' => 76.5222, 'name' => 'Kottayam'],
            ['lat' => 10.0015, 'lng' => 76.3145, 'name' => 'Perumbavoor'],
            ['lat' => 8.8932,  'lng' => 76.6141, 'name' => 'Kollam'],
            ['lat' => 10.7867, 'lng' => 76.6548, 'name' => 'Kodungallur'],
            ['lat' => 9.2648,  'lng' => 76.7870, 'name' => 'Adoor'],
            ['lat' => 10.1632, 'lng' => 76.3416, 'name' => 'Angamaly'],
        ];

        $sampleReports = [
            ['title' => 'Street light near railway station not working for 3 months', 'description' => 'The street light pole near Thrissur Railway Station main entrance has been non-functional for 3 months. Women feel unsafe at night. Pole number KL-2847.', 'status' => 'pending', 'pole' => 'KL-2847'],
            ['title' => 'Flickering light on Main Road causing accidents', 'description' => 'A flickering street light near MG Road junction is causing confusion for drivers at night. Has been like this for 6 weeks.', 'status' => 'acknowledged', 'pole' => 'KL-1203'],
            ['title' => 'Entire street dark — 5 lights out in a row', 'description' => 'From the hospital gate to the bus stop, 5 consecutive lights are out. The whole stretch is pitch dark from 8pm. Very dangerous.', 'status' => 'in_progress', 'pole' => null],
            ['title' => 'Light repaired — marking as fixed ✓', 'description' => 'The street light near Panchayat office that was reported last month has been fixed by KSEB. Confirming resolution.', 'status' => 'resolved', 'pole' => 'KL-0099'],
            ['title' => 'Damaged pole leaning dangerously over road', 'description' => 'A light pole near the school entrance is leaning severely due to last month\'s storm. Very dangerous for children. Needs urgent attention.', 'status' => 'pending', 'pole' => 'KL-3311'],
            ['title' => 'Wiring exposed near water body — safety hazard', 'description' => 'The wiring of the street light near the canal has come loose and is exposed. With the water level rising, this is extremely dangerous.', 'status' => 'acknowledged', 'pole' => 'KL-0778'],
            ['title' => 'Light stays on all day — wasting electricity', 'description' => 'One street light near the temple junction stays on even during daytime. Has been like this for weeks. KSEB needs to fix the sensor.', 'status' => 'pending', 'pole' => null],
            ['title' => 'New light needed at unlit bus stop', 'description' => 'The bus stop near the market has no street light at all. People waiting after dark face serious safety issues especially women and elderly.', 'status' => 'in_progress', 'pole' => null],
            ['title' => 'Broken globe — light not spreading properly', 'description' => 'The plastic cover of the street light near town hall is broken. The light quality has reduced significantly and glass shards are on the road.', 'status' => 'resolved', 'pole' => 'KL-4422'],
            ['title' => 'Light pole hit by vehicle — completely broken', 'description' => 'A vehicle hit the light pole near the petrol station. The pole is broken at the base and lying on the road edge. Need emergency repair.', 'status' => 'pending', 'pole' => 'KL-1987'],
            ['title' => 'Flickering causing epilepsy risk near hospital', 'description' => 'A severely flickering light right outside the eye hospital is dangerous for patients with light sensitivity. Hospital management has also complained.', 'status' => 'acknowledged', 'pole' => 'KL-5543'],
            ['title' => 'Dark stretch on coastal road — 3 lights out', 'description' => 'Three lights on the coastal road stretch are non-functional. Fishermen returning late at night have had close calls. Urgent repair needed.', 'status' => 'in_progress', 'pole' => null],
        ];

        foreach ($sampleReports as $i => $report) {
            $loc = $keralaLocations[$i % count($keralaLocations)];
            // Add slight random offset for realism
            $latOffset = (rand(-50, 50) / 1000);
            $lngOffset = (rand(-50, 50) / 1000);

            Complaint::create([
                'user_id' => $citizens->get($i % $citizens->count())->id,
                'representative_id' => $representatives->isNotEmpty() ? $representatives->get($i % $representatives->count())?->id : null,
                'category_id' => $categories->get($i % $categories->count())->id,
                'district_id' => $districts->get($i % $districts->count())->id,
                'title' => $report['title'],
                'description' => $report['description'],
                'location' => $loc['name'],
                'latitude' => round($loc['lat'] + $latOffset, 7),
                'longitude' => round($loc['lng'] + $lngOffset, 7),
                'pole_number' => $report['pole'],
                'status' => $report['status'],
                'is_public' => true,
                'upvotes_count' => rand(0, 120),
                'verified_count' => rand(0, 80),
                'views_count' => rand(15, 600),
            ]);
        }
    }
}
