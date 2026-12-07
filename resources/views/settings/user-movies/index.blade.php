@extends('layouts.app')

@section('title', 'Assign Movies')

@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <h3>Assign Movies</h3>
            <p class="text-muted">Assign an active movie to a user. Assigned movies appear in My Movies for 10 days.</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.movie-assignments.store') }}" method="POST" class="mb-5">
                @csrf
                <div class="row align-items-end">
                    <div class="col-md-5 mb-3">
                        <label for="user_id" class="form-label fw-bold">User</label>
                        <select
                            id="user_id"
                            name="user_id"
                            class="form-select select2 @error('user_id') is-invalid @enderror"
                            data-url="{{ route('admin.movie-assignments.search-users') }}"
                            required
                        ></select>
                        @error('user_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-5 mb-3">
                        <label for="movie_id" class="form-label fw-bold">Movie</label>
                        <select
                            id="movie_id"
                            name="movie_id"
                            class="form-select select2 @error('movie_id') is-invalid @enderror"
                            data-url="{{ route('admin.movie-assignments.search-movies') }}"
                            required
                        ></select>
                        @error('movie_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-primary w-100">Assign Movie</button>
                    </div>
                </div>
            </form>

            <h5 class="mb-3">Active Assignments</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Movie</th>
                            <th>Expires</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assignments as $assignment)
                            <tr>
                                <td>{{ $assignment->user_name }}</td>
                                <td>{{ $assignment->user_email }}</td>
                                <td>{{ $assignment->movie_name }}</td>
                                <td>{{ $assignment->created_at->copy()->addDays(\App\Models\UserMovies::RENTAL_DURATION_DAYS)->format('M j, Y') }}</td>
                                <td class="text-end">
                                    <form
                                        action="{{ route('admin.movie-assignments.destroy', $assignment->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Remove this movie from the user?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No active movie assignments.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $assignments->links() }}
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function () {
            $('#user_id, #movie_id').each(function () {
                const select = $(this);

                select.select2({
                    placeholder: select.attr('id') === 'user_id' ? 'Search users...' : 'Search movies...',
                    allowClear: true,
                    width: '100%',
                    ajax: {
                        url: select.data('url'),
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return { query: params.term || '' };
                        },
                        processResults: function (data) {
                            return { results: data };
                        },
                        cache: true
                    },
                    minimumInputLength: 1
                });
            });
        });
    </script>
@endsection
