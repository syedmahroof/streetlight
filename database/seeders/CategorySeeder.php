<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::truncate();

        $categories = [
            ['name' => 'Light Not Working',    'name_ml' => 'വിളക്ക് പ്രവർത്തിക്കുന്നില്ല', 'icon' => '💡', 'color' => '#ef4444'],
            ['name' => 'Flickering Light',     'name_ml' => 'മിന്നുന്ന വിളക്ക്',            'icon' => '⚡', 'color' => '#f59e0b'],
            ['name' => 'Damaged Pole',         'name_ml' => 'കേടായ തൂണ്',                   'icon' => '🪜', 'color' => '#f97316'],
            ['name' => 'Wiring Issue',         'name_ml' => 'വയറിംഗ് പ്രശ്നം',             'icon' => '🔌', 'color' => '#8b5cf6'],
            ['name' => 'New Light Needed',     'name_ml' => 'പുതിയ വിളക്ക് ആവശ്യമാണ്',    'icon' => '🌟', 'color' => '#22c55e'],
            ['name' => 'Light Always On',      'name_ml' => 'വിളക്ക് എപ്പോഴും ഓണ്‍',      'icon' => '🔆', 'color' => '#06b6d4'],
            ['name' => 'Broken Lamp Cover',    'name_ml' => 'ഗ്ലോബ് കേടായി',               'icon' => '🔮', 'color' => '#a855f7'],
            ['name' => 'Other Electrical',     'name_ml' => 'മറ്റ് വൈദ്യുതി പ്രശ്നം',     'icon' => '🔧', 'color' => '#6b7280'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
