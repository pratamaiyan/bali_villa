<?php

namespace Tests\Feature;

use App\Models\Villa;
use Tests\TestCase;

class IconTest extends TestCase
{
    public function test_amenity_names_map_to_icons(): void
    {
        $this->assertSame('wifi', Villa::amenityIcon('WiFi'));
        $this->assertSame('air-conditioner', Villa::amenityIcon('AC'));
        $this->assertSame('swimming-pool', Villa::amenityIcon('Kolam Renang Infinity'));
        $this->assertSame('kitchen-table', Villa::amenityIcon('Dapur'));
        $this->assertSame('yoga', Villa::amenityIcon('Yoga Room'));
        $this->assertNull(Villa::amenityIcon('Taman Tropis'));
    }

    public function test_every_icon_used_in_views_exists_in_public_image(): void
    {
        $names = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views')));

        foreach ($files as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }
            // <x-icon name="wifi"> dan <x-icon :name="..."> tidak ikut; yang statis saja
            preg_match_all('/<x-icon\s+name="([a-z-]+)"/', file_get_contents($file->getPathname()), $m);
            array_push($names, ...$m[1]);
        }

        $this->assertNotEmpty($names);
        foreach (array_unique($names) as $name) {
            $this->assertFileExists(public_path("image/{$name}.png"), "Ikon '{$name}' tidak ditemukan di public/image");
        }
    }

    public function test_icon_component_renders_image_tag(): void
    {
        $html = view('components.icon', ['name' => 'wifi'])->render();

        $this->assertStringContainsString('image/wifi.png', $html);
        $this->assertStringContainsString('invert', view('components.icon', ['name' => 'wifi', 'light' => true])->render());
    }
}
