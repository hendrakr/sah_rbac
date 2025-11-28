<!-- ==========================
     MODAL TAMBAH JDIH
========================== -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-lg">
        <form id="addForm" class="modal-content" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk Hukum</h5>
                <button class="btn-close" data-bs-dismiss="modal" type="button" ></button>
            </div>

            <div class="modal-body">
                <div class="alert alert-danger d-none error-area"></div>

                <div class="mb-3">
                    <label>Jenis Produk Hukum</label>
                    <input name="jenis_produk_hukum" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Nomor Peraturan</label>
                    <input name="nomor_peraturan" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Tahun</label>
                    <input type="number" name="tahun" class="form-control" min="1900" max="2100">
                </div>

                <div class="mb-3">
                    <label>Tentang</label>
                    <input name="tentang" class="form-control">
                </div>

                <div class="mb-3">
                    <label>File PDF</label>
                    <input type="file" name="file" class="form-control">
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close"></i> Tutup
                </button>
                <button type="submit" class="btn btn-success">
                    <i class="mdi mdi-content-save"></i> Simpan
                </button>
            </div>

        </form>
    </div>
</div>

<!-- ==========================
     MODAL EDIT JDIH
========================== -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog modal-lg">
        <form id="editForm" class="modal-content" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" id="edit_id" name="id">

            <div class="modal-header">
                <h5 class="modal-title">Edit Produk Hukum</h5>
                <button class="btn-close" data-bs-dismiss="modal" type="button" ></button>
            </div>

            <div class="modal-body">
                <div class="alert alert-danger d-none error-area"></div>

                <div class="mb-3">
                    <label>Jenis Produk Hukum</label>
                    <input id="edit_jenis_produk_hukum" name="jenis_produk_hukum" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Nomor Peraturan</label>
                    <input id="edit_nomor_peraturan" name="nomor_peraturan" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Tahun</label>
                    <input id="edit_tahun" type="number" name="tahun" class="form-control" min="1900" max="2100">
                </div>

                <div class="mb-3">
                    <label>Tentang</label>
                    <input id="edit_tentang" name="tentang" class="form-control">
                </div>

                <div class="mb-3">
                    <label>File PDF (jika ingin mengganti)</label>
                    <input type="file" name="file" class="form-control">
                    <div class="mt-2">
                        <a id="edit_file_preview" href="#" target="_blank" class="d-none btn btn-info btn-sm">
                            <i class="mdi mdi-file-pdf"></i> Lihat File
                        </a>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close"></i> Tutup
                </button>
                <button type="submit" class="btn btn-warning">
                    <i class="mdi mdi-content-save"></i> Update
                </button>
            </div>

        </form>
    </div>
</div>
