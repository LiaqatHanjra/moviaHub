@extends('layouts.app')

@section('title', 'Users Wallet')
@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <h3>Users Wallet</h3>
            <div class="dataTables_wrapper dt-bootstrap5 no-footer mt-4">
                <table id="walletsTable" class="table dataTable table-hover mb-0 w-100 nowrap no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Username</th>
                            <th>Contact Number</th>
                            <th>Balance</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="walletModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" id="walletForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="walletModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Current balance: <strong id="walletCurrent"></strong></p>
                    <input type="hidden" id="walletUserId">
                    <input type="hidden" id="walletType">
                    <div class="mb-3">
                        <label class="form-label" for="walletAmount">Amount</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" id="walletAmount" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="walletDescription">Note (optional)</label>
                        <input type="text" maxlength="255" class="form-control" id="walletDescription">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="walletSubmit">Submit</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            const table = $('#walletsTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                ajax: '{{ route('admin.wallets.index') }}',
                columns: [
                    { data: 'user', name: 'name', searchable: true },
                    { data: 'username', name: 'username', searchable: true },
                    { data: 'phone', name: 'users.phone', searchable: false },
                    { data: 'balance', name: 'balance', searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[0, 'desc']]
            });

            const modalEl = document.getElementById('walletModal');
            const modal = new bootstrap.Modal(modalEl);

            $(document).on('click', '.wallet-action', function() {
                const type = $(this).data('type');
                $('#walletUserId').val($(this).data('id'));
                $('#walletType').val(type);
                $('#walletCurrent').text($(this).data('balance'));
                $('#walletModalTitle').text((type === 'credit' ? 'Add balance to ' : 'Deduct balance from ') + $(this).data('name'));
                $('#walletSubmit').removeClass('btn-primary btn-success btn-danger')
                    .addClass(type === 'credit' ? 'btn-success' : 'btn-danger')
                    .text(type === 'credit' ? 'Add Balance' : 'Deduct Balance');
                $('#walletForm')[0].reset();
                modal.show();
            });

            $('#walletForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: '{{ url('admin/wallets') }}/' + $('#walletUserId').val() + '/adjust',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        type: $('#walletType').val(),
                        amount: $('#walletAmount').val(),
                        description: $('#walletDescription').val()
                    },
                    success: function(response) {
                        modal.hide();
                        Swal.fire('Success', response.message + '. New balance: ' + response.balance, 'success');
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        let msg = 'Something went wrong';
                        if (xhr.status === 422 && xhr.responseJSON) {
                            msg = xhr.responseJSON.errors
                                ? Object.values(xhr.responseJSON.errors).flat().join('<br>')
                                : xhr.responseJSON.message;
                        }
                        Swal.fire({ icon: 'error', title: 'Error', html: msg });
                    }
                });
            });
        });
    </script>
@endsection
