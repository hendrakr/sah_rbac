<!-- ADD USER -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="addUserForm" class="modal-content">
@csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="alert alert-danger d-none error-area"></div>

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Pilih Role</label><br>
                    @foreach($roles as $r)
                        <label class="me-3">
                            <input type="checkbox" class="role_checkbox" name="roles[]" value="{{ $r->name }}">
                            {{ $r->name }}
                        </label>
                    @endforeach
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


<!-- EDIT USER -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editUserForm" class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Pengguna</h5>
                <button type="button"  class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="alert alert-danger d-none error-area"></div>

                <input type="hidden" id="edit_id" name="id">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" id="edit_name" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" id="edit_email" name="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Pilih Role</label><br>
                    @foreach($roles as $r)
                        <label class="me-3">
                            <input type="checkbox" class="role_checkbox" name="roles[]" value="{{ $r->name }}">
                            {{ $r->name }}
                        </label>
                    @endforeach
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
