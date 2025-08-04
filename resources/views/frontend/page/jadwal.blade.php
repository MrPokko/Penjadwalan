@extends('frontend.page.auth.main')

@section('content')
    <div class="container-fluid py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 600px;">
            <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Atur Jadwal Temu</h5>
            <h1 class="display-4">Buat Jadwal Temu dengan Dokter</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        {{-- Ganti form action="" jadi kosong, karena akan submit via AJAX --}}
                        <form id="jadwalForm" method="POST" novalidate>
                            @csrf
                            <div class="mb-4">
                                <label for="kategori_dokter" class="form-label fw-bold text-gray-700">
                                    Kategori Dokter<span class="text-danger">*</span>
                                </label>
                                <select name="id_kategori_dokter" id="kategori_dokter"
                                    class="form-control selectpicker @error('kategori_dokter') is-invalid @enderror"
                                    data-live-search="true">
                                    <option value="" selected disabled>Pilih Kategori Dokter</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="jadwal_dokter" class="form-label fw-bold text-gray-700">
                                    Jadwal Dokter<span class="text-danger">*</span>
                                </label>
                                <select name="id_jadwal_dokter" id="jadwal_dokter"
                                    class="form-control selectpicker @error('jadwal_dokter') is-invalid @enderror"
                                    data-live-search="true" disabled>
                                    <option value="" selected disabled>Pilih Jadwal Dokter</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="tanggal" class="form-label fw-bold text-gray-700">
                                    Tanggal Temu<span class="text-danger">*</span>
                                </label>
                                <input type="date" name="tanggal" id="tanggal"
                                    class="form-control @error('tanggal') is-invalid @enderror"
                                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                    max="{{ date('Y-m-d', strtotime('+1 week')) }}">
                            </div>

                            <div class="mb-4">
                                <label for="keterangan" class="form-label fw-bold text-gray-700">Keterangan</label>
                                <textarea name="keterangan" id="keterangan" rows="4"
                                    class="form-control bg-transparent @error('keterangan') is-invalid @enderror"
                                    placeholder="Masukkan keterangan tambahan jika diperlukan">{{ old('keterangan') }}</textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary"
                                    style="background-color: #13C5DD !important;">
                                    <span class="indicator-label">Buat Jadwal</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- jQuery + SweetAlert (dan Bootstrap Select jika belum di-load di layout utama) --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- Bootstrap Select (jika diperlukan) --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/css/bootstrap-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/js/bootstrap-select.min.js"></script>

    <script>
        $(document).ready(function() {
            // Contoh Inisialisasi awal .selectpicker
            $('#kategori_dokter').selectpicker();
            $('#jadwal_dokter').selectpicker();

            // Load data kategori dokter
            const kategoriDokterSelect = $('#kategori_dokter');
            $.ajax({
                url: `/get-data-kategori-dokter`,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    let options = '<option value="" selected disabled>Pilih Kategori Dokter</option>';
                    data.forEach(function(option) {
                        options +=
                            `<option value="${option.id}">${option.kategori_dokter}</option>`;
                    });
                    kategoriDokterSelect.html(options);
                    kategoriDokterSelect.selectpicker('refresh');
                },
                error: function() {
                    kategoriDokterSelect.html(
                        '<option value="" selected disabled>Tidak ada kategori tersedia</option>'
                    );
                    kategoriDokterSelect.selectpicker('refresh');
                }
            });

            // Saat kategori dokter berubah
            $('#kategori_dokter').on('changed.bs.select', function() {
                const selectedKategori = $(this).val();
                const jadwalDokterSelect = $('#jadwal_dokter');

                if (selectedKategori) {
                    jadwalDokterSelect.prop('disabled', false);
                    jadwalDokterSelect.html('<option value="" selected disabled>Memuat jadwal...</option>');
                    jadwalDokterSelect.selectpicker('refresh');

                    $.ajax({
                        url: `/get-data-dokter-filter/${selectedKategori}`,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            let options =
                                '<option value="" selected disabled>Pilih Jadwal Dokter</option>';
                            data.forEach(function(option) {
                                options += `
                                    <option value="${option.id_jadwal_dokter}">
                                        ${option.nama_dokter} - ${option.jam_awal} - ${option.jam_akhir}
                                    </option>
                                `;
                            });
                            jadwalDokterSelect.html(options);
                            jadwalDokterSelect.selectpicker('refresh');
                        },
                        error: function() {
                            jadwalDokterSelect.html(
                                '<option value="" selected disabled>Tidak ada jadwal tersedia</option>'
                            );
                            jadwalDokterSelect.selectpicker('refresh');
                        }
                    });
                } else {
                    jadwalDokterSelect.prop('disabled', true);
                    jadwalDokterSelect.html(
                        '<option value="" selected disabled>Pilih Jadwal Dokter</option>');
                    jadwalDokterSelect.selectpicker('refresh');
                }
            });

            // Handle submit form
            $('#jadwalForm').on('submit', function(e) {
                e.preventDefault(); // Mencegah submit langsung

                // Bersihkan error sebelumnya
                clearErrorFeedback();

                // Tampilkan konfirmasi
                Swal.fire({
                    title: 'Konfirmasi',
                    text: "Anda yakin ingin membuat janji temu ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Buat!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Lakukan AJAX POST
                        $.ajax({
                            url: `{{ route('store.janji-temu') }}`,
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                _token: `{{ csrf_token() }}`,
                                id_kategori_dokter: $('#kategori_dokter').val(),
                                id_jadwal_dokter: $('#jadwal_dokter').val(),
                                tanggal: $('#tanggal').val(),
                                keterangan: $('#keterangan').val()
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: response.message
                                    }).then(() => {
                                        window.location.href = "/history";
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: response.message
                                    });
                                }
                            },
                            error: function(xhr) {
                                // Jika validasi gagal (Laravel -> status 422)
                                if (xhr.status === 422) {
                                    let errors = xhr.responseJSON.errors;
                                    showValidationErrors(errors);
                                } else {
                                    // Error lain (misal 500)
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Terjadi Kesalahan',
                                        text: 'Silakan coba lagi'
                                    });
                                }
                            }
                        });
                    }
                });
            });

            // Fungsi menampilkan error validasi di bawah input
            function showValidationErrors(errors) {
                // errors contohnya: { "tanggal": ["The tanggal field is required."] }
                for (const fieldName in errors) {
                    if (Object.hasOwnProperty.call(errors, fieldName)) {
                        // Pesan error pertama
                        const errorMsg = errors[fieldName][0];

                        // Temukan field input
                        const inputField = $(`[name="${fieldName}"]`);
                        inputField.addClass('is-invalid');

                        // Jika belum ada .invalid-feedback, buat baru
                        if (inputField.next('.invalid-feedback').length === 0) {
                            inputField.after(`<div class="invalid-feedback">${errorMsg}</div>`);
                        }
                    }
                }
            }

            // Fungsi membersihkan error sebelumnya
            function clearErrorFeedback() {
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();
            }
        });
    </script>
@endsection
