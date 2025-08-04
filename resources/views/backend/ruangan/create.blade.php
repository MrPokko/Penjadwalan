<div class="modal fade" id="kt_modal_add_ruangan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-l">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Ruangan</h5>
                <button type="button" class="btn-close" id="close_modal_button" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="kt_modal_add_ruangan_form" method="POST" action="">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_ruangan" class="form-label required">Nama Ruangan</label>
                                <input type="text" class="form-control" id="nama_ruangan" name="nama_ruangan"
                                    placeholder="Masukkan nama ruangan">
                                @error('nama_ruangan')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_dokter" class="form-label required">Pilih Dokter</label>
                                <select class="form-select" data-control="select2" data-placeholder="Pilih Dokter"
                                    data-hide-search="false" id="id_dokter_create_ruangan" name="id_dokter"
                                    data-dropdown-parent="#kt_modal_add_ruangan_form" data-allow-clear="true">
                                </select>
                                @error('id_dokter')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary mt-3 me-3">
                            Save
                        </button>
                        <button type="button" class="btn btn-secondary mt-3" id="cancel_button">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
