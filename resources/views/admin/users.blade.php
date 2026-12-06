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

<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="userForm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="userModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            @csrf
            <input type="hidden" id="id" name="id">
            <div class="form-group mb-3">
                <label for="userName">Name</label>
                <input type="text" class="form-control" id="userName" placeholder="Enter name" required>
            </div>
            <div class="form-group mb-3">
                <label for="userEmail">Email</label>
                <input type="email" class="form-control" id="userEmail" placeholder="Enter email" required>
            </div>
            <div class="form-group mb-3">
                <label for="userPassword">Password</label>
                <input type="password" class="form-control" id="userPassword" placeholder="Enter password">
            </div>
            <div class="form-group mb-3">
                <label for="userPhone">Phone</label>
                <input type="text" class="form-control" id="userPhone" placeholder="Enter phone" required>
            </div>
            <div class="form-group mb-3">
                <label for="userAddress">Address</label>
                <textarea class="form-control" id="userAddress" placeholder="Enter address" required></textarea>
            </div>
            <div class="form-group mb-3">
                <label for="role">Role</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="">Select Role</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" 
integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" 
crossorigin="anonymous" referrerpolicy="no-referrer">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" 
integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" 
crossorigin="anonymous" referrerpolicy="no-referrer"></script>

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
                },
                error: function (xhr, error, thrown) {
                    toastr.error('Gagal memuat data pengguna. Silakan coba lagi.');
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
            ],
            initComplete: function(setting, json) {
                if (json && json.message) {
                    toastr.success(json.message);
                }
            }
        });

        $('#btnAdd').click(function () {
        const form = $('#userForm')[0];
        if (form) {
        form.reset();
        }
         $('#id').val('');
         $('#userModalLabel').text('Add User');
         $('#userModal').modal('show');
});

        $('#userForm').submit(function(e){
            e.preventDefault();
            const id = $('#id').val();
            const url = id ? `{{ url('api/users') }}/${id}` : '{{ url('api/users') }}';
            const method = id ? 'PUT' : 'POST';
            const data = {
                name: $('#userName').val(),
                email: $('#userEmail').val(),
                phone: $('#userPhone').val(),
                address: $('#userAddress').val(),
                role: $('#role').val()
            };
            const password = $('#userPassword').val();
            if (password) {
                data.password = password;
            }
            $.ajax({
                url: url,
                method: method,
                headers: {
                    'Authorization': `Bearer ${apiToken}`,
                    'Accept': 'application/json'
                },
                data: data,
                success: function(response) {
                    $('#userModal').modal('hide');
                    $('#tabel_user').DataTable().ajax.reload();
                    toastr.success(response.message || 'User saved successfully.');
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors || {};
                    let errorMessage = 'Gagal menyimpan user. Silakan coba lagi.';
                    if (Object.keys(errors).length > 0) {
                        errorMessage = Object.values(errors).flat().join('<br>');
                    }
                    toastr.error(errorMessage);
                }
            });
        });

        $('#tabel_user').on('click', '.btn-edit', function(){
            const id = $(this).data('id');
            $.ajax({
                url: `{{ url('api/users') }}/${id}`,
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${apiToken}`,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    const user = response.data;
                    $('#id').val(user.id);
                    $('#userName').val(user.name);
                    $('#userEmail').val(user.email);
                    $('#userPassword').val('');
                    $('#userPhone').val(user.phone);
                    $('#userAddress').val(user.address);
                    $('#role').val(user.role);
                    $('#userModalLabel').text('Edit User');
                    $('#userModal').modal('show');
                },
                error: function(xhr) {
                    toastr.error('Gagal memuat data pengguna. Silakan coba lagi.');
                }
            });
        });

        $('#tabel_user').on('click', '.btn-delete', function(){
            const id = $(this).data('id');
            if (!confirm('Yakin ingin menghapus user ini?')) {
                return;
            }
            $.ajax({
                url: `{{ url('api/users') }}/${id}`,
                method: 'DELETE',
                headers: {
                    'Authorization': `Bearer ${apiToken}`,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    $('#tabel_user').DataTable().ajax.reload();
                    toastr.success(response.message || 'User deleted successfully.');
                },
                error: function(xhr) {
                    toastr.error('Gagal menghapus user. Silakan coba lagi.');
                }
            });
        });
    });
</script>
@endsection