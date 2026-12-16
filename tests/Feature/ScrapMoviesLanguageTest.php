<?php

namespace Tests\Feature;

use App\Models\Entertainment;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ScrapMoviesLanguageTest extends TestCase
{
    public function test_scraped_movies_use_the_catalog_language_values(): void
    {
        config([
            'services.tmdb.api_key' => 'test-key',
            'database.connections.scrape_tests' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);
        DB::setDefaultConnection('scrape_tests');
        (require database_path('migrations/2025_07_07_053618_create_entertainments_table.php'))->up();
        (require database_path('migrations/2025_07_07_064335_create_entertainment_stream_links_table.php'))->up();

        $languages = ['en' => 100, 'hi' => 200, 'pa' => 300, 'ta' => 400];
        Http::preventStrayRequests();
        Http::fake(function (Request $request) use ($languages) {
            if (str_contains($request->url(), '/discover/movie')) {
                $baseId = $languages[$request['with_original_language']];
                $movies = [];
                for ($i = 1; $i <= 15; $i++) {
                    $id = $baseId + $i;
                    $movies[] = ['id' => $id, 'title' => "Movie {$id}"];
                }

                return Http::response(['results' => $movies, 'total_pages' => 1]);
            }

            preg_match('~/movie/(\d+)~', $request->url(), $matches);
            $id = (int) $matches[1];
            return Http::response(['id' => $id, 'title' => "Movie {$id}"]);
        });

        $this->artisan('scrape:movies', ['--limit' => 15])->assertExitCode(0);

        foreach ([
            101 => 'English/Hindi',
            201 => 'Hindi',
            301 => 'Punjabi',
            401 => 'Hindi/South',
        ] as $id => $language) {
            $this->assertSame($language, Entertainment::where('tmdb_id', $id)->firstOrFail()->language);
        }
        $this->assertSame(60, Entertainment::count());
    }
}
