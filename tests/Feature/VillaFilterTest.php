<?php

namespace Tests\Feature;

use App\Models\Villa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VillaFilterTest extends TestCase
{
    use RefreshDatabase;

    /** Teks halaman tanpa tag, spasi dirapatkan (markup Blade memecah kalimat ke beberapa baris). */
    private function text(string $html): string
    {
        return trim(preg_replace('/\s+/u', ' ', strip_tags($html)));
    }

    /** Markup <article> villa dengan nama tertentu di daftar hasil (nama ada di tautan di dalam <h3>). */
    private function article(string $html, string $name): string
    {
        foreach (explode('<article', $html) as $chunk) {
            if (preg_match('/>'.preg_quote($name, '/').'<\/(a|h3)>/', $chunk)) {
                return substr($chunk, 0, strpos($chunk, '</article>'));
            }
        }
        $this->fail("Villa {$name} tidak ada di daftar");
    }

    private function villa(array $overrides = []): Villa
    {
        return Villa::create(array_merge([
            'name' => 'Villa Uji',
            'location' => 'Ubud, Bali',
            'description' => 'Villa untuk pengujian.',
            'price_per_night' => 1000000,
            'bedrooms' => 2,
            'bathrooms' => 1,
            'capacity' => 4,
            'is_active' => true,
        ], $overrides));
    }

    public function test_search_button_submits_search_filters_and_sort_together(): void
    {
        $this->villa();

        $html = $this->get(route('villas.index'))->assertOk()->getContent();

        // Satu bar (satu form): lokasi, kolom cari dengan tombol Cari, dan satu tombol ikon filter
        // yang membuka panel harga, rating, dan urutan
        $form = substr($html, strpos($html, '<form id="villa-filter"'));
        $form = substr($form, 0, strpos($form, '</form>'));
        foreach ([
            '<select id="f-lokasi" name="lokasi"', 'name="search"',
            'type="radio" name="harga"', 'type="radio" name="rating"', 'type="radio" name="urutkan"',
            'aria-controls="panel-filter"', 'image/filter.png', '<div id="panel-filter"',
        ] as $needle) {
            $this->assertStringContainsString($needle, $form);
        }
        $this->assertSame(2, substr_count($form, 'type="submit"'));
        $this->assertStringContainsString('>Cari</button>', $form);
        $this->assertStringContainsString('>Tampilkan villa</button>', $form);
        $this->assertStringNotContainsString('Terapkan', $html);
        $this->assertStringNotContainsString('form="villa-filter"', $html);

        // Dropdown harga, rating, dan urutan yang terpisah sudah tidak ada; tanpa filter aktif tidak ada angka di tombol
        $this->assertStringNotContainsString('<select id="f-harga"', $html);
        $this->assertStringNotContainsString('<select id="f-rating"', $html);
        $this->assertStringNotContainsString('<select id="f-sort"', $html);
        $this->assertStringContainsString('Filter harga, rating, dan urutan</span>', $html);

        // Tab lokasi dan kalimat pembuka sudah tidak ada
        $this->assertStringNotContainsString('aria-label="Lokasi"', $html);
        $this->assertStringNotContainsString('Villa privat di', $html);
    }

    public function test_reset_link_and_chips_only_appear_when_filtering(): void
    {
        $this->villa();

        $this->get(route('villas.index'))->assertOk()->assertDontSee('Reset filter')->assertDontSee('Hapus filter');
        $this->get(route('villas.index', ['urutkan' => '']))->assertOk()->assertDontSee('Reset filter');
        // Mengurutkan bukan memfilter
        $this->get(route('villas.index', ['urutkan' => 'rating']))->assertOk()->assertDontSee('Reset filter');

        $response = $this->get(route('villas.index', ['search' => 'Uji', 'harga' => '500-1000', 'urutkan' => 'rating']));
        $this->assertMatchesRegularExpression('/name="harga" value="500-1000"[^>]*\bchecked>/', $response->getContent());
        $this->assertMatchesRegularExpression('/name="urutkan" value="rating"[^>]*\bchecked>/', $response->getContent());
        $response
            ->assertOk()
            ->assertSee('Reset filter')
            ->assertSee('value="Uji"', false)
            // Menghapus label harga mempertahankan pencarian dan urutan
            ->assertSee('href="'.e(route('villas.index', ['search' => 'Uji', 'urutkan' => 'rating'])).'"', false)
            // Reset filter mengosongkan filter tetapi tetap pada urutan yang dipilih
            ->assertSee('href="'.e(route('villas.index', ['urutkan' => 'rating'])).'"', false);
    }

    public function test_search_still_filters_results(): void
    {
        $this->villa(['name' => 'Villa Sawah', 'location' => 'Ubud']);
        $this->villa(['name' => 'Villa Pantai', 'location' => 'Canggu']);

        $this->get(route('villas.index', ['search' => 'Pantai']))
            ->assertOk()
            ->assertSee('Villa Pantai')
            ->assertDontSee('Villa Sawah');

        $this->get(route('villas.index', ['lokasi' => 'Ubud']))
            ->assertOk()
            ->assertSee('Villa Sawah')
            ->assertDontSee('Villa Pantai');
    }

    public function test_price_ranges_do_not_overlap_at_their_boundaries(): void
    {
        $this->villa(['name' => 'Villa Murah', 'price_per_night' => 499000]);
        $this->villa(['name' => 'Villa Pas', 'price_per_night' => 500000]);
        $this->villa(['name' => 'Villa Sejuta', 'price_per_night' => 1000000]);
        $this->villa(['name' => 'Villa Dua Juta', 'price_per_night' => 2000000]);

        $this->get(route('villas.index', ['harga' => '0-500']))
            ->assertSee('Villa Murah')->assertDontSee('Villa Pas')->assertDontSee('Villa Sejuta');

        $this->get(route('villas.index', ['harga' => '500-1000']))
            ->assertSee('Villa Pas')->assertDontSee('Villa Murah')->assertDontSee('Villa Sejuta');

        $this->get(route('villas.index', ['harga' => '1000-2000']))
            ->assertSee('Villa Sejuta')->assertDontSee('Villa Pas')->assertDontSee('Villa Dua Juta');

        $this->get(route('villas.index', ['harga' => '2000+']))
            ->assertSee('Villa Dua Juta')->assertDontSee('Villa Sejuta');
    }

    public function test_location_dropdown_counts_villas_matching_the_other_filters(): void
    {
        $this->villa(['name' => 'Villa Sawah', 'location' => 'Ubud, Bali']);
        $this->villa(['name' => 'Villa Hutan', 'location' => 'Ubud, Bali']);
        $this->villa(['name' => 'Villa Ombak', 'location' => 'Canggu, Bali']);

        $this->get(route('villas.index'))
            ->assertOk()
            ->assertSee('<option value="">Semua lokasi (3)</option>', false)
            ->assertSee('<option value="Canggu, Bali" >Canggu (1)</option>', false)
            ->assertSee('<option value="Ubud, Bali" >Ubud (2)</option>', false);

        // Pencarian mengubah angka di dropdown; lokasi yang dipilih tetap terpilih
        $this->get(route('villas.index', ['search' => 'Sawah', 'lokasi' => 'Canggu, Bali']))
            ->assertSee('<option value="">Semua lokasi (1)</option>', false)
            ->assertSee('<option value="Canggu, Bali" selected>Canggu (0)</option>', false)
            ->assertSee('<option value="Ubud, Bali" >Ubud (1)</option>', false)
            ->assertSee('Tidak ada villa yang cocok');
    }

    public function test_every_filter_shows_the_chosen_value(): void
    {
        $this->villa(['location' => 'Ubud, Bali', 'rating' => 4.5, 'review_count' => 2, 'price_per_night' => 600000]);

        $html = $this->get(route('villas.index', ['lokasi' => 'Ubud, Bali', 'harga' => '500-1000', 'rating' => '4', 'urutkan' => 'price_desc']))
            ->assertOk()
            ->assertSee('<option value="Ubud, Bali" selected>Ubud (1)</option>', false)
            // Tombol ikon menyebut berapa pengaturan di panel yang aktif
            ->assertSee('Filter harga, rating, dan urutan (3 aktif)')
            ->getContent();

        $checked = fn (string $name) => preg_match_all('/name="'.$name.'" value="([^"]*)"[^>]*\bchecked>/', $html, $m) ? $m[1] : [];
        $this->assertSame(['500-1000'], $checked('harga'));
        $this->assertSame(['4'], $checked('rating'));
        $this->assertSame(['price_desc'], $checked('urutkan'));

        // Tanpa pilihan: "Semua harga", "Semua rating", dan "Terbaru" yang terpilih
        $html = $this->get(route('villas.index'))->getContent();
        $checked = fn (string $name) => preg_match_all('/name="'.$name.'" value="([^"]*)"[^>]*\bchecked>/', $html, $m) ? $m[1] : [];
        $this->assertSame([''], $checked('harga'));
        $this->assertSame([''], $checked('rating'));
        $this->assertSame([''], $checked('urutkan'));
    }

    public function test_unknown_location_from_an_old_link_stays_visible_in_the_dropdown(): void
    {
        $this->villa(['location' => 'Ubud, Bali']);

        $this->get(route('villas.index', ['lokasi' => 'Lovina, Bali']))
            ->assertOk()
            ->assertSee('<option value="Lovina, Bali" selected>Lovina (0)</option>', false)
            ->assertSee('Tidak ada villa yang cocok');
    }

    public function test_pagination_keeps_filters_and_speaks_indonesian(): void
    {
        foreach (range(1, 7) as $i) {
            $this->villa(['name' => "Villa Ubud {$i}"]);
        }
        $this->villa(['name' => 'Villa Canggu', 'location' => 'Canggu, Bali']);

        $page1 = $this->get(route('villas.index', ['lokasi' => 'Ubud, Bali']))
            ->assertOk()
            ->assertSee(route('villas.index', ['lokasi' => 'Ubud, Bali', 'page' => 2]))
            ->assertSee('Berikutnya')
            ->assertDontSee('Showing')
            ->assertDontSee('Villa Canggu');
        $this->assertStringContainsString('Menampilkan 1–6 dari 7 villa', $this->text($page1->getContent()));

        $page2 = $this->get(route('villas.index', ['lokasi' => 'Ubud, Bali', 'page' => 2]))
            ->assertOk()
            ->assertSee(route('villas.index', ['lokasi' => 'Ubud, Bali', 'page' => 1]))
            ->assertDontSee('Villa Canggu');
        $this->assertStringContainsString('Menampilkan 7–7 dari 7 villa', $this->text($page2->getContent()));
    }

    public function test_page_beyond_the_last_redirects_to_the_last_page(): void
    {
        $this->villa();

        $this->get(route('villas.index', ['page' => 5]))->assertRedirect(route('villas.index', ['page' => 1]));
    }

    public function test_rating_is_shown_honestly(): void
    {
        $this->villa(['name' => 'Villa Baru', 'rating' => 0, 'review_count' => 0]);
        $this->villa(['name' => 'Villa Favorit', 'rating' => 4.67, 'review_count' => 3]);

        $html = $this->get(route('villas.index'))->assertOk()->getContent();

        // Keterangan rating di bawah nama villa pada kartu
        $new = $this->text($this->article($html, 'Villa Baru'));
        $this->assertStringContainsString('Belum ada ulasan', $new);
        $this->assertDoesNotMatchRegularExpression('/\b0[,.]0\b|Rating/', $new);

        $favorite = $this->text($this->article($html, 'Villa Favorit'));
        $this->assertStringContainsString('Rating 4.7', $favorite);
        $this->assertStringNotContainsString('Belum ada ulasan', $favorite);
    }

    public function test_unexpected_query_values_are_ignored(): void
    {
        $this->villa();

        $this->get('/villas?search[]=x&lokasi[]=y&harga=murah&rating=9&urutkan=drop')
            ->assertOk()
            ->assertSee('Villa Uji')
            ->assertDontSee('Reset filter');
    }
}
