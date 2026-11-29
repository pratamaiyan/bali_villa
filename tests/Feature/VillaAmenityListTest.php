<?php

namespace Tests\Feature;

use App\Models\Villa;
use Tests\TestCase;

class VillaAmenityListTest extends TestCase
{
    public function test_reads_an_array(): void
    {
        $villa = new Villa(['amenities' => ['WiFi', ' Kolam Renang ', '', 'AC']]);

        $this->assertSame(['WiFi', 'Kolam Renang', 'AC'], $villa->amenityList());
    }

    public function test_reads_the_comma_separated_string_saved_by_the_admin_form(): void
    {
        $villa = new Villa(['amenities' => "WiFi, AC,\nKolam Renang"]);

        $this->assertSame(['WiFi', 'AC', 'Kolam Renang'], $villa->amenityList());
    }

    public function test_reads_plain_text_stored_without_json_encoding(): void
    {
        $villa = new Villa;
        $villa->setRawAttributes(['amenities' => 'WiFi, Dapur'], true);

        $this->assertSame(['WiFi', 'Dapur'], $villa->amenityList());
    }

    public function test_reads_a_json_array_stored_as_a_string(): void
    {
        $villa = new Villa(['amenities' => '["WiFi","Spa"]']);

        $this->assertSame(['WiFi', 'Spa'], $villa->amenityList());
    }

    public function test_unwraps_a_string_that_was_json_encoded_twice(): void
    {
        $villa = new Villa;
        $villa->setRawAttributes(['amenities' => json_encode(json_encode('WiFi, AC, Gym'))], true);

        $this->assertSame(['WiFi', 'AC', 'Gym'], $villa->amenityList());
    }

    public function test_returns_nothing_for_empty_or_odd_values(): void
    {
        $this->assertSame([], (new Villa)->amenityList());
        $this->assertSame([], (new Villa(['amenities' => '']))->amenityList());
        $this->assertSame(['WiFi'], (new Villa(['amenities' => ['WiFi', ['nested']]]))->amenityList());
    }
}
