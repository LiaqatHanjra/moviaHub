<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\MovieController;
use App\Models\Entertainment;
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
        (require database_path('migrations/2026_12_17_000000_add_latest_movie_order_to_entertainments_table.php'))->up();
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
}
