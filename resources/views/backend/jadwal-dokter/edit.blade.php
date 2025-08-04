<div class="modal fade" id="kt_modal_edit_jadwal_dokter" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-l">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Jadwal Dokter</h5>
                <button type="button" class="btn-close" id="close_modal_edit_button" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="kt_modal_edit_jadwal_dokter_form" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_id_jadwal_dokter" name="id_jadwal_dokter">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_awal" class="form-label">Jam Awal</label>
                                <div class="input-group" id="edit_jam_awal" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="text" class="form-control" id="edit_jam_awal_input" name="jam_awal" placeholder="Masukkan jam awal" />
                                    <div class="input-group-text" data-td-toggle="datetimepicker">
                                        <i class="ki-duotone ki-time fs-2"><span class="path1"></span><span class="path2"></span></i>
                                    </div>
                                </div>
                                @error('jam_awal')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_akhir" class="form-label">Jam Akhir</label>
                                <div class="input-group" id="edit_jam_akhir" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="text" class="form-control" id="edit_jam_akhir_input" name="jam_akhir" placeholder="Masukkan jam akhir" />
                                    <div class="input-group-text" data-td-toggle="datetimepicker">
                                        <i class="ki-duotone ki-time fs-2"><span class="path1"></span><span class="path2"></span></i>
                                    </div>
                                </div>
                                @error('jam_akhir')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="maksimal_pasien" class="form-label required">Maksimal Pasien</label>
                                <input type="number" class="form-control" id="edit_maksimal_pasien"
                                    name="maksimal_pasien" placeholder="Masukkan jumlah maksimal pasien">
                                @error('maksimal_pasien')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label required">Status Jadwal</label>
                                <select class="form-select" id="edit_status" name="status" data-control="select2"
                                    data-placeholder="Pilih Status" data-hide-search="true">
                                    <option></option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                                @error('status')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="id_ruangan" class="form-label">Ruangan</label>
                                <select class="form-select" data-control="select2" data-placeholder="Pilih Ruangan"
                                    data-hide-search="false" id="edit_id_ruangan" name="id_ruangan"
                                    data-dropdown-parent="#kt_modal_edit_jadwal_dokter_form" data-allow-clear="true">
                                </select>
                                @error('id_ruangan')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                        <button type="button" class="btn btn-secondary mt-3" id="cancel_edit_button">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
