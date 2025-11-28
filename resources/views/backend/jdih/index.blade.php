@extends('backend.layouts.app')

@section('title','Manajemen JDIH')

@section('content')

<!-- PAGE HEADER -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div class="page-title">
                <h4 class="mb-0 font-size-18">Manajemen JDIH</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Produk Hukum</a></li>
                    <li class="breadcrumb-item active">JDIH</li>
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
                        <i class="mdi mdi-plus"></i> Tambah Produk Hukum
                    </button>

                    <p></p>

                    <table id="jdihTable" class="table table-bordered table-sm w-100">
                        <thead>
                            <tr class="table-light">
                                <th>#</th>
                                <th>Jenis Produk</th>
                                <th>Nomor</th>
                                <th>Tahun</th>
                                <th>Tentang</th>
                                <th>File</th>
                                <th width="150px">Aksi</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>

        </div>
    </div>
</div>

@include('backend.jdih.modal')

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* =======================
   TOAST
======================= */
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    timer: 2000,
    timerProgressBar: true,
    showConfirmButton: false
});
function toastSuccess(msg){ Toast.fire({icon:'success', title:msg}); }
function toastError(msg){ Toast.fire({icon:'error', title:msg}); }

/* =======================
   FORMAT ERROR
======================= */
function formatErrors(errors){
    let html = "<ul>";
    $.each(errors,(k,v)=> html += "<li>"+v[0]+"</li>");
    html += "</ul>";
    return html;
}

/* =======================
   DATATABLE
======================= */
var table = $('#jdihTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('backend.jdih.datatable') }}",
    columns: [
        { data:'DT_RowIndex', orderable:false, searchable:false },
        { data:'jenis_produk_hukum' },
        { data:'nomor_peraturan' },
        { data:'tahun' },
        { data:'tentang' },
        { data:'file', orderable:false, searchable:false },
        { data:'action', orderable:false, searchable:false }
    ],
    language: { url: "{{ asset('backend/datatables/i18n/id.json') }}" }
});

/* RESET FORM */
$('#addModal,#editModal').on('hidden.bs.modal',function(){
    $(this).find('form')[0].reset();
    $(this).find('.error-area').addClass('d-none').empty();
    $('#edit_file_link').addClass('d-none');
});

/* =======================
   SIMPAN
======================= */
$('#addForm').submit(function(e){
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('backend.jdih.store') }}",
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
                toastError('Gagal menyimpan data');
            }
        }
    });
});

/* =======================
   EDIT (SHOW DATA)
======================= */
$(document).on('click','.editBtn',function(){
    let id = $(this).data('id');

    $.get("{{ url('backend/jdih') }}/"+id, function(res){

        $('#edit_id').val(res.id);
        $('#edit_jenis_produk_hukum').val(res.jenis_produk_hukum);
        $('#edit_nomor_peraturan').val(res.nomor_peraturan);
        $('#edit_tahun').val(res.tahun);
        $('#edit_tentang').val(res.tentang);

        if(res.file){
            $('#edit_file_link')
                .attr('href','/uploads/jdih/'+res.file)
                .text('Lihat File')
                .removeClass('d-none');
        }

        $('#editModal').modal('show');
    });
});

/* =======================
   UPDATE
======================= */
$('#editForm').submit(function(e){
    e.preventDefault();

    let id = $('#edit_id').val();
    let formData = new FormData(this);

    $.ajax({
        url: "{{ url('backend/jdih') }}/" + id,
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
                toastError('Gagal memperbarui data');
            }
        }
    });
});

/* =======================
   DELETE
======================= */
$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title: 'Hapus data?',
        text: 'Data akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus'
    }).then((r)=>{
        if(r.isConfirmed){
            $.ajax({
                url: "{{ url('backend/jdih') }}/"+id,
                method: "DELETE",
                data: { _token:"{{ csrf_token() }}" }
            }).done(function(res){
                table.ajax.reload(null,false);
                toastSuccess(res.message);
            }).fail(function(){
                toastError('Gagal menghapus data');
            });
        }
    });

});
</script>
@endpush
