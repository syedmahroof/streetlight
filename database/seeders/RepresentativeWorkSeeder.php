<?php

namespace Database\Seeders;

use App\Models\Representative;
use App\Models\RepresentativeWork;
use Illuminate\Database\Seeder;

class RepresentativeWorkSeeder extends Seeder
{
    public function run(): void
    {
        $works = [
            [
                'title'       => 'Road widening of NH-66 bypass',
                'title_ml'    => 'NH-66 ബൈപ്പാസ് റോഡ് വീതിക്കൽ',
                'description' => 'Completed widening of 12km stretch of NH-66 bypass reducing commute time by 40%.',
                'description_ml' => 'NH-66 ബൈപ്പാസിന്റെ 12 കി.മീ. ഭാഗം വീതിപ്പിച്ചു. യാത്രാ സമയം 40% കുറഞ്ഞു.',
                'category'    => 'infrastructure',
                'completed_at' => '2024-03-15',
            ],
            [
                'title'       => 'Free medical camp for 500 families',
                'title_ml'    => '500 കുടുംബങ്ങൾക്ക് സൗജന്യ മെഡിക്കൽ ക്യാമ്പ്',
                'description' => 'Organised a three-day medical camp providing free check-ups, medicines, and specialist consultations.',
                'description_ml' => 'മൂന്ന് ദിവസത്തെ മെഡിക്കൽ ക്യാമ്പ് സംഘടിപ്പിച്ചു. സൗജന്യ പരിശോധന, മരുന്ന്, സ്പെഷ്യലിസ്റ്റ് കൺസൾട്ടേഷൻ.',
                'category'    => 'health',
                'completed_at' => '2024-06-20',
            ],
            [
                'title'       => 'Smart classrooms in 10 government schools',
                'title_ml'    => '10 സർക്കാർ സ്കൂളുകളിൽ സ്മാർട്ട് ക്ലാസ്റൂം',
                'description' => 'Installed smart boards, projectors, and internet connectivity in 10 government schools under the constituency.',
                'description_ml' => 'നിയോജകമണ്ഡലത്തിലെ 10 സർക്കാർ സ്കൂളുകളിൽ സ്മാർട്ട് ബോർഡ്, പ്രൊജക്ടർ, ഇന്റർനെറ്റ് സൗകര്യം.',
                'category'    => 'education',
                'completed_at' => '2024-08-01',
            ],
            [
                'title'       => 'Pension scheme for 200 daily wage workers',
                'title_ml'    => '200 ദിവസ വേതന തൊഴിലാളികൾക്ക് പെൻഷൻ',
                'description' => 'Enrolled 200 unregistered daily wage workers into the state welfare pension scheme.',
                'description_ml' => 'രജിസ്‌ട്രേഷൻ ഇല്ലാതിരുന്ന 200 ദിവസ വേതന തൊഴിലാളികളെ സംസ്ഥാന ക്ഷേമ പെൻഷൻ പദ്ധതിയിൽ ചേർത്തു.',
                'category'    => 'welfare',
                'completed_at' => '2024-09-10',
            ],
            [
                'title'       => 'Tree plantation drive — 5000 saplings',
                'title_ml'    => 'വൃക്ഷത്തൈ നടൽ — 5000 തൈകൾ',
                'description' => 'Led a constituency-wide tree plantation drive with 5000 saplings planted across parks, roadsides, and schools.',
                'description_ml' => '5000 തൈകൾ പാർക്കുകൾ, റോഡ് വക്കുകൾ, സ്കൂളുകൾ എന്നിവിടങ്ങളിൽ നട്ടു.',
                'category'    => 'environment',
                'completed_at' => '2024-07-05',
            ],
            [
                'title'       => 'New bridge over Chaliyar River',
                'title_ml'    => 'ചാലിയാർ നദിക്ക് കുറുകെ പുതിയ പാലം',
                'description' => 'Secured ₹8 crore funding and completed construction of a new bridge connecting two villages cut off during monsoon.',
                'description_ml' => '8 കോടി രൂപ ഫണ്ട് ഉറപ്പാക്കി, മഴക്കാലത്ത് ബന്ധം നഷ്ടപ്പെടുന്ന രണ്ട് ഗ്രാമങ്ങളെ ബന്ധിക്കുന്ന പാലം പൂർത്തിയാക്കി.',
                'category'    => 'infrastructure',
                'completed_at' => '2025-01-12',
            ],
        ];

        $representatives = Representative::all();

        foreach ($representatives as $i => $rep) {
            foreach (array_slice($works, 0, rand(2, 4)) as $work) {
                RepresentativeWork::create(array_merge($work, [
                    'representative_id' => $rep->id,
                    'completed_at'      => date('Y-m-d', strtotime($work['completed_at']) + ($i * 86400 * 7)),
                ]));
            }
        }
    }
}
