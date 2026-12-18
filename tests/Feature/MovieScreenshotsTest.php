<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\MovieController;
use App\Http\Resources\MoviDetailResource;
use App\Models\Entertainment;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MovieScreenshotsTest extends TestCase
{
    private string $diskRoot;

    protected function setUp(): void
    {
        parent::setUp();

        config(['database.connections.screenshot_tests' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]]);
        DB::setDefaultConnection('screenshot_tests');
        (require database_path('migrations/2025_07_07_053618_create_entertainments_table.php'))->up();
        (require database_path('migrations/2026_12_12_000000_add_screenshots_to_entertainments_table.php'))->up();
        (require database_path('migrations/2026_12_17_000000_add_latest_movie_order_to_entertainments_table.php'))->up();
        (require database_path('migrations/2026_12_18_000000_add_latest_movie_order_lock_to_entertainments_table.php'))->up();
        (require database_path('migrations/2025_07_29_120525_create_site_settings_table.php'))->up();

        $this->diskRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'moviehub-screenshots-' . uniqid();
        Storage::set('s3', Storage::build([
            'driver' => 'local',
            'root' => $this->diskRoot,
            'url' => 'https://example.test/storage',
            'throw' => true,
        ]));
    }

    protected function tearDown(): void
    {
        Storage::disk('s3')->deleteDirectory('movies');
        if (is_dir($this->diskRoot)) {
            rmdir($this->diskRoot);
        }
        parent::tearDown();
    }

    public function test_screenshots_are_optional_and_invalid_files_are_rejected(): void
    {
        $controller = app(MovieController::class);
        $controller->store($this->createRequest());
        $this->assertSame([], Entertainment::firstOrFail()->screenshots);
        $this->assertSame(1, Entertainment::firstOrFail()->latest_movie_order);

        $request = $this->createRequest([UploadedFile::fake()->create('invalid.txt', 1, 'text/plain')]);
        $response = $controller->store($request);

        $this->assertTrue($response->isRedirect());
        $this->assertTrue(session()->get('errors')->has('screenshots.0'));
        $this->assertSame(1, Entertainment::count());
    }

    public function test_screenshots_are_saved_added_removed_and_returned_in_details(): void
    {
        $controller = app(MovieController::class);
        $controller->store($this->createRequest([
            UploadedFile::fake()->image('first.jpg'),
            UploadedFile::fake()->image('second.png'),
        ]));

        $movie = Entertainment::firstOrFail();
        [$first, $second] = $movie->screenshots;
        Storage::disk('s3')->assertExists([$first, $second]);

        $update = Request::create('/', 'PUT', ['remove_screenshots' => [0]], [], [
            'screenshots' => [UploadedFile::fake()->image('third.jpg')],
        ]);
        $controller->update($update, $movie->id);

        $movie->refresh();
        $this->assertCount(2, $movie->screenshots);
        $this->assertSame($second, $movie->screenshots[0]);
        Storage::disk('s3')->assertMissing($first);
        Storage::disk('s3')->assertExists($movie->screenshots);

        $movie->setRelation('entertainmentTalentMappings', collect());
        $movie->setRelation('entertainmentGenerMappings', collect());
        $movie->setRelation('entertainmentDownloadMappings', collect());
        $movie->setRelation('entertainmentStreamContentMappings', collect());
        $details = (new MoviDetailResource($movie))->toArray(Request::create('/'));
        $this->assertSame(array_map(
            fn ($path) => 'https://example.test/storage/' . $path,
            $movie->screenshots
        ), $details['screenshots']);

        $controller->update(Request::create('/', 'PUT'), $movie->id);
        $this->assertSame($movie->screenshots, $movie->fresh()->screenshots);

        $remaining = $movie->screenshots;
        $controller->update(Request::create('/', 'PUT', ['remove_screenshots' => [0, 1]]), $movie->id);
        $this->assertSame([], $movie->fresh()->screenshots);
        Storage::disk('s3')->assertMissing($remaining);
    }

    public function test_new_active_movie_is_inserted_without_moving_a_locked_movie(): void
    {
        $controller = app(MovieController::class);
        $controller->store($this->createRequest());
        $first = Entertainment::firstOrFail();
        $controller->store($this->createRequest());
        $locked = $first;
        $controller->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $locked->id, 'position' => 2, 'locked' => true,
        ]));

        $controller->store($this->createRequest());
        $newMovie = Entertainment::orderByDesc('id')->firstOrFail();
        $this->assertSame(2, $locked->fresh()->latest_movie_order);
        $this->assertSame(1, $newMovie->fresh()->latest_movie_order);

        $controller->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $newMovie->id, 'position' => 1, 'locked' => true,
        ]));
        $controller->store($this->createRequest());
        $newest = Entertainment::orderByDesc('id')->firstOrFail();
        $this->assertSame(1, $newMovie->fresh()->latest_movie_order);
        $this->assertSame(2, $locked->fresh()->latest_movie_order);
        $this->assertSame(3, $newest->fresh()->latest_movie_order);
    }

    private function createRequest(array $screenshots = []): Request
    {
        return Request::create('/', 'POST', ['name' => 'Test movie', 'status' => 1], [], [
            'poster_url' => UploadedFile::fake()->image('poster.jpg'),
            'thumbnail_url' => UploadedFile::fake()->image('thumbnail.jpg'),
            'screenshots' => $screenshots,
        ]);
    }
}
