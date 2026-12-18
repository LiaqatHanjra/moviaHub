<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Api\Frontend\MoviesController;
use App\Models\Entertainment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LatestMoviesOrderTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['database.connections.latest_movie_order_tests' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]]);
        DB::setDefaultConnection('latest_movie_order_tests');
        (require database_path('migrations/2025_07_07_053618_create_entertainments_table.php'))->up();
        (require database_path('migrations/2026_12_12_000000_add_screenshots_to_entertainments_table.php'))->up();
        (require database_path('migrations/2026_12_17_000000_add_latest_movie_order_to_entertainments_table.php'))->up();
        (require database_path('migrations/2026_12_18_000000_add_latest_movie_order_lock_to_entertainments_table.php'))->up();
    }

    public function test_moving_a_movie_to_the_top_only_changes_positions_through_its_old_position(): void
    {
        $movies = collect();
        for ($position = 1; $position <= 51; $position++) {
            $movies->push(Entertainment::create([
                'name' => 'Movie ' . $position,
                'type' => 'movie',
                'status' => true,
                'latest_movie_order' => $position,
            ]));
        }

        $response = app(MovieController::class)->moveLatestMovie(
            Request::create('/', 'POST', ['movie_id' => $movies[49]->id, 'position' => 1])
        );

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(1, $response->getData(true)['page']);
        $this->assertSame(1, $movies[49]->fresh()->latest_movie_order);
        $this->assertSame(2, $movies[0]->fresh()->latest_movie_order);
        $this->assertSame(50, $movies[48]->fresh()->latest_movie_order);
        $this->assertSame(51, $movies[50]->fresh()->latest_movie_order);
    }

    public function test_rejects_a_reorder_that_does_not_contain_every_movie_once(): void
    {
        $movies = collect();
        for ($position = 1; $position <= 11; $position++) {
            $movies->push(Entertainment::create([
                'name' => 'Movie ' . $position,
                'type' => 'movie',
                'status' => true,
                'latest_movie_order' => $position,
            ]));
        }

        $response = app(MovieController::class)->saveLatestMoviesOrder(
            Request::create('/', 'POST', [
                'page' => 1,
                'movie_ids' => [$movies[0]->id],
            ])
        );

        $this->assertSame(422, $response->getStatusCode());
        $this->assertSame(1, $movies[0]->fresh()->latest_movie_order);
    }

    public function test_saves_only_the_current_paginated_list_in_its_global_positions(): void
    {
        $movies = collect();
        for ($position = 1; $position <= 11; $position++) {
            $movies->push(Entertainment::create([
                'name' => 'Movie ' . $position,
                'type' => 'movie',
                'status' => true,
                'latest_movie_order' => $position,
            ]));
        }
        $pageIds = array_merge(
            [$movies[9]->id],
            $movies->take(9)->pluck('id')->all()
        );

        $response = app(MovieController::class)->saveLatestMoviesOrder(
            Request::create('/', 'POST', ['page' => 1, 'movie_ids' => $pageIds])
        );

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(1, $movies[9]->fresh()->latest_movie_order);
        $this->assertSame(10, $movies[8]->fresh()->latest_movie_order);
        $this->assertSame(11, $movies[10]->fresh()->latest_movie_order);
    }

    public function test_latest_movies_pagination_uses_the_movies_page_layout(): void
    {
        for ($position = 1; $position <= 11; $position++) {
            Entertainment::create([
                'name' => 'Movie ' . $position,
                'type' => 'movie',
                'status' => true,
                'latest_movie_order' => $position,
            ]);
        }

        $html = app(MovieController::class)->latestMoviesOrder()->render();

        $this->assertStringContainsString('Showing 1 to 10 of 11 entries', $html);
        $this->assertStringContainsString('dataTables_paginate paging_simple_numbers', $html);
        $this->assertStringContainsString('paginate_button page-item active', $html);
        $this->assertStringContainsString('>Next</a>', $html);
    }

    public function test_lock_keeps_the_active_position_when_a_movie_moves_across_it(): void
    {
        $movies = $this->makeMovies(5);
        $inactive = Entertainment::create(['name' => 'Inactive', 'type' => 'movie', 'status' => false, 'latest_movie_order' => 1]);
        $controller = app(MovieController::class);
        $this->assertSame(200, $controller->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $movies[1]->id, 'position' => 2, 'locked' => true,
        ]))->getStatusCode());

        $response = $controller->moveLatestMovie(Request::create('/', 'POST', [
            'movie_id' => $movies[4]->id, 'position' => 1,
        ]));
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(2, $movies[1]->fresh()->latest_movie_order);
        $this->assertSame([5, 2, 1, 3, 4], $this->activeMovieIds());
        $this->assertNotContains($inactive->id, $this->activeMovieIds());

        $this->assertSame(422, $controller->moveLatestMovie(Request::create('/', 'POST', [
            'movie_id' => $movies[1]->id, 'position' => 1,
        ]))->getStatusCode());
        $this->assertSame(422, $controller->moveLatestMovie(Request::create('/', 'POST', [
            'movie_id' => $movies[0]->id, 'position' => 2,
        ]))->getStatusCode());

        $controller->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $movies[1]->id, 'position' => 2, 'locked' => false,
        ]));
        $this->assertSame(200, $controller->moveLatestMovie(Request::create('/', 'POST', [
            'movie_id' => $movies[1]->id, 'position' => 1,
        ]))->getStatusCode());
        $this->assertSame(1, $movies[1]->fresh()->latest_movie_order);
    }

    public function test_lock_requires_a_current_position_and_is_only_available_to_admins(): void
    {
        $movies = $this->makeMovies(2);
        $response = app(MovieController::class)->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $movies[1]->id, 'position' => 1, 'locked' => true,
        ]));
        $this->assertSame(422, $response->getStatusCode());
        $this->assertFalse($movies[1]->fresh()->latest_movie_order_locked);

        $this->post(route('admin.latest-movies.lock'), [])->assertRedirect(route('login'));
        $user = new User();
        $user->admin = false;
        $this->actingAs($user)->post(route('admin.latest-movies.lock'), [])->assertNotFound();
    }

    public function test_locked_movie_controls_are_shown_in_the_order_page(): void
    {
        $movies = $this->makeMovies(2);
        app(MovieController::class)->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $movies[1]->id, 'position' => 2, 'locked' => true,
        ]));
        $html = app(MovieController::class)->latestMoviesOrder()->render();

        $this->assertStringContainsString('data-locked="true"', $html);
        $this->assertStringContainsString('Unlock position for Movie 2', $html);
        $this->assertStringContainsString('Lock position for Movie 1', $html);
    }

    public function test_drag_order_must_keep_locked_movies_in_their_slots_on_later_pages(): void
    {
        $movies = $this->makeMovies(13);
        $controller = app(MovieController::class);
        $controller->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $movies[11]->id, 'position' => 12, 'locked' => true,
        ]));
        $response = $controller->saveLatestMoviesOrder(Request::create('/', 'POST', [
            'page' => 2, 'movie_ids' => [$movies[12]->id, $movies[11]->id, $movies[10]->id],
        ]));
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(12, $movies[11]->fresh()->latest_movie_order);
        $response = $controller->saveLatestMoviesOrder(Request::create('/', 'POST', [
            'page' => 2, 'movie_ids' => [$movies[11]->id, $movies[12]->id, $movies[10]->id],
        ]));
        $this->assertSame(422, $response->getStatusCode());
        $this->assertSame(12, $movies[11]->fresh()->latest_movie_order);
    }

    public function test_deactivating_and_reactivating_movies_preserves_or_shifts_locks(): void
    {
        $movies = $this->makeMovies(4);
        $controller = app(MovieController::class);
        $controller->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $movies[2]->id, 'position' => 3, 'locked' => true,
        ]));

        $controller->toggleStatus(Request::create('/', 'POST', ['state' => false]), $movies[0]->id);
        $this->assertSame(3, $movies[2]->fresh()->latest_movie_order);
        $controller->toggleStatus(Request::create('/', 'POST', ['state' => false]), $movies[1]->id);
        $this->assertSame(2, $movies[2]->fresh()->latest_movie_order);
        $this->assertTrue($movies[2]->fresh()->latest_movie_order_locked);

        $controller->toggleStatus(Request::create('/', 'POST', ['state' => false]), $movies[2]->id);
        $this->assertFalse($movies[2]->fresh()->latest_movie_order_locked);
        $controller->toggleStatus(Request::create('/', 'POST', ['state' => true]), $movies[2]->id);
        $this->assertSame(1, $movies[2]->fresh()->latest_movie_order);
        $this->assertFalse($movies[2]->fresh()->latest_movie_order_locked);
    }

    public function test_editing_a_movie_status_also_preserves_and_removes_locks(): void
    {
        $movies = $this->makeMovies(3);
        $controller = app(MovieController::class);
        $controller->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $movies[1]->id, 'position' => 2, 'locked' => true,
        ]));

        $controller->update(Request::create('/', 'PUT', ['status' => 0]), $movies[0]->id);
        $this->assertSame(2, $movies[1]->fresh()->latest_movie_order);
        $controller->update(Request::create('/', 'PUT', ['status' => 0]), $movies[1]->id);
        $this->assertFalse($movies[1]->fresh()->latest_movie_order_locked);
        $this->assertSame([$movies[2]->id], $this->activeMovieIds());
    }

    public function test_storefront_api_uses_the_same_active_order(): void
    {
        foreach ([
            '2025_07_07_053703_create_entertainment_casts_table.php',
            '2025_07_07_054133_create_entertainment_genres_table.php',
            '2025_07_07_064148_create_entertainment_download_mappings_table.php',
            '2025_07_07_064232_create_reviews_table.php',
            '2025_07_07_064335_create_entertainment_stream_links_table.php',
            '2025_07_29_120525_create_site_settings_table.php',
        ] as $migration) {
            (require database_path('migrations/' . $migration))->up();
        }
        $movies = $this->makeMovies(3);
        Entertainment::create(['name' => 'Inactive', 'type' => 'movie', 'status' => false, 'latest_movie_order' => 1]);
        $controller = app(MovieController::class);
        $controller->setLatestMovieOrderLock(Request::create('/', 'POST', [
            'movie_id' => $movies[1]->id, 'position' => 2, 'locked' => true,
        ]));
        $controller->moveLatestMovie(Request::create('/', 'POST', [
            'movie_id' => $movies[2]->id, 'position' => 1,
        ]));

        $response = app(MoviesController::class)->latestMovies(Request::create('/api/latest-movies'));
        $this->assertSame([$movies[2]->id, $movies[1]->id, $movies[0]->id], array_column($response->getData(true)['data'], 'id'));
    }

    public function test_deletion_fills_locked_slots_and_shifts_them_only_when_necessary(): void
    {
        foreach ([
            '2025_07_07_053703_create_entertainment_casts_table.php',
            '2025_07_07_054133_create_entertainment_genres_table.php',
            '2025_07_07_054324_create_entertainment_downloads_table.php',
            '2025_07_07_064148_create_entertainment_download_mappings_table.php',
            '2025_07_07_064221_create_watch_lists_table.php',
            '2025_07_07_064232_create_reviews_table.php',
            '2025_07_07_064240_create_likes_table.php',
            '2025_07_07_064335_create_entertainment_stream_links_table.php',
        ] as $migration) {
            (require database_path('migrations/' . $migration))->up();
        }
        $movies = $this->makeMovies(5);
        $controller = app(MovieController::class);
        foreach ([2, 4] as $position) {
            $controller->setLatestMovieOrderLock(Request::create('/', 'POST', [
                'movie_id' => $movies[$position - 1]->id, 'position' => $position, 'locked' => true,
            ]));
        }

        $controller->destroy($movies[0]->id);
        $this->assertSame(2, $movies[1]->fresh()->latest_movie_order);
        $this->assertSame(4, $movies[3]->fresh()->latest_movie_order);
        $controller->destroy($movies[2]->id);
        $this->assertSame(2, $movies[1]->fresh()->latest_movie_order);
        $this->assertSame(3, $movies[3]->fresh()->latest_movie_order);
        $controller->destroy($movies[4]->id);
        $this->assertSame(1, $movies[1]->fresh()->latest_movie_order);
        $this->assertSame(2, $movies[3]->fresh()->latest_movie_order);
    }

    private function makeMovies(int $count)
    {
        return collect(range(1, $count))->map(fn ($position) => Entertainment::create([
            'name' => 'Movie ' . $position,
            'type' => 'movie',
            'status' => true,
            'latest_movie_order' => $position,
        ]));
    }

    private function activeMovieIds(): array
    {
        return Entertainment::where('type', 'movie')->where('status', 1)
            ->orderBy('latest_movie_order')->pluck('id')->all();
    }
}
