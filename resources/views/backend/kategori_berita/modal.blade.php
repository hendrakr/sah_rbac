<!-- ADD -->
<div class="modal fade" id="addModal">
  <div class="modal-dialog">
    <form id="addForm" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Kategori</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-danger d-none error-area"></div>

        <div class="mb-3">
          <label>Nama</label>
          <input name="name" class="form-control" />
        </div>

        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> <i class="mdi mdi-close"></i>
                    Tutup
                </button>

                <button type="submit" class="btn btn-success"><i class="mdi mdi-content-save"></i>
                    Simpan
                </button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT -->
<div class="modal fade" id="editModal">
  <div class="modal-dialog">
    <form id="editForm" class="modal-content">
      @csrf
      @method('PUT')
      <input type="hidden" id="edit_id" name="id" />
      <div class="modal-header">
        <h5 class="modal-title">Edit Kategori</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-danger d-none error-area"></div>

        <div class="mb-3">
          <label>Nama</label>
          <input id="edit_name" name="name" class="form-control" />
        </div>

        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea id="edit_description" name="description" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close"></i>
        Tutup
    </button>

    <button type="submit" class="btn btn-warning"><i class="mdi mdi-content-save"></i>
        Update
    </button>
</div>
    </form>
  </div>
</div>
