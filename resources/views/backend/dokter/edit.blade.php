<div class="modal fade" id="kt_modal_edit_dokter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" id="close_modal_edit_button" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="kt_modal_edit_dokter_form" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_id_dokter" name="id_dokter">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_dokter" class="form-label required">Nama Dokter</label>
                                <input type="text" class="form-control" id="edit_nama_dokter" name="nama_dokter"
                                    placeholder="Masukkan nama dokter">
                                @error('nama_dokter')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_kategori_dokter" class="form-label required">Kategori Dokter</label>
                                <select class="form-select" data-control="select2"
                                    data-placeholder="Pilih Kategori Dokter" data-hide-search="false"
                                    id="edit_id_kategori_dokter_edit_dokter" name="id_kategori_dokter"
                                    data-dropdown-parent="#kt_modal_edit_dokter_form" data-allow-clear="true">
                                </select>
                                @error('id_kategori_dokter')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_user" class="form-label">User</label>
                                <select class="form-select" data-control="select2" data-placeholder="Pilih User"
                                    data-hide-search="false" id="edit_id_user" name="id_user"
                                    data-dropdown-parent="#kt_modal_edit_dokter_form" data-allow-clear="true">
                                </select>
                                @error('id_user')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label required">Deskripsi</label>
                                <textarea class="form-control" aria-label="With textarea" name="deskripsi" id="edit_deskripsi" cols="30"
                                    rows="10" placeholder="Masukkan deskripsi"></textarea>
                                @error('deskripsi')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary mt-3">Save</button>
                        <button type="button" class="btn btn-secondary mt-3" id="cancel_edit_button">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
