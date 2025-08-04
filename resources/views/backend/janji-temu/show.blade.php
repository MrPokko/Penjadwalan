<div class="modal fade" id="kt_modal_show_janji_temu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-l">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Janji Temu</h5>
                <button type="button" class="btn-close" id="close_modal_show_button" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="kt_modal_show_janji_temu_form" method="" action="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="show_id_janji_temu" name="id_janji_temu">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_pasien" class="form-label">Nama Pasien</label>
                                <input type="text" class="form-control" id="show_nama_pasien" name="nama_pasien" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="text" class="form-control" id="show_tanggal" name="tanggal" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_dokter" class="form-label">Nama Dokter</label>
                                <input type="text" class="form-control" id="show_nama_dokter" name="nama_dokter" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_ruangan" class="form-label">Ruangan</label>
                                <input type="text" class="form-control" id="show_nama_ruangan" name="nama_ruangan" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_awal" class="form-label">Jam Awal</label>
                                <div class="input-group" id="jam_awal" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="text" class="form-control" id="show_jam_awal" name="jam_awal" readonly placeholder="Masukkan jam awal" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_akhir" class="form-label">Jam Akhir</label>
                                <div class="input-group" id="jam_akhir" data-td-target-input="nearest" data-td-target-toggle="nearest">
                                    <input type="text" class="form-control" id="show_jam_akhir" name="jam_akhir" readonly placeholder="Masukkan jam akhir" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status_verif" class="form-label">Status Verifikasi</label>
                                <input type="text" class="form-control" id="show_status_verif" name="status_verif" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <input type="text" class="form-control" id="show_keterangan" name="keterangan" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary mt-3" id="close_show_button">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
