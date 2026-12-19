<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Entertainment;
use App\Http\Resources\MovieResource;
use App\Models\EntertainmentGenres;
use App\Models\Genre;
use App\Models\Banner;
use App\Models\CastCrew;
use App\Models\Episode;
use App\Models\SiteSetting;
use App\Http\Resources\TVShowListResource;
use App\Http\Resources\EpisodesResource;
use App\Http\Resources\SeriesSummaryResource;

class MovieResourceController extends Controller
{
    public function actionMovies()
    {
        $user = getApiUser();

        $actionMovies = Entertainment::where('type', 'movie')
            ->where('status', 1)
            ->orderByDesc('id')
            ->paginate(20);
        $moviesResource = MovieResource::collection($actionMovies);

        return response()->json([
            'status' => true,
            'data' =>  $moviesResource->items(),
            'pagination' => [
                'current_page' => $actionMovies->currentPage(),
                'last_page' => $actionMovies->lastPage(),
                'per_page' => $actionMovies->perPage(),
                'total' => $actionMovies->total(),
            ],
            'message' => 'Action movies list.',
        ], 200);
    }

    public function animationMovies()
    {
        $user = getApiUser();

        $genre = Genre::where('slug', 'animation')->first();
        if (!$genre) {
            return response()->json([
                'status' => false,
                'message' => __('movie.genre_not_found'),
            ], 404);
        }

        $movieIds = EntertainmentGenres::where('genre_id', $genre->id)
                                            ->pluck('entertainment_id')
                                            ->toArray();
        $animationMovies = Entertainment::whereIn('id', $movieIds)->where('status', 1);
        $animationMovies = $animationMovies->paginate(10);
        $moviesResource = MovieResource::collection($animationMovies);

        return response()->json([
            'status' => true,
            'data' => $moviesResource->items(),
            'pagination' => [
                'current_page' => $animationMovies->currentPage(),
                'last_page' => $animationMovies->lastPage(),
                'per_page' => $animationMovies->perPage(),
                'total' => $animationMovies->total(),
            ],
            'message' => 'Animation movies list.',
        ], 200);
    }

    public function comedyMovies()
    {
        $user = getApiUser();

        $genre = Genre::where('slug', 'comedy')->first();
        if (!$genre) {
            return response()->json([
                'status' => false,
                'message' => __('movie.genre_not_found'),
            ], 404);
        }
        $movieIds = EntertainmentGenres::where('genre_id', $genre->id)->pluck('entertainment_id')->toArray();
        $comedyMovies = Entertainment::whereIn('id', $movieIds)->where('status', 1);

        $comedyMovies = $comedyMovies->paginate(10);
        $moviesResource = MovieResource::collection($comedyMovies);

        return response()->json([
            'status' => true,
            'data' => $moviesResource->items(),
            'pagination' => [
                'current_page' => $comedyMovies->currentPage(),
                'last_page' => $comedyMovies->lastPage(),
                'per_page' => $comedyMovies->perPage(),
                'total' => $comedyMovies->total(),
            ],
            'message' => 'Comedy movies list.',
        ], 200);
    }

    public function horrorMovies()
    {
        $user = getApiUser();

        $genre = Genre::where('slug', 'horror')->first();
        if (!$genre) {
            return response()->json([
                'status' => false,
                'message' => __('movie.genre_not_found'),
            ], 404);
        }
        $movieIds = EntertainmentGenres::where('genre_id', $genre->id)->pluck('entertainment_id')->toArray();
        $horrorMovies = Entertainment::whereIn('id', $movieIds)
            ->where('type', 'movie')
            ->where('status', 1)
            ->orderByDesc('id')
            ->paginate(10);
        $moviesResource = MovieResource::collection($horrorMovies);

        return response()->json([
            'status' => true,
            'data' => $moviesResource->items(),
            'pagination' => [
                'current_page' => $horrorMovies->currentPage(),
                'last_page' => $horrorMovies->lastPage(),
                'per_page' => $horrorMovies->perPage(),
                'total' => $horrorMovies->total(),
            ],
            'message' => 'Horror movies list.',
        ], 200);
    }

    public function romanticMovies()
    {
        $user = getApiUser();

        $genre = Genre::where('slug', 'romantic')->first();
        if (!$genre) {
            return response()->json([
                'status' => false,
                'message' => __('movie.genre_not_found'),
            ], 404);
        }
        $movieIds = EntertainmentGenres::where('genre_id', $genre->id)->pluck('entertainment_id')->toArray();
        $romanticMovies = Entertainment::whereIn('id', $movieIds)->where('status', 1);

        $romanticMovies = $romanticMovies->paginate(10);
        $moviesResource = MovieResource::collection($romanticMovies);

        return response()->json([
            'status' => true,
            'data' => $moviesResource->items(),
            'pagination' => [
                'current_page' => $romanticMovies->currentPage(),
                'last_page' => $romanticMovies->lastPage(),
                'per_page' => $romanticMovies->perPage(),
                'total' => $romanticMovies->total(),
            ],
            'message' => 'Romantic movies list.',
        ], 200);
    }

    public function dramaMovies()
    {
        $user = getApiUser();

        $genre = Genre::where('slug', 'drama')->first();
        if (!$genre) {
            return response()->json([
                'status' => false,
                'message' => __('movie.genre_not_found'),
            ], 404);
        }
        $movieIds = EntertainmentGenres::where('genre_id', $genre->id)->pluck('entertainment_id')->toArray();
        $dramaMovies = Entertainment::whereIn('id', $movieIds)->where('status', 1);

        $dramaMovies = $dramaMovies->paginate(10);
        $moviesResource = MovieResource::collection($dramaMovies);

        return response()->json([
            'status' => true,
            'data' => $moviesResource->items(),
            'pagination' => [
                'current_page' => $dramaMovies->currentPage(),
                'last_page' => $dramaMovies->lastPage(),
                'per_page' => $dramaMovies->perPage(),
                'total' => $dramaMovies->total(),
            ],
            'message' => 'Drama movies list.', // Corrected typo from 'Darama' to 'Drama'
        ], 200);
    }

    public function romanceMovies()
    {
        $user = getApiUser();

        $genre = Genre::where('slug', 'romance')->first();
        if (!$genre) {
            return response()->json([
                'status' => false,
                'message' => __('movie.genre_not_found'),
            ], 404);
        }
        $movieIds = EntertainmentGenres::where('genre_id', $genre->id)->pluck('entertainment_id')->toArray();
        $romanceMovies = Entertainment::whereIn('id', $movieIds)->where('status', 1);

        $romanceMovies = $romanceMovies->paginate(10);
        $moviesResource = MovieResource::collection($romanceMovies);

        return response()->json([
            'status' => true,
            'data' => $moviesResource->items(),
            'pagination' => [
                'current_page' => $romanceMovies->currentPage(),
                'last_page' => $romanceMovies->lastPage(),
                'per_page' => $romanceMovies->perPage(),
                'total' => $romanceMovies->total(),
            ],
            'message' => 'Romance movies list.',
        ], 200);
    }

    public function banners()
    {
        $banners = Banner::where('status', 1)->get();
        $movieIds = $banners->pluck('type_id')->toArray();

        $movies = Entertainment::whereIn('id', $movieIds)->where('status', 1)->get();
        $moviesResource = MovieResource::collection($movies);
        return response()->json([
            'status' => true,
            'data' => $moviesResource,
            'message' => 'Banners movies list.',
        ], 200);
    }

    public function getTvShowBanners()
    {
        $banners = Banner::where('status', 1)->where('type', 'tvshow')->get();
        $movieIds = $banners->pluck('type_id')->toArray();

        $movies = Entertainment::whereIn('id', $movieIds)->where('status', 1)->get();
        $moviesResource = MovieResource::collection($movies);
        return response()->json([
            'status' => true,
            'data' => $moviesResource,
            'message' => 'Banners tv show list.',
        ], 200);
    }


    public function getFavoriteCast()
    {
        $casts = CastCrew::whereNotNull('file_url')->limit(20)->get();
        return response()->json([
            'status' => true,
            'data' => $casts,
            'message' => 'Favorite Cast list.',
        ], 200);
    }

    public function getMovieGenre()
    {
        $genres = Genre::where('status', 1)
                        ->orderBy('id', 'desc')
                        ->get();
        return response()->json([
            'status' => true,
            'data' => $genres,
            'message' => 'Genres list.',
        ], 200);
    }

    public function destinationMovies()
    {
        $user = getApiUser();
        $destinationMovies = Entertainment::where('type', 'movie')
                                           ->where('status', 1)
                                           ->orderBy('created_at', 'desc')
                                           ->limit(15)
                                           ->get();
        $moviesResource = MovieResource::collection($destinationMovies);

        return response()->json([
            'status' => true,
            'data' =>  $moviesResource,
            'message' => 'Destination movies list.',
        ], 200);
    }

    public function globalSearch(Request $request)
    {
        $request->validate([
            'search' => 'required|string|min:2|max:100',
            'movie_per_page' => 'sometimes|integer|min:1|max:100',
            'movie_page' => 'sometimes|integer|min:1',
        ]);

        $query = $request->input('search');
        $user = getApiUser();

        // Search Movies
        $movieQuery = Entertainment::where('type', 'movie')
            ->where('status', 1)
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', '%'.$query.'%');
            });

        $moviePagination = null;
        if ($request->has('movie_per_page')) {
            $movies = $movieQuery->orderBy('id')->paginate(
                (int) $request->input('movie_per_page'),
                ['*'],
                'movie_page',
                (int) $request->input('movie_page', 1)
            );
            $moviePagination = [
                'current_page' => $movies->currentPage(),
                'last_page' => $movies->lastPage(),
                'per_page' => $movies->perPage(),
                'total' => $movies->total(),
            ];
            $moviesResource = MovieResource::collection($movies->items());
        } else {
            $moviesResource = MovieResource::collection($movieQuery->limit(10)->get());
        }

        // Search TV Shows
        $tvShows = Entertainment::where('type', 'tvshow')
            ->where('status', 1)
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', '%' . $query . '%');
            })
            ->limit(10)
            ->get();

        // Search Seasons
        $seasons = \App\Models\Season::where('status', 1)
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', '%' . $query . '%');
            })
            ->limit(10)
            ->get();

        // Search Episodes
        $episodes = \App\Models\Episode::where('status', 1)
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', '%' . $query . '%');
            })
            ->limit(10)
            ->get();

        $tvShowsResource = $request->boolean('summary')
            ? SeriesSummaryResource::collection($tvShows->load('entertainmentGenerMappings'))
            : TVShowListResource::collection($tvShows);
        $episodesResource = EpisodesResource::collection($episodes);

        $response = [
            'status' => true,
            'movies' => $moviesResource,
            'tvShows' => $tvShowsResource,
            'seasons' => $seasons,
            'episodes' => $episodesResource,
            'message' => 'Global search results found.',
        ];
        if ($moviePagination !== null) {
            $response['movie_pagination'] = $moviePagination;
        }

        return response()->json($response, 200);
    }

    public function seriesDetails($id)
    {
        $series = Entertainment::where('type', 'tvshow')
            ->where('status', 1)
            ->with('entertainmentGenerMappings')
            ->findOrFail($id);

        $episodes = Episode::where('entertainment_id', $series->id)
            ->where('status', 1)
            ->get(['id', 'name', 'season_id', 'episode_number', 'poster_url', 'description', 'short_desc'])
            ->sortBy(fn ($episode) => [(int) $episode->season_id, (int) $episode->episode_number, $episode->id])
            ->values();

        $genreIds = $series->entertainmentGenerMappings->pluck('genre_id')->filter()->unique();
        $otherShows = Entertainment::where('type', 'tvshow')
            ->where('status', 1)
            ->where('id', '!=', $series->id)
            ->with('entertainmentGenerMappings')
            ->orderByDesc('release_date')
            ->orderByDesc('id');

        $similarShows = $genreIds->isEmpty()
            ? collect()
            : (clone $otherShows)->whereHas('entertainmentGenerMappings', function ($query) use ($genreIds) {
                $query->whereIn('genre_id', $genreIds);
            })->limit(20)->get();
        $hasSimilarShows = $similarShows->isNotEmpty();
        if (!$hasSimilarShows) {
            $similarShows = $otherShows->limit(20)->get();
        }

        $data = (new SeriesSummaryResource($series))->resolve();
        $user = getApiUser();
        $purchase = $user
            ? \App\Models\UserMovies::active()->where('user_id', $user->id)->where('movie_id', $series->id)->first()
            : null;
        $data['is_purchased'] = (bool) $purchase;
        $data['requires_purchase'] = strtolower((string) $series->movie_access) !== 'free';
        $data['wallet_balance'] = $user
            ? (float) \App\Models\UserWallet::where('user_id', $user->id)->value('balance')
            : 0;
        $data['rental_price'] = SiteSetting::rentalPrice($series->type);
        $data['stripe_minimum_charge'] = (float) config('services.stripe.minimum_charge', 150);
        $data['currency'] = strtoupper((string) config('services.stripe.currency', 'pkr'));
        $data['episodes'] = $episodes->map(fn ($episode) => [
            'id' => $episode->id,
            'name' => $episode->name,
            'season_id' => $episode->season_id,
            'episode_number' => $episode->episode_number,
            'poster_image' => $episode->poster_url,
            'description' => strip_tags($episode->description ?? ''),
            'short_desc' => strip_tags($episode->short_desc ?? ''),
        ]);
        $data['more_items'] = SeriesSummaryResource::collection($similarShows)->resolve();
        $data['more_items_are_similar'] = $hasSimilarShows;

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function episodePlayback($seriesId, $episodeId)
    {
        Entertainment::where('type', 'tvshow')->where('status', 1)->findOrFail($seriesId);

        $episode = Episode::where('entertainment_id', $seriesId)
            ->where('status', 1)
            ->with('EpisodeStreamContentMapping')
            ->findOrFail($episodeId);

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $episode->id,
                'name' => $episode->name,
                'duration' => $episode->duration,
                'poster_image' => $episode->poster_url,
                'video_links' => $episode->EpisodeStreamContentMapping
                    ->filter(fn ($link) => !empty($link->url))
                    ->map(fn ($link) => ['quality' => $link->quality, 'url' => $link->url])
                    ->values(),
            ],
        ]);
    }

    public function getCast()
    {
        $casts = CastCrew::whereNotNull('file_url')->limit(50)->get();
        return response()->json([
            'status' => true,
            'data' => $casts,
            'message' => 'Cast list.',
        ], 200);
    }

    public function getGenres()
    {
        $genres = Genre::where('status', 1)->get();
        return response()->json([
            'status' => true,
            'data' => $genres,
            'message' => 'Genres list.',
        ], 200);
    }
}
