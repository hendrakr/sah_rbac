@extends('backend.layouts.app')

@section('title', 'Manajemen User')

@section('content')


                    <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <div class="page-title">
                                        <h4 class="mb-0 font-size-18">Manajemen Pengguna</h4>
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Data Master</a></li>
                                            <li class="breadcrumb-item active">Pengguna</li>
                                        </ol>
                                    </div>

                                     <div class="state-information d-none d-sm-block">
                                        <a href="{{ route('backend.roles.index') }}">
                                         <button class="btn btn-light" >
                                            <i class="mdi mdi-shield-account"></i> Pengaturan Kontrol Akses
                                        </button></a>
                                    </div>
                                </div>
                            </div>
                        </div>

<div class="page-content-wrapper">
 <div class="row">
    <div class="col-12">
       <div class="card">
            <div class="card-body">
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                                            <i class="mdi mdi-plus"></i> Tambah Pengguna 
                                        </button>
                                        <p>
                <table id="userTable" class="table table-sm  table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
            
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>
                </table>

            </div>
        </div>
    </div>
</div>
</div>

@include('backend.users.modal')

@endsection

@push('scripts')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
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

    // ===================== DATATABLE =====================
    let table = $('#userTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('backend.users.datatable') }}",
    columns: [
        { data: 'no', name: 'no', orderable: false, searchable: false },
        { data: 'name', name: 'name' },
        { data: 'email', name: 'email' },
        { data: 'role', name: 'role' },
        { data: 'action', name: 'action', orderable: false, searchable: false }
    ],
    columnDefs: [
          { targets: 3, orderable: false, searchable: false }
    ],
     language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
});

   
    // RESET FORM SETIAP MODAL DITUTUP
    $('#addModal, #editModal').on('hidden.bs.modal', function () {
        $('#addUserForm')[0].reset();
        $(this).find('form')[0].reset();
        $(this).find('.error-area').addClass('d-none').empty();
        $(this).find('.role_checkbox').prop('checked', false);
    });

    // ===================== CREATE =====================
    $('#addUserForm').submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('backend.users.store') }}",
            method: "POST",
            data: $(this).serialize(),

            success: function () {
                $('#addModal').modal('hide');
                table.ajax.reload();
                toastSuccess('User berhasil ditambahkan');
            },

            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#addModal .error-area').removeClass('d-none')
                        .html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Terjadi kesalahan');
                }
            }
        });
    });

    // ===================== FETCH DATA EDIT =====================
    $(document).on('click', '.editBtn', function () {
        let id = $(this).data('id');

        $.get("{{ url('backend/users') }}/" + id, function (res) {

            $('#edit_id').val(res.id);
            $('#edit_name').val(res.name);
            $('#edit_email').val(res.email);

            $('.role_checkbox').prop('checked', false);

            res.roles.forEach(r => {
                $('.role_checkbox[value="'+r.name+'"]').prop('checked', true);
            });

            $('#editModal').modal('show');
        });
    });

    // ===================== UPDATE =====================
    $('#editUserForm').submit(function (e) {
        e.preventDefault();

        let id = $('#edit_id').val();

        $.ajax({
            url: "{{ url('backend/users') }}/" + id,
            method: "PUT",
            data: $(this).serialize(),

            success: function () {
                $('#editModal').modal('hide');
                table.ajax.reload();
                toastSuccess('User berhasil diperbarui');
            },

            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#editModal .error-area').removeClass('d-none')
                        .html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Gagal memperbarui user');
                }
            }
        });
    });

    // ===================== DELETE =====================
    $(document).on('click', '.deleteBtn', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Hapus User?",
            text: "Data tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#e3342f",
            confirmButtonText: "Ya, Hapus",
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    url: "{{ url('backend/users') }}/" + id,
                    method: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },

                    success: function () {
                        table.ajax.reload();
                        toastSuccess('User berhasil dihapus');
                    },

                    error: function () {
                        toastError('Gagal menghapus user');
                    }
                });
            }
        });
    });

});

// Format error validasi
function formatErrors(errors) {
    let html = "<ul>";
    $.each(errors, (k,v) => html += "<li>"+v[0]+"</li>");
    html += "</ul>";
    return html;
}


// FIX 1 — Hapus fokus pada elemen aktif sebelum modal ditutup
$(document).on('hide.bs.modal', '.modal', function () {
    if (document.activeElement && document.activeElement !== document.body) {
        document.activeElement.blur();
    }
});

// FIX 2 — Setelah modal ditutup, pastikan tidak ada elemen dalam modal yang tetap fokus
$(document).on('hidden.bs.modal', '.modal', function () {
    $(this).find(':focus').blur();
});

// FIX 3 — Tombol close langsung di-blur agar tidak memicu warning
$(document).on('click', '.btn-close, .btn-modal-close', function () {
    $(this).blur();
});

// FIX 4 — Jika modal ditutup menggunakan ESC, tetap hapus fokus
$(document).on('keydown', function (e) {
    if (e.key === 'Escape') {
        if (document.activeElement && document.activeElement !== document.body) {
            document.activeElement.blur();
        }
    }
});

// FIX 5 — Mencegah fokus otomatis pindah ke backdrop (kejadian umum)
document.addEventListener('focusin', function (event) {
    if ($(event.target).hasClass('modal-backdrop')) {
        event.stopPropagation();
        document.activeElement.blur();
    }
});


</script>
@endpush
