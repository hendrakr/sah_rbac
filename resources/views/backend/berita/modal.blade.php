<!-- ==========================
     MODAL TAMBAH BERITA
========================== -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-lg">
        <form id="addForm" class="modal-content" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Berita</h5>
                <button class="btn-close" data-bs-dismiss="modal" type="button" ></button>
            </div>

            <div class="modal-body">
                <div class="alert alert-danger d-none error-area"></div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control">
                        <option value="">-- pilih kategori --</option>
                        @foreach($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Judul</label>
                    <input name="judul" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Gambar</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Konten</label>
                    <textarea name="konten" class="form-control" rows="5"></textarea>
                </div>

                <div class="mb-3">
                    <label>Status Publish</label>
                    <select name="status_publish" class="form-control">
                        <option value="draft">Draft</option>
                        <option value="publish">Publish</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Status Headline</label>
                    <select name="status_headline" class="form-control">
                        <option value="tidak">Tidak</option>
                        <option value="ya">Ya</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close"></i> Tutup
                </button>
                <button type="submit"  class="btn btn-success" type="submit">
                    <i class="mdi mdi-content-save"></i> Simpan
                </button>
            </div>

        </form>
    </div>
</div>

<!-- ==========================
     MODAL EDIT BERITA
========================== -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog modal-lg">
        <form id="editForm" class="modal-content" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" id="edit_id" name="id">

            <div class="modal-header">
                <h5 class="modal-title">Edit Berita</h5>
                <button class="btn-close" data-bs-dismiss="modal" type="button" ></button>
            </div>

            <div class="modal-body">
                <div class="alert alert-danger d-none error-area"></div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <select id="edit_kategori_id" name="kategori_id" class="form-control">
                        <option value="">-- pilih kategori --</option>
                        @foreach($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Judul</label>
                    <input id="edit_judul" name="judul" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Gambar (jika ingin mengganti)</label>
                    <input type="file" name="gambar" class="form-control">
                    <div class="mt-2">
                        <img id="edit_gambar_preview" src="" width="120" class="border d-none">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Konten</label>
                    <textarea id="edit_konten" name="konten" class="form-control" rows="5"></textarea>
                </div>

                <div class="mb-3">
                    <label>Status Publish</label>
                    <select id="edit_status_publish" name="status_publish" class="form-control">
                        <option value="draft">Draft</option>
                        <option value="publish">Publish</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Status Headline</label>
                    <select id="edit_status_headline" name="status_headline" class="form-control">
                        <option value="tidak">Tidak</option>
                        <option value="ya">Ya</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close"></i> Tutup
                </button>
                <button type="submit"  class="btn btn-warning" type="submit">
                    <i class="mdi mdi-content-save"></i> Update
                </button>
            </div>

        </form>
    </div>
</div>
