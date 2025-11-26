<!-- ADD PERMISSION -->
<div class="modal fade" id="addPermModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addPermForm">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Permission</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="alert alert-danger d-none error-area"></div>

          <div class="mb-3">
            <label>Permission Name</label>
            <input name="name" class="form-control" placeholder="misal: user.view" />
            <small class="text-muted">Gunakan format kategori.nama (contoh: user.create)</small>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- EDIT PERMISSION -->
<div class="modal fade" id="editPermModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editPermForm">
        @csrf @method('PUT')
        <input type="hidden" id="edit_perm_id" name="id"/>
        <div class="modal-header">
          <h5 class="modal-title">Edit Permission</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="alert alert-danger d-none error-area"></div>
          <div class="mb-3">
            <label>Permission Name</label>
            <input id="edit_perm_name" name="name" class="form-control" />
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
