<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entertainment;
use App\Models\User;
use App\Models\UserMovies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserMovieAssignmentController extends Controller
{
    public function index()
    {
        $assignments = UserMovies::active()
            ->join('users', 'users.id', '=', 'user_movies.user_id')
            ->join('entertainments', 'entertainments.id', '=', 'user_movies.movie_id')
            ->select([
                'user_movies.id',
                'users.name as user_name',
                'users.email as user_email',
                'entertainments.name as movie_name',
                'user_movies.created_at',
            ])
            ->latest('user_movies.created_at')
            ->paginate(20);

        return view('settings.user-movies.index', compact('assignments'));
    }

    public function searchUsers(Request $request)
    {
        $validated = $request->validate([
            'query' => 'nullable|string|max:100',
        ]);
        $search = trim($validated['query'] ?? '');

        if ($search === '') {
            return response()->json([]);
        }

        $users = User::whereNot('admin', 1)
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->limit(20)
            ->get(['id', 'name', 'email'])
            ->map(fn (User $user) => [
                'id' => $user->id,
                'text' => "{$user->name} ({$user->email})",
            ]);

        return response()->json($users);
    }

    public function searchMovies(Request $request)
    {
        $validated = $request->validate([
            'query' => 'nullable|string|max:100',
        ]);
        $search = trim($validated['query'] ?? '');

        if ($search === '') {
            return response()->json([]);
        }

        $movies = Entertainment::where('type', 'movie')
            ->where('status', 1)
            ->where('name', 'like', "%{$search}%")
            ->orderBy('name')
            ->limit(20)
            ->get(['id', 'name'])
            ->map(fn (Entertainment $movie) => [
                'id' => $movie->id,
                'text' => $movie->name,
            ]);

        return response()->json($movies);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'movie_id' => 'required|integer|exists:entertainments,id',
        ]);

        $user = User::whereKey($validated['user_id'])
            ->whereNot('admin', 1)
            ->first();
        if (!$user) {
            throw ValidationException::withMessages([
                'user_id' => 'Select a valid customer account.',
            ]);
        }

        $movie = Entertainment::whereKey($validated['movie_id'])
            ->where('type', 'movie')
            ->where('status', 1)
            ->first();
        if (!$movie) {
            throw ValidationException::withMessages([
                'movie_id' => 'Select an active movie.',
            ]);
        }

        DB::transaction(function () use ($user, $movie) {
            $assignment = UserMovies::withTrashed()
                ->where('user_id', $user->id)
                ->where('movie_id', $movie->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$assignment) {
                $assignment = new UserMovies();
                $assignment->user_id = $user->id;
                $assignment->movie_id = $movie->id;
            } elseif ($assignment->trashed()) {
                $assignment->restore();
            }

            $assignment->total_movies = 1;
            $assignment->created_at = now();
            $assignment->save();
        });

        return redirect()
            ->route('admin.movie-assignments.index')
            ->with('success', "\"{$movie->name}\" was assigned to {$user->name} for 10 days.");
    }

    public function destroy(UserMovies $assignment)
    {
        $assignment->delete();

        return redirect()
            ->route('admin.movie-assignments.index')
            ->with('success', 'Movie access was removed from the user.');
    }
}
