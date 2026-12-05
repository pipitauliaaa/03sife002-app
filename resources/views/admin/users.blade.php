@extends('admin.template')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between mb-3 py-3">
            <h3>Data Users</h3>
            <header class="justify-content-end">
                <button type="button" class="btn btn-primary" id="btnAdd">Tambah User</button>
            </header>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered" id="tabel_user">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        const apiToken = @json(session('auth_token', ''));
        console.log('API Token:', apiToken);

        $('#tabel_user').DataTable({
            ajax: {
                url: '{{ route('list-users') }}',
                method: 'GET',
                dataSrc: 'data',
                headers: {
                    'Authorization': `Bearer ${apiToken}`,
                    'Accept': 'application/json'
                }
            },
            columns: [
                {
                    data: null,
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'name' },
                { data: 'email' },
                { data: 'phone' },
                { data: 'address' },
                { data: 'role' },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        return `
                            <button type="button" class="btn btn-sm btn-warning btn-edit" data-id="${row.id}">Edit</button>
                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">Delete</button>
                        `;
                    }
                }
            ]
        });
    });
</script>
@endsection