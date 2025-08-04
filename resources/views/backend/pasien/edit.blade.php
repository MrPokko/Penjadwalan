<div class="modal fade" id="kt_modal_edit_pasien" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Pasien</h5>
                <button type="button" class="btn-close" id="close_modal_edit_button" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="kt_modal_edit_pasien_form" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_id_pasien" name="id_pasien">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_pasien" class="form-label required">Nama Pasien</label>
                                <input type="text" class="form-control" id="edit_nama_pasien" name="nama_pasien"
                                    placeholder="Masukkan nama pasien">
                                @error('nama_pasien')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nik" class="form-label required">NIK</label>
                                <input type="text" class="form-control" id="edit_nik" name="nik"
                                    placeholder="Masukkan nik">
                                @error('nik')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label required">Tanggal
                                    Lahir</label>
                                <input class="form-control" id="edit_tanggal_lahir" name="tanggal_lahir">
                                @error('tanggal_lahir')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label required">Jenis Kelamin</label>
                                <select class="form-select" id="edit_jenis_kelamin" name="jenis_kelamin"
                                    data-control="select2" data-placeholder="Pilih Jenis Kelamin"
                                    data-hide-search="true">
                                    <option value="L">Laki-Laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_hp" class="form-label required">No HP</label>
                                <input type="text" class="form-control" id="edit_no_hp" name="no_hp"
                                    placeholder="Masukkan nomer handphone">
                                @error('no_hp')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alamat" class="form-label required">Alamat</label>
                                <input type="text" class="form-control" id="edit_alamat" name="alamat"
                                    placeholder="Masukkan alamat">
                                @error('alamat')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email_pasien" class="form-label required">Email Pasien</label>
                                <input type="email" class="form-control" id="edit_email_pasien" name="email_pasien"
                                    placeholder="Masukkan email pasien">
                                @error('email_pasien')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="id_user" class="form-label">Pengguna</label>
                                <select class="form-select" data-control="select2" data-placeholder="Pilih Pengguna"
                                    data-hide-search="false" id="edit_user" name="id_user"
                                    data-dropdown-parent="#kt_modal_edit_pasien_form" data-allow-clear="true">
                                </select>
                                @error('id_user')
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
