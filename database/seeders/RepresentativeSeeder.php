<?php

namespace Database\Seeders;

use App\Models\Constituency;
use App\Models\Representative;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RepresentativeSeeder extends Seeder
{
    public function run(): void
    {
        $reps = [
            ['name' => 'K. Suresh Kumar',    'party' => 'LDF', 'party_ml' => 'എൽ.ഡി.എഫ്'],
            ['name' => 'Mary Thomas',        'party' => 'UDF', 'party_ml' => 'യു.ഡി.എഫ്'],
            ['name' => 'Abdul Rahman',       'party' => 'LDF', 'party_ml' => 'എൽ.ഡി.എഫ്'],
            ['name' => 'Priya Nair',         'party' => 'BJP', 'party_ml' => 'ബി.ജെ.പി'],
            ['name' => 'Rajan Pillai',       'party' => 'UDF', 'party_ml' => 'യു.ഡി.എഫ്'],
            ['name' => 'Sheela Krishnan',    'party' => 'LDF', 'party_ml' => 'എൽ.ഡി.എഫ്'],
        ];

        $constituencies = Constituency::where('type', 'mla')->take(6)->get();

        foreach ($reps as $i => $rep) {
            $user = User::create([
                'name'     => $rep['name'],
                'email'    => 'rep' . ($i + 1) . '@example.com',
                'password' => Hash::make('password'),
                'role'     => 'representative',
            ]);

            if ($constituencies->get($i)) {
                Representative::create([
                    'user_id'         => $user->id,
                    'constituency_id' => $constituencies->get($i)->id,
                    'party'           => $rep['party'],
                    'party_ml'        => $rep['party_ml'],
                    'bio'             => "Serving the people of Kerala with dedication and commitment.",
                    'is_active'       => true,
                ]);
            }
        }

        // Admin user
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);
    }
}
