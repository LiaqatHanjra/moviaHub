<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EntertainmentView;
use App\Models\Entertainment;
use App\Http\Resources\MovieResource;
use App\Models\EntertainmentGenres;
use App\Http\Resources\TVShowListResource;
use App\Models\UserMovies;
use App\Models\UserWallet;
use App\Models\WalletTransaction;
use App\Models\SiteSetting;

class UserController extends Controller
{
    public function suggestedMovies(Request $request)
    {
        $user = getApiUser();

        // 1. Get watched entertainment IDs
        $watchedIds = EntertainmentView::where('user_id', $user->id)
            ->pluck('entertainment_id')
            ->toArray();

        // 2. Get genres of watched movies
        $genreIds = EntertainmentGenres::whereIn('entertainment_id', $watchedIds)
            ->pluck('genre_id')
            ->unique()
            ->toArray();

        // 3. Find other movies in those genres, not already watched
        $tvshows = Entertainment::where('type', 'movie')
            ->where('status', 1)
            ->whereHas('entertainmentGenerMappings', function ($query) use ($genreIds) {
                $query->whereIn('genre_id', $genreIds);
            })
            ->whereNotIn('id', $watchedIds)
            ->with('entertainmentGenerMappings', 'plan', 'entertainmentReviews', 'entertainmentTalentMappings', 'season', 'episode')
            ->limit(20)
            ->get();

            // $suggestedMovies = MovieResource::collection($getMovies);
            $suggestedMovies = MovieResource::collection($tvshows);

        return response()->json([
            'message' => 'Suggested movies retrieved successfully',
            'suggestedMovies' => $suggestedMovies
        ], 200);
    }

    public function suggestedTvshows(Request $request)
    {
        $user = getApiUser();

        // 1. Get watched entertainment IDs
        $watchedIds = EntertainmentView::where('user_id', $user->id)
            ->pluck('entertainment_id')
            ->toArray();

        // 2. Get genres of watched movies
        $genreIds = EntertainmentGenres::whereIn('entertainment_id', $watchedIds)
            ->pluck('genre_id')
            ->unique()
            ->toArray();

        // 3. Find other movies in those genres, not already watched
        $getMovies = Entertainment::where('type', 'tvshow')
            ->where('status', 1)
            ->whereHas('entertainmentGenerMappings', function ($query) use ($genreIds) {
                $query->whereIn('genre_id', $genreIds);
            })
            ->whereNotIn('id', $watchedIds)
            ->with([
                'entertainmentGenerMappings',
                'plan',
                'entertainmentReviews',
                'entertainmentTalentMappings',
                'entertainmentStreamContentMappings',
                'entertainmentDownloadMappings',
            ])
            ->limit(20)
            ->get();

            $suggestedMovies =  TVShowListResource::collection($getMovies);

        return response()->json([
            'message' => 'Suggested movies retrieved successfully',
            'suggestedMovies' => $suggestedMovies
        ], 200);
    }

    public function myMovies(Request $request)
    {
        $request->validate([
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);
        $user = getApiUser();

        $userMovies = UserMovies::active()
            ->where('user_id', $user->id)
            ->select('movie_id');

        $getMovies = Entertainment::whereIn('id', $userMovies)
            ->whereIn('type', ['movie', 'tvshow'])
            ->where('status', 1)
            ->with([
                'entertainmentGenerMappings',
                'entertainmentReviews',
                'entertainmentTalentMappings',
                'entertainmentStreamContentMappings',
                'entertainmentDownloadMappings',
            ]);

        if ($request->has('per_page')) {
            $movies = $getMovies->orderBy('id', 'desc')->paginate((int) $request->input('per_page'));
            return response()->json([
                'message' => 'User movies retrieved successfully',
                'userMovies' => MovieResource::collection($movies->items()),
                'pagination' => [
                    'current_page' => $movies->currentPage(),
                    'last_page' => $movies->lastPage(),
                    'per_page' => $movies->perPage(),
                    'total' => $movies->total(),
                ],
            ], 200);
        }

        return response()->json([
            'message' => 'User movies retrieved successfully',
            'userMovies' => MovieResource::collection($getMovies->limit(20)->get()),
        ], 200);
    }

    public function myWallet(Request $request)
    {
        $loggedInUser = getApiUser();

        $wallet = UserWallet::firstOrCreate(
            ['user_id' => $loggedInUser->id],
            ['balance' => 0]
        );

        return response()->json([
            'message' => 'User wallet retrieved successfully',
            'wallet' => $wallet,
            'currency' => strtoupper((string) config('services.stripe.currency', 'pkr')),
            'minimum_top_up' => (float) config('services.stripe.minimum_charge', 150),
            'whatsapp_number' => SiteSetting::whatsappNumber(),
        ], 200);
    }

    public function transactionHistory(Request $request)
    {
        $loggedInUser = getApiUser();

        $transactions = WalletTransaction::where('user_id', $loggedInUser->id)
            ->latest()
            ->limit(50)
            ->get();

        return response()->json([
            'message' => 'User transactions retrieved successfully',
            'transactions' => $transactions
        ], 200);
    }


}
