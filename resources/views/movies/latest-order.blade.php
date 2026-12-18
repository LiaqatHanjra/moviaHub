@extends('layouts.app')

@section('title', 'Order Latest Movies')
@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <div class="position-relative z-3 w-50 d-flex justify-content-between">
                <h3>Latest Movies</h3>
                <div class="create_movie_button_container">
                    <button type="button" class="btn btn-primary rounded-1 create_movie_button z-3 opacity-100" id="saveMovieOrder">Save Order</button>
                </div>
            </div>
            <p class="mb-0 text-muted">Only active movies are shown. Drag to reorder, or move a movie to a position and lock it. Save a dragged order before moving or locking a movie.</p>
            <p class="mb-0 text-muted">Locked positions stay fixed when possible. Deactivating a movie removes its lock.</p>

            <div id="movieOrderNotice" class="alert mt-3 d-none" role="status" aria-live="polite"></div>
            <div class="dataTables_wrapper dt-bootstrap5 no-footer mt-4">
                <table id="latestMoviesTable" class="table dataTable table-hover mb-0 w-100 nowrap no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th scope="col" class="text-dark-emphasis bg-light-subtle" style="border-top-left-radius: 5px; border-bottom-left-radius: 5px;">#</th>
                            <th scope="col" class="text-dark-emphasis bg-light-subtle">Movie</th>
                            <th scope="col" class="text-dark-emphasis bg-light-subtle">Drag to reorder</th>
                            <th scope="col" class="text-dark-emphasis bg-light-subtle">Position</th>
                            <th scope="col" class="text-dark-emphasis bg-light-subtle" style="border-top-right-radius: 5px; border-bottom-right-radius: 5px;">Lock</th>
                        </tr>
                    </thead>
                    <tbody id="movieOrderList" data-first-position="{{ $movies->firstItem() ?? 1 }}">
                        @foreach ($movies as $movie)
                            <tr draggable="{{ $movie->latest_movie_order_locked ? 'false' : 'true' }}" data-movie-id="{{ $movie->id }}" data-locked="{{ $movie->latest_movie_order_locked ? 'true' : 'false' }}">
                                <td class="movie-order-number">{{ $movies->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($movie->poster_url || $movie->thumbnail_url)
                                            <img src="{{ $movie->poster_url ?: $movie->thumbnail_url }}" alt="" style="height: 168px; width: 112px; object-fit: cover; border-radius: 6px;">
                                        @endif
                                        <span>{{ $movie->name ?: 'Untitled movie' }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if ($movie->latest_movie_order_locked)
                                        <span class="text-muted">Locked</span>
                                    @else
                                        <i class="bi bi-grip-vertical" aria-hidden="true"></i><span class="visually-hidden">Drag this movie</span>
                                    @endif
                                </td>
                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary movie-position-toggle"
                                        aria-label="Set position for {{ $movie->name ?: 'Untitled movie' }}"
                                        aria-expanded="false"
                                        aria-controls="movie-position-{{ $movie->id }}"
                                        @disabled($movie->latest_movie_order_locked)>
                                        <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                                    </button>
                                    <form id="movie-position-{{ $movie->id }}" class="movie-position-form d-none mt-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <label class="visually-hidden" for="movie-position-input-{{ $movie->id }}">Move to position</label>
                                            <input
                                                id="movie-position-input-{{ $movie->id }}"
                                                class="form-control form-control-sm"
                                                type="number"
                                                min="1"
                                                max="{{ $movies->total() }}"
                                                step="1"
                                                value="{{ $movies->firstItem() + $loop->index }}"
                                                required
                                                aria-label="Position for {{ $movie->name ?: 'Untitled movie' }}">
                                            <button type="submit" class="btn btn-sm btn-primary">Move</button>
                                        </div>
                                    </form>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm {{ $movie->latest_movie_order_locked ? 'btn-warning' : 'btn-outline-secondary' }} movie-lock-toggle"
                                        aria-label="{{ $movie->latest_movie_order_locked ? 'Unlock' : 'Lock' }} position for {{ $movie->name ?: 'Untitled movie' }}"
                                        aria-pressed="{{ $movie->latest_movie_order_locked ? 'true' : 'false' }}">
                                        <i class="bi {{ $movie->latest_movie_order_locked ? 'bi-lock-fill' : 'bi-unlock' }}" aria-hidden="true"></i>
                                        {{ $movie->latest_movie_order_locked ? 'Unlock' : 'Lock' }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @php
                    $currentPage = $movies->currentPage();
                    $lastPage = $movies->lastPage();

                    if ($lastPage <= 7) {
                        $firstVisiblePage = 1;
                        $lastVisiblePage = $lastPage;
                    } elseif ($currentPage <= 3) {
                        $firstVisiblePage = 1;
                        $lastVisiblePage = 5;
                    } elseif ($currentPage >= $lastPage - 2) {
                        $firstVisiblePage = $lastPage - 4;
                        $lastVisiblePage = $lastPage;
                    } else {
                        $firstVisiblePage = $currentPage - 2;
                        $lastVisiblePage = $currentPage + 2;
                    }
                @endphp
                <div class="row mt-3 align-items-center">
                    <div class="col-sm-12 col-md-5">
                        <div class="dataTables_info" role="status">
                            Showing {{ $movies->firstItem() ?? 0 }} to {{ $movies->lastItem() ?? 0 }} of {{ $movies->total() }} entries
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="dataTables_paginate paging_simple_numbers">
                            <ul class="pagination">
                                <li class="paginate_button page-item previous {{ $movies->onFirstPage() ? 'disabled' : '' }}">
                                    @if ($movies->onFirstPage())
                                        <span class="page-link">Previous</span>
                                    @else
                                        <a class="page-link" href="{{ route('admin.latest-movies.index', ['page' => $currentPage - 1]) }}">Previous</a>
                                    @endif
                                </li>

                                @if ($firstVisiblePage > 1)
                                    <li class="paginate_button page-item">
                                        <a class="page-link" href="{{ route('admin.latest-movies.index', ['page' => 1]) }}">1</a>
                                    </li>
                                    @if ($firstVisiblePage > 2)
                                        <li class="paginate_button page-item disabled"><span class="page-link">…</span></li>
                                    @endif
                                @endif

                                @for ($pageNumber = $firstVisiblePage; $pageNumber <= $lastVisiblePage; $pageNumber++)
                                    <li class="paginate_button page-item {{ $currentPage === $pageNumber ? 'active' : '' }}">
                                        @if ($currentPage === $pageNumber)
                                            <span class="page-link">{{ $pageNumber }}</span>
                                        @else
                                            <a class="page-link" href="{{ route('admin.latest-movies.index', ['page' => $pageNumber]) }}">{{ $pageNumber }}</a>
                                        @endif
                                    </li>
                                @endfor

                                @if ($lastVisiblePage < $lastPage)
                                    @if ($lastVisiblePage < $lastPage - 1)
                                        <li class="paginate_button page-item disabled"><span class="page-link">…</span></li>
                                    @endif
                                    <li class="paginate_button page-item">
                                        <a class="page-link" href="{{ route('admin.latest-movies.index', ['page' => $lastPage]) }}">{{ $lastPage }}</a>
                                    </li>
                                @endif

                                <li class="paginate_button page-item next {{ $movies->hasMorePages() ? '' : 'disabled' }}">
                                    @if ($movies->hasMorePages())
                                        <a class="page-link" href="{{ route('admin.latest-movies.index', ['page' => $currentPage + 1]) }}">Next</a>
                                    @else
                                        <span class="page-link">Next</span>
                                    @endif
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            const list = document.getElementById('movieOrderList');
            const saveButton = document.getElementById('saveMovieOrder');
            const notice = document.getElementById('movieOrderNotice');
            let savedOrder = Array.from(list.rows).map(row => row.dataset.movieId).join(',');
            let draggedRow = null;

            function hasUnsavedOrder() {
                return Array.from(list.rows).map(row => row.dataset.movieId).join(',') !== savedOrder;
            }

            function updatePositions() {
                const firstPosition = Number(list.dataset.firstPosition);
                Array.from(list.rows).forEach(function (row, index) {
                    const position = firstPosition + index;
                    row.querySelector('.movie-order-number').textContent = position;
                    const input = row.querySelector('.movie-position-form input');
                    input.value = position;
                    input.max = {{ $movies->total() }};
                });
            }

            list.addEventListener('dragstart', function (event) {
                if (event.target.closest('button, input, form') || event.target.closest('tr')?.dataset.locked === 'true') {
                    event.preventDefault();
                    return;
                }
                draggedRow = event.target.closest('tr');
                if (draggedRow) {
                    event.dataTransfer.effectAllowed = 'move';
                    event.dataTransfer.setData('text/plain', draggedRow.dataset.movieId);
                }
            });

            list.addEventListener('dragover', function (event) {
                event.preventDefault();
                const targetRow = event.target.closest('tr');
                if (!draggedRow || !targetRow || targetRow === draggedRow || targetRow.dataset.locked === 'true') {
                    return;
                }

                const bounds = targetRow.getBoundingClientRect();
                const insertAfter = event.clientY > bounds.top + bounds.height / 2;
                const rows = Array.from(list.rows);
                const unlocked = rows.filter(row => row.dataset.locked !== 'true');
                unlocked.splice(unlocked.indexOf(draggedRow), 1);
                const targetIndex = unlocked.indexOf(targetRow) + (insertAfter ? 1 : 0);
                unlocked.splice(targetIndex, 0, draggedRow);
                let unlockedIndex = 0;
                rows.forEach(function (row) {
                    list.appendChild(row.dataset.locked === 'true' ? row : unlocked[unlockedIndex++]);
                });
                updatePositions();
            });

            list.addEventListener('dragend', function () {
                draggedRow = null;
            });

            list.addEventListener('click', function (event) {
                const lockButton = event.target.closest('.movie-lock-toggle');
                if (lockButton) {
                    if (hasUnsavedOrder()) {
                        notice.className = 'alert mt-3 alert-warning';
                        notice.textContent = 'Save the dragged order before changing a lock.';
                        return;
                    }
                    const row = lockButton.closest('tr');
                    lockButton.disabled = true;
                    fetch(@json(route('admin.latest-movies.lock')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                        },
                        body: JSON.stringify({
                            movie_id: row.dataset.movieId,
                            position: Number(row.querySelector('.movie-order-number').textContent),
                            locked: row.dataset.locked !== 'true',
                        }),
                    }).then(async function (response) {
                        const result = await response.json();
                        if (!response.ok) {
                            throw new Error(result.message || 'Unable to change the movie lock.');
                        }
                        window.location.reload();
                    }).catch(function (error) {
                        notice.className = 'alert mt-3 alert-danger';
                        notice.textContent = error.message || 'Unable to change the movie lock.';
                        lockButton.disabled = false;
                    });
                    return;
                }

                const toggle = event.target.closest('.movie-position-toggle');
                if (!toggle) {
                    return;
                }

                const form = document.getElementById(toggle.getAttribute('aria-controls'));
                const isOpening = form.classList.contains('d-none');
                form.classList.toggle('d-none', !isOpening);
                toggle.setAttribute('aria-expanded', String(isOpening));
                if (isOpening) {
                    form.querySelector('input').focus();
                }
            });

            list.addEventListener('submit', async function (event) {
                const form = event.target.closest('.movie-position-form');
                if (!form) {
                    return;
                }
                event.preventDefault();
                if (hasUnsavedOrder()) {
                    notice.className = 'alert mt-3 alert-warning';
                    notice.textContent = 'Save the dragged order before moving a movie.';
                    return;
                }

                const input = form.querySelector('input');
                input.setCustomValidity('');
                const position = Number(input.value);
                const row = form.closest('tr');
                const moveButton = form.querySelector('button[type="submit"]');
                notice.className = 'alert mt-3 d-none';
                moveButton.disabled = true;
                try {
                    const response = await fetch(@json(route('admin.latest-movies.move')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                        },
                        body: JSON.stringify({
                            movie_id: row.dataset.movieId,
                            position: position,
                        }),
                    });
                    const result = await response.json();
                    if (!response.ok) {
                        notice.className = 'alert mt-3 alert-danger';
                        notice.textContent = result.message || 'Unable to move this movie.';
                        return;
                    }

                    window.location.href = @json(route('admin.latest-movies.index')) + '?page=' + result.page;
                } catch (error) {
                    notice.className = 'alert mt-3 alert-danger';
                    notice.textContent = 'Unable to move this movie. Please try again.';
                } finally {
                    moveButton.disabled = false;
                }
            });

            saveButton.addEventListener('click', async function () {
                saveButton.disabled = true;
                notice.className = 'alert mt-3 d-none';
                try {
                    const response = await fetch(@json(route('admin.latest-movies.order')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                        },
                        body: JSON.stringify({
                            page: @json($movies->currentPage()),
                            movie_ids: Array.from(list.rows).map(function (row) {
                                return row.dataset.movieId;
                            }),
                        }),
                    });
                    const result = await response.json();
                    notice.className = 'alert mt-3 ' + (response.ok ? 'alert-success' : 'alert-danger');
                    notice.textContent = result.message || 'Unable to save the movie order.';
                    if (response.ok) {
                        savedOrder = Array.from(list.rows).map(row => row.dataset.movieId).join(',');
                    }
                } catch (error) {
                    notice.className = 'alert mt-3 alert-danger';
                    notice.textContent = 'Unable to save the movie order. Please try again.';
                } finally {
                    saveButton.disabled = false;
                }
            });
        })();
    </script>
@endsection
