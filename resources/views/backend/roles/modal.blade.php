<!-- ADD ROLE -->
<div class="modal fade" id="addRoleModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="addRoleForm">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Role</h5>
          <button type="button"  class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="alert alert-danger d-none error-area"></div>

          <div class="mb-3">
            <label>Nama Role</label>
            <input name="name" class="form-control" />
          </div>

          <div class="mb-3">
            <label class="d-block">Pilih Permission</label>

            @foreach($permissions as $group => $perms)
              <div class="card mb-2">
                <div class="card-body">
                  <strong>{{ $group }}</strong>
                  <div class="mt-2">
                    @foreach($perms as $p)
                      <label class="me-3">
                        <input type="checkbox" name="permissions[]" value="{{ $p->name }}">
                        {{ $p->name }}
                      </label>
                    @endforeach
                  </div>
                </div>
              </div>
            @endforeach

          </div>

        </div>
        <div class="modal-footer">
          <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                  <i class="mdi mdi-close"></i>  Tutup
                </button>

                <button type="submit" class="btn btn-success">
                   <i class="mdi mdi-content-save"></i> Simpan
                </button>
            </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- EDIT ROLE -->
<div class="modal fade" id="editRoleModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="editRoleForm">
        @csrf
        @method('PUT')
        <input type="hidden" id="edit_role_id" name="id" />
        <div class="modal-header">
          <h5 class="modal-title">Edit Role</h5>
          <button type="button"  class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="alert alert-danger d-none error-area"></div>
          <div class="mb-3">
            <label>Nama Role</label>
            <input id="edit_role_name" name="name" class="form-control" />
          </div>

          <div class="mb-3">
            <label class="d-block">Pilih Permission</label>

            @foreach($permissions as $group => $perms)
              <div class="card mb-2">
                <div class="card-body">
                  <strong>{{ $group }}</strong>
                  <div class="mt-2">
                    @foreach($perms as $p)
                      <label class="me-3">
                        <input type="checkbox" class="perm_checkbox" name="permissions[]" value="{{ $p->name }}">
                        {{ $p->name }}
                      </label>
                    @endforeach
                  </div>
                </div>
              </div>
            @endforeach

          </div>

        </div>
        <div class="modal-footer">
          <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
     <i class="mdi mdi-close"></i>   Tutup
    </button>

    <button type="submit" class="btn btn-warning">
       <i class="mdi mdi-content-save"></i> Update
    </button>
</div>

        </div>
      </form>
    </div>
  </div>
</div>
