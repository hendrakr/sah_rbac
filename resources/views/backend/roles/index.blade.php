@extends('backend.layouts.app')

@section('title','Manajemen Role')

@section('content')


<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <div class="page-title">
                                        <h4 class="mb-0 font-size-18">Manajemen Role</h4>
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Data Master</a></li>
                                            <li class="breadcrumb-item"><a href="{{ route('backend.users.index') }}">Pengguna</a></li>
                                            <li class="breadcrumb-item active">Pengaturan Kontrol Akses</li>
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
                     <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoleModal">
            <i class="mdi mdi-plus"></i> Tambah Role
        </button>
        <p>
                    <table id="rolesTable" class="table  table-sm  table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr class="table-light">
                                <th >No</th>
                                <th>Nama Role</th>
                                <th>Jumlah Permission</th>
                                <th width="160px">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
</div>
</div>
</div>
@include('backend.roles.modal', ['permissions' => $permissions])
@endsection

@push('scripts')
<!-- SweetAlert2 -->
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

/* ============================================================
   FORMAT ERROR
   ============================================================ */
function formatErrors(errors) {
    let html = "<ul>";
    $.each(errors, (k, v) => html += "<li>" + v[0] + "</li>");
    html += "</ul>";
    return html;
}

/* ============================================================
   MAIN SCRIPT
   ============================================================ */
$(function () {

    /* ===================== DATATABLE ===================== */
    let table = $('#rolesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.roles.datatable') }}",
        columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false }, // <--- nomor urut
            { data: 'name' },
            { data: 'permissions_count' },
            { data: 'action', orderable:false, searchable:false }
        ],
        language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
    });

    /* ============================================================
       RESET MODAL — SAMA PERSIS DENGAN USER
       ============================================================ */
    $('#addRoleModal, #editRoleModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $(this).find('.error-area').addClass('d-none').empty();
        $(this).find('.perm_checkbox').prop('checked', false);
    });

    /* ===================== CREATE ===================== */
    $('#addRoleForm').submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('backend.roles.store') }}",
            method: "POST",
            data: $(this).serialize(),

            success: function () {
                $('#addRoleModal').modal('hide');
                table.ajax.reload();
                toastSuccess('Role berhasil ditambahkan');
            },

            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#addRoleModal .error-area')
                        .removeClass('d-none')
                        .html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Terjadi kesalahan');
                }
            }
        });
    });

    /* ===================== FETCH EDIT ===================== */
    $(document).on('click', '.editRoleBtn', function () {
        let id = $(this).data('id');

        $.get("{{ url('backend/roles') }}/" + id, function (res) {

            $('#edit_role_id').val(res.id);
            $('#edit_role_name').val(res.name);

            $('#editRoleModal .perm_checkbox').prop('checked', false);

            res.permissions.forEach(p => {
                $('#editRoleModal .perm_checkbox[value="' + p.name + '"]').prop('checked', true);
            });

            $('#editRoleModal').modal('show');
        });
    });

    /* ===================== UPDATE ===================== */
    $('#editRoleForm').submit(function (e) {
        e.preventDefault();

        let id = $('#edit_role_id').val();

        $.ajax({
            url: "{{ url('backend/roles') }}/" + id,
            method: "PUT",
            data: $(this).serialize(),

            success: function () {
                $('#editRoleModal').modal('hide');
                table.ajax.reload();
                toastSuccess('Role berhasil diperbarui');
            },

            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#editRoleModal .error-area')
                        .removeClass('d-none')
                        .html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Gagal update role');
                }
            }
        });
    });

    /* ===================== DELETE ===================== */
    $(document).on('click', '.deleteRoleBtn', function () {

        let id = $(this).data('id');

        Swal.fire({
            title: "Hapus Role?",
            text: "Semua permission role ini akan hilang.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#e3342f",
            confirmButtonText: "Ya, Hapus",
        }).then((r) => {
            if (r.isConfirmed) {

                $.ajax({
                    url: "{{ url('backend/roles') }}/" + id,
                    method: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },

                    success: function () {
                        table.ajax.reload();
                        toastSuccess('Role berhasil dihapus');
                    },

                    error: function () {
                        toastError('Gagal menghapus role');
                    }
                });
            }
        });
    });

});

/* ============================================================
   FIX FOCUS MODAL — SAMA DENGAN MODUL USER
   ============================================================ */
$(document).on('hide.bs.modal', '.modal', function () {
    if (document.activeElement && document.activeElement !== document.body) {
        document.activeElement.blur();
    }
});

$(document).on('hidden.bs.modal', '.modal', function () {
    $(this).find(':focus').blur();
});

$(document).on('click', '.btn-close, .btn-modal-close', function () {
    $(this).blur();
});

$(document).on('keydown', function (e) {
    if (e.key === 'Escape') {
        if (document.activeElement && document.activeElement !== document.body) {
            document.activeElement.blur();
        }
    }
});

document.addEventListener('focusin', function (event) {
    if ($(event.target).hasClass('modal-backdrop')) {
        event.stopPropagation();
        document.activeElement.blur();
    }
});
</script>
@endpush

