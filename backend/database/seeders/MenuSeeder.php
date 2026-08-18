<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $header = Menu::query()->updateOrCreate(
            ['location' => 'header'],
            ['name' => 'Header Navigation', 'description' => 'Main navigation', 'is_active' => true],
        );

        $headerItems = [
            ['title' => 'Home', 'route' => 'home', 'sort_order' => 1],
            ['title' => 'About Us', 'route' => 'about', 'sort_order' => 2],
            ['title' => 'Programs', 'route' => 'programs.index', 'sort_order' => 3],
            ['title' => 'Services', 'route' => 'services.index', 'sort_order' => 4],
            ['title' => 'Events', 'route' => 'events.index', 'sort_order' => 5],
            ['title' => 'News', 'route' => 'news.index', 'sort_order' => 6],
            ['title' => 'Gallery', 'route' => 'gallery.index', 'sort_order' => 7],
            ['title' => 'Impact', 'route' => 'impact', 'sort_order' => 8],
            ['title' => 'Contact', 'route' => 'contact', 'sort_order' => 9],
        ];

        foreach ($headerItems as $item) {
            MenuItem::query()->updateOrCreate(
                ['menu_id' => $header->id, 'route' => $item['route']],
                $item,
            );
        }

        $footer = Menu::query()->updateOrCreate(
            ['location' => 'footer'],
            ['name' => 'Footer Links', 'description' => 'Footer navigation', 'is_active' => true],
        );

        $footerItems = [
            ['title' => 'About Us', 'route' => 'about', 'sort_order' => 1],
            ['title' => 'Our Programs', 'route' => 'programs.index', 'sort_order' => 2],
            ['title' => 'Volunteer', 'route' => 'volunteer.index', 'sort_order' => 3],
            ['title' => 'Donate', 'route' => 'donate', 'sort_order' => 4],
            ['title' => 'News & Stories', 'route' => 'news.index', 'sort_order' => 5],
            ['title' => 'FAQ', 'route' => 'faq', 'sort_order' => 6],
            ['title' => 'Privacy Policy', 'route' => 'privacy-policy', 'sort_order' => 7],
            ['title' => 'Terms of Service', 'route' => 'terms-of-service', 'sort_order' => 8],
        ];

        foreach ($footerItems as $item) {
            MenuItem::query()->updateOrCreate(
                ['menu_id' => $footer->id, 'route' => $item['route']],
                $item,
            );
        }
    }
}
