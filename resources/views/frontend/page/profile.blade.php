@extends('frontend.page.auth.main')

@section('content')
    <div class="container-fluid py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 600px;">
            <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Profil Pasien</h5>
            <h1 class="display-4">Kelola Data Kamu</h1>
        </div>
        <div class="container">

            <form id="profilForm" action="{{ route('profile-pasien.update') }}" method="POST" class="p-4"
                enctype="multipart/form-data" novalidate>
                @csrf
                <div class="row justify-content-center align-items-start p-4">
                    <div class="col-md-4 text-center mb-3">
                        @if ($user->img_user)
                            <img src="{{ Storage::url($user->img_user) }}" alt="Gambar Profil"
                                class="img-fluid rounded-circle shadow" style="width: 200px; height: 200px;"
                                id="profileImage">
                        @else
                            <img src="fe-assets/image/team-3.jpg" alt="Gambar Profil"
                                class="img-fluid rounded-circle shadow" style="width: 200px; height: 200px;"
                                id="profileImage">
                        @endif

                        <h5 class="mt-3">{{ $pasien->nama_pasien ?? 'Nama Pasien' }}</h5>

                        <div class="mt-3">
                            <label for="profile_photo" class="btn btn-secondary">
                                <i class="fas fa-upload"></i> Ganti Profil
                            </label>
                            <input type="file" id="profile_photo" name="profile_photo" accept="image/*"
                                style="display: none;">
                            @error('profile_photo')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-8 card shadow-sm" style="background-color: #f8f9fa;">
                        <div class="p-4">
                            <!-- Nama Pasien -->
                            <div class="mb-4">
                                <label for="nama_pasien" class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-user"></i> Nama Pasien<span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama_pasien" id="nama_pasien"
                                    class="form-control @error('nama_pasien') is-invalid @enderror"
                                    placeholder="Masukkan nama lengkap"
                                    value="{{ old('nama_pasien', $pasien->nama_pasien ?? '') }}" required>
                                @error('nama_pasien')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tanggal Lahir -->
                            <div class="mb-4">
                                <label for="tanggal_lahir" class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-calendar-alt"></i> Tanggal Lahir<span class="text-danger">*</span>
                                </label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                    class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                    value="{{ old('tanggal_lahir', $pasien->tanggal_lahir ?? '') }}" required>
                                @error('tanggal_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-venus-mars"></i> Jenis Kelamin<span class="text-danger">*</span>
                                </label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror"
                                            type="radio" name="jenis_kelamin" id="pria" value="L"
                                            {{ old('jenis_kelamin', $pasien->jenis_kelamin ?? '') == 'L' ? 'checked' : '' }}
                                            required>
                                        <label class="form-check-label" for="L">Pria</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('jenis_kelamin') is-invalid @enderror"
                                            type="radio" name="jenis_kelamin" id="wanita" value="Wanita"
                                            {{ old('jenis_kelamin', $pasien->jenis_kelamin ?? '') == 'Wanita' ? 'checked' : '' }}
                                            required>
                                        <label class="form-check-label" for="wanita">Wanita</label>
                                    </div>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- NIK -->
                            <div class="mb-4">
                                <label for="nik" class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-id-card"></i> NIK<span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nik" id="nik"
                                    class="form-control @error('nik') is-invalid @enderror" placeholder="Masukkan NIK"
                                    value="{{ old('nik', $pasien->nik ?? '') }}" required>
                                @error('nik')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- No HP -->
                            <div class="mb-4">
                                <label for="no_hp" class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-phone"></i> No HP<span class="text-danger">*</span>
                                </label>
                                <input type="text" name="no_hp" id="no_hp"
                                    class="form-control @error('no_hp') is-invalid @enderror"
                                    placeholder="Masukkan nomor handphone"
                                    value="{{ old('no_hp', $pasien->no_hp ?? '') }}" required>
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Alamat -->
                            <div class="mb-4">
                                <label for="alamat" class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-map-marker-alt"></i> Alamat<span class="text-danger">*</span>
                                </label>
                                <textarea name="alamat" id="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror"
                                    placeholder="Masukkan alamat lengkap" required>{{ old('alamat', $pasien->alamat ?? '') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email_pasien" class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-envelope"></i> Email Pasien<span class="text-danger">*</span>
                                </label>
                                <input type="email_pasien" name="email_pasien" id="email_pasien"
                                    class="form-control @error('email_pasien') is-invalid @enderror"
                                    placeholder="Masukkan email_pasien"
                                    value="{{ old('email_pasien', $pasien->email_pasien ?? '') }}" required>
                                @error('email_pasien')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Username -->
                            <div class="mb-4">
                                <label for="username" class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-user-circle"></i> Username<span class="text-danger">*</span>
                                </label>
                                <input type="text" name="username" id="username"
                                    class="form-control @error('username') is-invalid @enderror"
                                    placeholder="Masukkan username" value="{{ old('username', $user->username ?? '') }}"
                                    required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-lock"></i> Password<span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-bold text-gray-700">
                                    <i class="fas fa-lock"></i> Konfirmasi Password<span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" placeholder="Konfirmasi password">
                            </div>

                            <!-- Tombol Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary"
                                    style="background-color: #13C5DD !important;">
                                    <span class="indicator-label">Simpan Perubahan</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#profilForm').on('submit', function(e) {
                e.preventDefault();

                // Clear previous validation errors
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                // Show loading spinner
                $('#loadingSpinner').show();
                $('#submitBtn').prop('disabled', true);

                // Form data
                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('profile-pasien.update') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Hide loading spinner
                        $('#loadingSpinner').hide();
                        $('#submitBtn').prop('disabled', false);

                        // SweetAlert success
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Profil berhasil diperbarui!',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    },
                    error: function(xhr) {
                        // Hide loading spinner
                        $('#loadingSpinner').hide();
                        $('#submitBtn').prop('disabled', false);

                        // SweetAlert error
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Terjadi kesalahan, silakan coba lagi.',
                            showConfirmButton: true
                        });

                        // Show validation errors (if any)
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            for (let key in errors) {
                                $('#' + key).addClass('is-invalid');
                                $('#' + key).after('<div class="invalid-feedback">' + errors[
                                    key][0] + '</div>');
                            }
                        }
                    }
                });
            });

            // Preview uploaded image
            $('#profile_photo').on('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        $('#profileImage').attr('src', e.target.result);
                    }

                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
@endsection
