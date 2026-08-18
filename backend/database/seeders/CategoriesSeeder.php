<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Stories of Care' => 'Profiles and journeys of the elders we walk with.',
            'Health & Wellness' => 'Health tips, healthcare camps and wellbeing updates.',
            'Community' => 'Outreach, events and community engagement.',
            'Fundraising' => 'Campaigns, appeals and impact of donor support.',
            'Policy & Advocacy' => 'Rights, pensions and protections for older persons.',
            'Announcements' => 'Official news and updates from the foundation.',
        ];

        foreach ($categories as $name => $description) {
            Category::query()->updateOrCreate(
                ['slug' => str($name)->slug()],
                ['name' => $name, 'description' => $description, 'is_active' => true],
            );
        }
    }
}
