@extends('backend.layouts.app')

@section('title','Manajemen Permission')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Manajemen Permission</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPermModal">
        <i class="mdi mdi-plus"></i> Tambah Permission
    </button>
</div>

<div class="card">
    <div class="card-body">
        <table id="permTable" class="table table-bordered w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th width="160px">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

@include('backend.permissions.modal', ['permissions' => $permissions])
@endsection

@push('scripts')
<script>
$(function () {
    var permTable = $('#permTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.permissions.datatable') }}",
        columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'action', orderable:false, searchable:false }
        ],
        language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json" }
    });

    $('#addPermForm').submit(function (e) {
        e.preventDefault();
        $.post("{{ route('backend.permissions.store') }}", $(this).serialize())
            .done(function(res){
                $('#addPermModal').modal('hide');
                permTable.ajax.reload(null,false);
                toastSuccess(res.message || 'Permission dibuat');
            }).fail(function(xhr){
                if (xhr.status === 422) {
                    $('#addPermModal .error-area').removeClass('d-none').html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Gagal membuat permission');
                }
            });
    });

    // edit
    $(document).on('click','.editPermBtn', function(){
        var id = $(this).data('id');
        $.get("{{ url('backend/permissions') }}/"+id, function(res){
            $('#edit_perm_id').val(res.id);
            $('#edit_perm_name').val(res.name);
            $('#editPermModal').modal('show');
        });
    });

    $('#editPermForm').submit(function(e){
        e.preventDefault();
        var id = $('#edit_perm_id').val();
        $.ajax({
            url: "{{ url('backend/permissions') }}/"+id,
            method: "PUT",
            data: $(this).serialize()
        }).done(function(res){
            $('#editPermModal').modal('hide');
            permTable.ajax.reload(null,false);
            toastSuccess(res.message || 'Permission diperbarui');
        }).fail(function(xhr){
            if (xhr.status === 422) {
                $('#editPermModal .error-area').removeClass('d-none').html(formatErrors(xhr.responseJSON.errors));
            } else {
                toastError('Gagal memperbarui permission');
            }
        });
    });

    // delete
    $(document).on('click', '.deletePermBtn', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus permission?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus'
        }).then((r)=>{
            if (r.isConfirmed) {
                $.ajax({
                    url: "{{ url('backend/permissions') }}/"+id,
                    method: "DELETE",
                    data: { _token: "{{ csrf_token() }}" }
                }).done(function(res){
                    permTable.ajax.reload(null,false);
                    toastSuccess(res.message || 'Permission dihapus');
                }).fail(function(){
                    toastError('Gagal menghapus permission');
                });
            }
        });
    });

});
</script>
@endpush
