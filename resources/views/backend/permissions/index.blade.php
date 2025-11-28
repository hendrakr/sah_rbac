@extends('backend.layouts.app')

@section('title','Manajemen Permission')

@section('content')

                    <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <div class="page-title">
                                        <h4 class="mb-0 font-size-18">Manajemen Permission</h4>
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Data Master</a></li>
                                            <li class="breadcrumb-item"><a href="{{ route('backend.users.index') }}">Pengguna</a></li>
                                            <li class="breadcrumb-item active">Pengaturan Permission</li>
                                        </ol>
                                    </div>

                                     
                                </div>
                            </div>
                    </div>


<div class="page-content-wrapper">
 <div class="row">
    <div class="col-12">

        <div class="card">
            <div class="card-body">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPermModal">
                <i class="mdi mdi-plus"></i> Tambah Permission
            </button>
            <p>
                <table id="permTable"
                 class="table  table-sm  table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                >
                    <thead>
                        <tr class="table-light">
                            <th>No</th>
                            <th>Name</th>
                            <th width="160px">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
 </div>
</div>
@include('backend.permissions.modal', ['permissions' => $permissions])
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* ============================================================
   TOAST — SAMA PERSIS DENGAN MODUL USER
   ============================================================ */
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

function toastSuccess(message) {
    Toast.fire({
        icon: 'success',
        title: message
    });
}

function toastError(message) {
    Toast.fire({
        icon: 'error',
        title: message
    });
}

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
        language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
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
