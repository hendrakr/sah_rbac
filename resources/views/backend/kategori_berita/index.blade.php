@extends('backend.layouts.app')

@section('title','Manajemen Kategori Berita')

@section('content')

        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <div class="page-title">
                                        <h4 class="mb-0 font-size-18">Manajemen Kategori Berita</h4>
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Publikasi</a></li>
                                            <li class="breadcrumb-item"><a href="{{ route('backend.users.index') }}">Berita</a></li>
                                            <li class="breadcrumb-item active">Kategori Berita</li>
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
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="mdi mdi-plus"></i> Tambah Kategori
                </button>
                <p>
                <table id="kategoriTable" class="table table-bordered table-sm w-100">
                    <thead>
                        <tr class="table-light">
                            <th>#</th>
                            <th>Nama</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
  </div>
</div>

@include('backend.kategori_berita.modal')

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

/* ============================================================
   FORMAT ERROR
   ============================================================ */
function formatErrors(errors) {
    let html = "<ul>";
    $.each(errors, (k, v) => html += "<li>" + v[0] + "</li>");
    html += "</ul>";
    return html;
}

$(function () {

    var table = $('#kategoriTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.kategori_berita.datatable') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'name', name: 'name' },
            { data: 'slug', name: 'slug' },
            { data: 'description', name: 'description' },
            { data: 'action', name: 'action', orderable:false, searchable:false }
        ],
        language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
    });

    // Reset on modal close
    $('#addModal, #editModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $(this).find('.error-area').addClass('d-none').empty();
    });

    // ADD
    $('#addForm').submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: "{{ route('backend.kategori_berita.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function (res) {
                $('#addModal').modal('hide');
                table.ajax.reload(null, false);
                toastSuccess(res.message);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#addModal .error-area').removeClass('d-none').html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Gagal menyimpan kategori');
                }
            }
        });
    });

    // EDIT open
    $(document).on('click', '.editBtn', function () {
        var id = $(this).data('id');
        $.get("{{ url('backend/kategori_berita') }}/"+id, function (res) {
            $('#edit_id').val(res.id);
            $('#edit_name').val(res.name);
            $('#edit_description').val(res.description);
            $('#editModal').modal('show');
        });
    });

    // UPDATE
    $('#editForm').submit(function (e) {
        e.preventDefault();
        var id = $('#edit_id').val();
        $.ajax({
            url: "{{ url('backend/kategori_berita') }}/" + id,
            method: "PUT",
            data: $(this).serialize(),
            success: function (res) {
                $('#editModal').modal('hide');
                table.ajax.reload(null, false);
                toastSuccess(res.message);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#editModal .error-area').removeClass('d-none').html(formatErrors(xhr.responseJSON.errors));
                } else {
                    toastError('Gagal memperbarui kategori');
                }
            }
        });
    });

    // DELETE
    $(document).on('click', '.deleteBtn', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus kategori?',
            text: 'Data akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus'
        }).then((r)=>{
            if (r.isConfirmed) {
                $.ajax({
                    url: "{{ url('backend/kategori_berita') }}/"+id,
                    method: "DELETE",
                    data: { _token: "{{ csrf_token() }}" }
                }).done(function(res){
                    table.ajax.reload(null,false);
                    toastSuccess(res.message);
                }).fail(function(){
                    toastError('Gagal menghapus kategori');
                });
            }
        });
    });

});
</script>
@endpush
