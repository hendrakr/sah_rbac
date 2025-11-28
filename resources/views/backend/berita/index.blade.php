@extends('backend.layouts.app')

@section('title','Manajemen Berita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Manajemen Berita</h4>
    @can('berita.create')
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBerita">
        <i class="mdi mdi-plus"></i> Tambah Berita
    </button>
    @endcan
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered" id="tblBerita">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Gambar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

{{-- ======================= --}}
{{-- MODAL ADD/EDIT          --}}
{{-- ======================= --}}
<div class="modal fade" id="modalBerita" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="formBerita" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Berita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori_id" id="kategori_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            {{-- $kategori berasal dari BeritaController@index --}}
                            @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" class="form-control" name="judul" id="judul" required>
                    </div>

                    <div class="mb-3">
                        <label>Konten</label>
                        <textarea class="form-control" name="konten" id="konten" rows="4" required></textarea>
                    </div>
                
                    <div class="mb-3">
                        <label>Status Publish</label>
                        <select name="status_publish" id="status_publish" class="form-control" required>
                            <option value="draft">Draft</option>
                            <option value="publish">Publish</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Gambar (Opsional)</label>
                        <input type="file" class="form-control" name="gambar" id="gambar" accept="image/*">
                        <div class="mt-2" id="preview"></div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* ============================================================
   TOAST FUNCTION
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
    Toast.fire({ icon: 'success', title: message });
}

function toastError(message) {
    Toast.fire({ icon: 'error', title: message });
}

/* ============================================================
   FORMAT VALIDATION ERROR
   ============================================================ */
function formatErrors(errors) {
    let html = "<ul>";
    $.each(errors, (k, v) => html += "<li>" + v[0] + "</li>");
    html += "</ul>";
    return html;
}

$(document).ready(function () {
    let table; // Deklarasi variabel table di luar scope document ready

    // ============================
    // DATATABLES
    // ============================
    table = $('#tblBerita').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.berita.datatable') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'kategori', name: 'kategori' },
            { data: 'judul', name: 'judul' },
            { data: 'gambar', name: 'gambar', orderable:false, searchable:false },
            { data: 'status_publish', name: 'status_publish' },
            { data: 'aksi', name: 'aksi', orderable:false, searchable:false },
        ]
    });


    // ============================
    // RESET FORM SAAT MODAL DIBUKA/TUTUP
    // ============================
    $('#modalBerita').on('show.bs.modal', function(){
        $('#formBerita')[0].reset();
        $('#id').val('');
        $('#preview').html('');
        $('.modal-title').text('Tambah Berita'); 
    });

    $('#modalBerita').on('hidden.bs.modal', function(){
        $('#formBerita')[0].reset();
        $('#id').val('');
        $('#preview').html('');
    });


    // ============================
    // SIMPAN / UPDATE (Menggunakan FormData untuk file upload)
    // ============================
    $('#formBerita').submit(function (e) {
        e.preventDefault();

        let id = $('#id').val();
        let url = id ? "/backend/berita/" + id : "{{ route('backend.berita.store') }}";
        
        let formData = new FormData(this);
        
        // WAJIB: Tambahkan token CSRF ke FormData secara eksplisit
        // Karena kita menggunakan AJAX POST (meskipun untuk PUT)
        formData.append("_token", "{{ csrf_token() }}");
        
        // WAJIB: Jika ada ID (UPDATE), tambahkan method spoofing PUT
        if (id) {
            formData.append("_method", "PUT"); 
        }

        $.ajax({
            url: url,
            method: "POST", // Harus POST jika mengirim FormData
            data: formData,
            processData: false, // WAJIB untuk FormData (mencegah JQuery memproses data)
            contentType: false, // WAJIB untuk FormData (mencegah JQuery mengatur content type)

            success: function () {
                $('#modalBerita').modal('hide');
                table.ajax.reload();
                toastSuccess(id ? "Berita berhasil diperbarui" : "Berita berhasil disimpan");
            },

            error: function (xhr) {
                if (xhr.status === 422) {
                    toastError("Validasi gagal!");
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        html: formatErrors(xhr.responseJSON.errors)
                    });
                } else {
                    toastError("Terjadi kesalahan: " + (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : xhr.statusText));
                    console.error("AJAX Error:", xhr);
                }
            }
        });
    });


    // ============================
    // EDIT (Ambil data)
    // ============================
    $(document).on('click','.edit',function(){
        let id = $(this).data('id');

        $('.modal-title').text('Edit Berita');

        $.get("/backend/berita/" + id, function (res) {
           // alert(res.judul);
            // Isi nilai-nilai form
            $('#id').val(res.id);
            $('#kategori_id').val(res.kategori_id);
            $('#judul').val(res.judul);
            $('#konten').val(res.konten); 
            $('#status_publish').val(res.status_publish);

            // Periksa dan tampilkan gambar
            if(res.gambar){
                // Pastikan path ke gambar benar
                $('#preview').html(`<img src="/storage/berita/${res.gambar}" width="120" class="rounded-lg shadow-sm">`);
            } else {
                $('#preview').html('Tidak ada gambar');
            }

            // Tampilkan modal setelah data dimuat
            $('#modalBerita').modal('show');
        })
        .fail(function(xhr){
            toastError("Gagal mengambil data berita. Pastikan data ada.");
            console.error("AJAX Gagal saat mengambil data Berita:", xhr);
        });
    });


    // ============================
    // DELETE
    // ============================
    $(document).on('click','.delete',function(){
        
        let id = $(this).data('id');

        Swal.fire({
            title: 'Hapus Berita?',
            text: 'Data berita ini akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/backend/berita/" + id,
                    method: "POST", // Menggunakan POST untuk method spoofing
                    data: { _method: "DELETE", _token: "{{ csrf_token() }}" },
        
                    success: function () {
                        table.ajax.reload();
                        toastSuccess("Berita berhasil dihapus");
                    },
                    error: function (xhr) {
                        toastError("Gagal menghapus berita: " + (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : xhr.statusText));
                    }
                });
            }
        });
    });

});
</script>
@endpush
@endsection