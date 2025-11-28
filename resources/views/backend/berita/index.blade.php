@extends('backend.layouts.app')

@section('title','Manajemen Berita')

@section('content')

<!-- PAGE HEADER -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div class="page-title">
                <h4 class="mb-0 font-size-18">Manajemen Berita</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Publikasi</a></li>
                    <li class="breadcrumb-item active">Berita</li>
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
                        <i class="mdi mdi-plus"></i> Tambah Berita
                    </button>

                    <p></p>

                    <table id="beritaTable" class="table table-bordered table-sm w-100">
                        <thead>
                            <tr class="table-light">
                                <th>#</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Gambar</th>
                                <th>Publish</th>
                                <th>Headline</th>
                                <th width="150px">Aksi</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>

        </div>
    </div>
</div>

@include('backend.berita.modal')

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* ===== TOAST ===== */
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false
});

function toastSuccess(msg){ Toast.fire({icon:'success', title:msg}); }
function toastError(msg){ Toast.fire({icon:'error', title:msg}); }

/* ===== FORMAT ERROR ===== */
function formatErrors(errors){
    let html = "<ul>";
    $.each(errors,(k,v)=> html += "<li>"+v[0]+"</li>");
    html += "</ul>";
    return html;
}

/* ============================================================
   DATATABLE
   ============================================================ */
var table = $('#beritaTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('backend.berita.datatable') }}",
    columns: [
        { data:'DT_RowIndex', orderable:false, searchable:false },
        { data:'judul', name:'judul' },
        { data:'kategori', name:'kategori' },
        { data:'gambar', orderable:false, searchable:false },
        { data:'status_publish' },
        { data:'status_headline' },
        { data:'action', orderable:false, searchable:false }
    ],
    language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
});

/* RESET FORM */
$('#addModal,#editModal').on('hidden.bs.modal',function(){
    $(this).find('form')[0].reset();
    $(this).find('.error-area').addClass('d-none').empty();
    $('#edit_gambar_preview').addClass('d-none');
});

/* ============================================================
   SIMPAN BERITA
   ============================================================ */
$('#addForm').submit(function(e){
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('backend.berita.store') }}",
        method: "POST",
        data: formData,
        processData:false,
        contentType:false,

        success: function(res){
            $('#addModal').modal('hide');
            table.ajax.reload(null,false);
            toastSuccess(res.message);
        },

        error: function(xhr){
            if(xhr.status===422){
                $('#addModal .error-area').removeClass('d-none')
                    .html(formatErrors(xhr.responseJSON.errors));
            }else{
                toastError('Gagal menyimpan berita');
            }
        }
    });
});

/* ============================================================
   TAMPILKAN FORM EDIT
   ============================================================ */
$(document).on('click','.editBtn',function(){
    let id = $(this).data('id');

    $.get("{{ url('backend/berita') }}/"+id, function(res){

        $('#edit_id').val(res.id);
        $('#edit_kategori_id').val(res.kategori_id);
        $('#edit_judul').val(res.judul);
        $('#edit_konten').val(res.konten);
        $('#edit_status_publish').val(res.status_publish);
        $('#edit_status_headline').val(res.status_headline);

        if(res.gambar){
            $('#edit_gambar_preview').attr('src', '/uploads/berita/'+res.gambar)
                .removeClass('d-none');
        }

        $('#editModal').modal('show');
    });
});

/* ============================================================
   UPDATE BERITA
   ============================================================ */
$('#editForm').submit(function(e){
    e.preventDefault();

    let id = $('#edit_id').val();
    let formData = new FormData(this);

    $.ajax({
        url: "{{ url('backend/berita') }}/" + id,
        method: "POST",
        data: formData,
        processData:false,
        contentType:false,

        success: function(res){
            $('#editModal').modal('hide');
            table.ajax.reload(null,false);
            toastSuccess(res.message);
        },

        error: function(xhr){
            if(xhr.status===422){
                $('#editModal .error-area').removeClass('d-none')
                    .html(formatErrors(xhr.responseJSON.errors));
            }else{
                toastError('Gagal memperbarui berita');
            }
        }
    });
});

/* ============================================================
   DELETE
   ============================================================ */
$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title: 'Hapus berita?',
        text: 'Data akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus'
    }).then((r)=>{
        if(r.isConfirmed){
            $.ajax({
                url: "{{ url('backend/berita') }}/"+id,
                method: "DELETE",
                data: { _token:"{{ csrf_token() }}" }
            }).done(function(res){
                table.ajax.reload(null,false);
                toastSuccess(res.message);
            }).fail(function(){
                toastError('Gagal menghapus berita');
            });
        }
    });

});
</script>
@endpush
