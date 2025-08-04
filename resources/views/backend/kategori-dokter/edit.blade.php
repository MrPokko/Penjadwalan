<div class="modal fade" id="kt_modal_edit_kategori_dokter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-l">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Kategori Dokter</h5>
                <button type="button" class="btn-close" id="close_modal_edit_button" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="kt_modal_edit_kategori_dokter_form" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_id_kategori_dokter" name="id_kategori_dokter">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="kategori_dokter" class="form-label">Nama Kategori Dokter</label>
                                <input type="text" class="form-control" id="edit_kategori_dokter"
                                    name="kategori_dokter" placeholder="Masukkan nama pasien">
                                @error('kategori_dokter')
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
