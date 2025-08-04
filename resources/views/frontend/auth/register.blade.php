@extends('backend.parts.auth.master')
@section('content')
    <div class="d-flex flex-column flex-column-fluid flex-lg-row min-vh-100">
        <div class="d-flex flex-center w-lg-55 pt-0 px-0">
            <div class="d-flex flex-center flex-lg-start flex-row bg-light w-100 h-100">
                <div class="d-flex flex-center flex-lg-start flex-row bg-light position-relative w-100 h-100">
                    <div class="d-flex flex-center flex-lg-start flex-row bg-light position-relative w-100 h-100">
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                            <div class="position-absolute text-center text-black d-none d-md-block"
                                style="z-index: 10; top: 65%;">
                                <h1 class="fw-bold mb-0"
                                    style="font-size: 3rem; font-family: 'Poppins', sans-serif; color: #333;">
                                    Selamat Datang
                                </h1>
                                <h1 class="m-0 text-uppercase"
                                    style="font-size: 4rem; font-family: 'Montserrat', sans-serif; color: #13C5DD">
                                    <i class="fa fa-clinic-medical me-2"
                                        style="font-size: inherit; color: inherit;"></i>SIMA
                                </h1>
                                <h2 class="fw-semibold"
                                    style="font-size: 2rem; font-family: 'Roboto', sans-serif; color: #555;">
                                    SIMA: Sahabat Anda untuk layanan kesehatan modern.
                                </h2>
                            </div>
                            <img alt="Logo" class="img-fluid w-100 h-100 object-fit-cover d-none d-md-block"
                                src="{{ asset('fe-assets/image/fix_log.png') }}" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Kolom Kanan (Registrasi) -->
        <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-0">
            <div class="bg-body d-flex flex-column align-items-stretch flex-center rounded-4 w-md-600px p-10 h-100">
                <div class="d-flex flex-center flex-column flex-column-fluid px-lg-10">
                    <form class="form w-100" novalidate="novalidate" id="kt_sign_up_form" method="POST" action="">
                        @csrf
                        <input type="hidden" id="role" name="role" value="2" />
                        <div class="text-center mb-11">
                            <div class="d-block d-md-none d-flex align-items-center justify-content-center mb-4">
                                <i class="fa fa-clinic-medical" style="font-size: 3rem; color: #13C5DD"></i>
                                <h1 class="m-0 text-uppercase"
                                    style="font-size: 3rem; font-family: 'Montserrat', sans-serif; color: #13C5DD">
                                    SIMA
                                </h1>
                            </div>
                            <h1 class="text-gray-900 fw-bolder mb-3" style="font-size: 2rem;">Buat Akun</h1>
                            <span class="w-auto text-gray-500 fw-semibold fs-7">Isi data Anda di bawah untuk membuat akun
                                dan mulai akses ke semua layanan kami.</span>
                        </div>
                        <ul class="nav nav-tabs" id="tabNav" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="tab1-tab" href="#tab1" role="tab" aria-controls="tab1"
                                    aria-selected="true">
                                    <span class="visually-hidden">Data Pribadi</span>
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link disabled" id="tab2-tab" href="#tab2" role="tab"
                                    aria-controls="tab2" aria-selected="false" tabindex="-1" aria-disabled="true">
                                    <span class="visually-hidden">Kontak</span>
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link disabled" id="tab3-tab" href="#tab3" role="tab"
                                    aria-controls="tab3" aria-selected="false" tabindex="-1" aria-disabled="true">
                                    <span class="visually-hidden">Akun</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content mt-3" id="tabContent">
                            <div class="tab-pane fade show active" id="tab1" role="tabpanel"
                                aria-labelledby="tab1-tab">
                                <div class="fv-row mb-8">
                                    <label for="name" class="form-label fw-bold text-gray-700">Nama Pasien<span
                                            class="text-danger">*</span></label>
                                    <input type="text" placeholder="Masukkan Nama pasien" id="name" name="name"
                                        autocomplete="off"
                                        class="form-control bg-transparent @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" oninput="validateName(this)" required />
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="fv-row mb-8">
                                    <label for="nik" class="form-label fw-bold text-gray-700">NIK<span
                                            class="text-danger">*</span></label>
                                    <input type="text" placeholder="Masukkan NIK" id="nik" name="nik"
                                        autocomplete="off"
                                        class="form-control bg-transparent @error('nik') is-invalid @enderror"
                                        value="{{ old('nik') }}" maxlength="16" oninput="validateNIK(this)"
                                        pattern="\d*" required />
                                    <div class="invalid-feedback" id="nik-error"></div>
                                    @error('nik')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="fv-row mb-8">
                                    <label for="tanggal_lahir" class="form-label fw-bold text-gray-700">Tanggal Lahir<span
                                            class="text-danger">*</span></label>
                                    <input type="date" placeholder="Tanggal Lahir" name="tanggal_lahir"
                                        class="form-control bg-transparent @error('tanggal_lahir') is-invalid @enderror"
                                        value="{{ old('tanggal_lahir') }}" id="tanggal_lahir" required />
                                    @error('dob')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="fv-row mb-8">
                                    <label for="jenis_kelamin" class="form-label fw-bold text-gray-700">Jenis Kelamin<span
                                            class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" id="jenis_kelamin"
                                        data-placeholder="Pilih Jenis Kelamin" data-control="select2"
                                        class="form-select bg-transparent @error('jenis_kelamin') is-invalid @enderror"
                                        data-hide-search="true">
                                        <option value="" disabled selected>Pilih jenis kelamin</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                                            Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                                            Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="d-grid mb-10">
                                    <button type="button" class="btn btn-primary"
                                        style="background-color: #13C5DD !important;" id="nextButton1">Next</button>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2-tab">
                                <div class="fv-row mb-8">
                                    <label for="alamat" class="form-label fw-bold text-gray-700">Alamat<span
                                            class="text-danger">*</span></label>
                                    <textarea placeholder="Masukkan alamat" id="alamat" name="alamat"
                                        class="form-control bg-transparent @error('alamat') is-invalid @enderror" required>{{ old('alamat') }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="fv-row mb-8">
                                    <label for="no_hp" class="form-label fw-bold text-gray-700">No HP<span
                                            class="text-danger">*</span></label>
                                    <input type="text" placeholder="Masukkan no HP dengan awalan 08" id="no_hp"
                                        name="no_hp" autocomplete="off"
                                        class="form-control bg-transparent @error('no_hp') is-invalid @enderror"
                                        value="{{ old('no_hp') }}" maxlength="13" oninput="validatePhone(this)"
                                        pattern="08\d*" required />
                                    <div class="invalid-feedback" id="phone-error"></div>
                                    @error('no_hp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="fv-row mb-8">
                                    <label for="email_pasien" class="form-label fw-bold text-gray-700">Email Pasien<span
                                            class="text-danger">*</span></label>
                                    <input type="email" placeholder="Masukkan email pasien" id="email_pasien"
                                        name="email_pasien" autocomplete="off"
                                        class="form-control bg-transparent @error('email_pasien') is-invalid @enderror"
                                        value="{{ old('email_pasien') }}" id="email_pasien"
                                        oninput="validateEmailFormat()" required />
                                    <div class="invalid-feedback" id="email-error"></div>
                                    @error('email_pasien')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-between mb-10">
                                    <button type="button" class="btn btn-secondary" id="prevButton2">Previous</button>
                                    <button type="button" class="btn btn-primary"
                                        style="background-color: #13C5DD !important;" id="nextButton2">Next</button>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
                                <div class="fv-row mb-8">
                                    <label for="username" class="form-label fw-bold text-gray-700">Username<span
                                            class="text-danger">*</span></label>
                                    <input type="text" placeholder="Masukkan username" id="username" name="username"
                                        autocomplete="off"
                                        class="form-control bg-transparent @error('username') is-invalid @enderror"
                                        value="{{ old('username') }}" required />
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="fv-row mb-10 position-relative">
                                    <label for="password" class="form-label fw-bold text-gray-700">Password<span
                                            class="text-danger">*</span></label>
                                    <div class="position-relative">
                                        <input type="password" placeholder="Masukkan password" name="password"
                                            autocomplete="off"
                                            class="form-control bg-transparent @error('password') is-invalid @enderror"
                                            id="password" required />
                                        <span class="btn btn-sm btn-icon position-absolute top-50 end-0 translate-middle-y"
                                            onclick="togglePasswordVisibility('password')">
                                            <i class="fa fa-eye" id="password-icon"></i>
                                        </span>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="fv-row mb-10 position-relative">
                                    <label for="password_confirmation" class="form-label fw-bold text-gray-700">Konfirmasi
                                        Password<span class="text-danger">*</span></label>
                                    <div class="position-relative">
                                        <input type="password" placeholder="Masukkan konfirmasi password"
                                            name="password_confirmation" autocomplete="off"
                                            class="form-control bg-transparent @error('password_confirmation') is-invalid @enderror"
                                            id="password_confirmation" required />
                                        <span class="btn btn-sm btn-icon position-absolute top-50 end-0 translate-middle-y"
                                            onclick="togglePasswordVisibility('password_confirmation')">
                                            <i class="fa fa-eye" id="confirm-password-icon"></i>
                                        </span>
                                    </div>
                                    <div class="invalid-feedback" id="password_confirmation-error"></div>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-between mb-10">
                                    <button type="button" class="btn btn-secondary" id="prevButton3">Previous</button>
                                    <button type="submit" id="kt_sign_up_submit" class="btn btn-primary"
                                        style="background-color: #13C5DD !important;">
                                        <span class="indicator-label">Daftar</span>
                                    </button>
                                </div>
                            </div>
                            <div class="text-center mb-2">
                                <a class="text-gray-500 fw-semibold">Sudah punya akun?</a> <a href="/login"
                                    class="fw-bold" style="color: #13C5DD">Masuk</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('customScripts')
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ $errors->first() }}',
            });
        </script>
    @endif

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tabNav = document.querySelectorAll('#tabNav a[data-bs-toggle="tab"]');
            const tab1Fields = [
                document.querySelector('[name="name"]'),
                document.querySelector('[name="nik"]'),
                document.querySelector('[name="tanggal_lahir"]'),
                document.querySelector('[name="jenis_kelamin"]')
            ];
            const tab2Fields = [
                document.querySelector('[name="alamat"]'),
                document.querySelector('[name="no_hp"]'),
                document.querySelector('[name="email_pasien"]')
            ];
            const tab3Fields = [
                document.querySelector('[name="username"]'),
                document.querySelector('[name="password"]'),
                document.querySelector('[name="password_confirmation"]')
            ];

            function activateTab(tabId) {
                var tab = new bootstrap.Tab(document.getElementById(tabId));
                tab.show();
            }

            function showErrors(errors) {
                if (errors.length === 0) return;

                const errorList = errors.map(error => `<li>${error}</li>`).join('');
                Swal.fire({
                    icon: 'error',
                    title: '<span style="font-size: 24px; font-weight: bold;">Formulir Tidak Valid</span>',
                    html: `<ul style="text-align: left; font-size: 16px; color: #2d3436;">${errorList}</ul>`,
                });
            }

            function validateTab1() {
                let errors = [];

                const nameField = document.querySelector('[name="name"]');
                if (!nameField.value.trim()) {
                    errors.push('Nama Pasien wajib diisi.');
                    nameField.classList.add('is-invalid');
                } else {
                    nameField.classList.remove('is-invalid');
                }

                const nikField = document.querySelector('[name="nik"]');
                if (!nikField.value.trim()) {
                    errors.push('NIK wajib diisi.');
                    nikField.classList.add('is-invalid');
                } else if (nikField.value.length !== 16) {
                    errors.push('NIK harus terdiri dari 16 digit.');
                    nikField.classList.add('is-invalid');
                    document.getElementById('nik-error').innerText = 'NIK harus terdiri dari 16 digit.';
                } else {
                    nikField.classList.remove('is-invalid');
                    document.getElementById('nik-error').innerText = '';
                }

                const dobField = document.querySelector('[name="tanggal_lahir"]');
                if (!dobField.value.trim()) {
                    errors.push('Tanggal Lahir wajib diisi.');
                    dobField.classList.add('is-invalid');
                } else {
                    dobField.classList.remove('is-invalid');
                }

                const genderField = document.querySelector('[name="jenis_kelamin"]');
                if (!genderField.value.trim()) {
                    errors.push('Jenis Kelamin wajib dipilih.');
                    genderField.classList.add('is-invalid');
                } else {
                    genderField.classList.remove('is-invalid');
                }

                return errors;
            }

            function validateTab2() {
                let errors = [];

                const addressField = document.querySelector('[name="alamat"]');
                if (!addressField.value.trim()) {
                    errors.push('Alamat wajib diisi.');
                    addressField.classList.add('is-invalid');
                } else {
                    addressField.classList.remove('is-invalid');
                }

                const phoneField = document.querySelector('[name="no_hp"]');
                const phoneValue = phoneField.value.trim();
                if (!phoneValue) {
                    errors.push('No HP wajib diisi.');
                    phoneField.classList.add('is-invalid');
                } else if (phoneValue.length < 10 || phoneValue.length > 13) {
                    errors.push('No HP harus terdiri dari 10 hingga 13 digit.');
                    phoneField.classList.add('is-invalid');
                    document.getElementById('phone-error').innerText =
                        'No HP harus terdiri dari 10 hingga 13 digit.';
                } else {
                    phoneField.classList.remove('is-invalid');
                    document.getElementById('phone-error').innerText = '';
                }

                const emailField = document.getElementById('email_pasien');
                const emailValue = emailField.value.trim();
                const atSymbolCount = (emailValue.match(/@/g) || []).length;

                if (!emailValue) {
                    errors.push('Email wajib diisi.');
                    emailField.classList.add('is-invalid');

                } else if (emailValue && (atSymbolCount !== 1 || !emailValue.includes('@'))) {
                    errors.push('Email harus berformat email yang benar.');
                    emailField.classList.add('is-invalid');
                    document.getElementById('email-error').innerText = 'Email harus berformat email yang benar.';
                } else {
                    emailField.classList.remove('is-invalid');
                    document.getElementById('email-error').innerText = '';
                }

                return errors;
            }

            function validateTab3() {
                let errors = [];

                const usernameField = document.querySelector('[name="username"]');
                if (!usernameField.value.trim()) {
                    errors.push('Username wajib diisi.');
                    usernameField.classList.add('is-invalid');
                } else {
                    usernameField.classList.remove('is-invalid');
                }

                const passwordField = document.querySelector('[name="password"]');
                if (!passwordField.value.trim()) {
                    errors.push('Password wajib diisi.');
                    passwordField.classList.add('is-invalid');
                } else {
                    passwordField.classList.remove('is-invalid');
                }

                const confirmPasswordField = document.querySelector('[name="password_confirmation"]');
                const password = passwordField.value;
                const confirmPassword = confirmPasswordField.value;
                if (!confirmPassword.trim()) {
                    errors.push('Konfirmasi Password wajib diisi.');
                    confirmPasswordField.classList.add('is-invalid');
                } else if (password !== confirmPassword) {
                    errors.push('Password dan Konfirmasi Password harus cocok.');
                    confirmPasswordField.classList.add('is-invalid');
                    document.getElementById('password_confirmation-error').innerText =
                        'Password dan Konfirmasi Password harus cocok.';
                } else {
                    confirmPasswordField.classList.remove('is-invalid');
                    document.getElementById('password_confirmation-error').innerText = '';
                }

                return errors;
            }

            tabNav.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                });
            });

            function enableTab2() {
                const tab2 = document.getElementById('tab2-tab');
                tab2.classList.remove('disabled');
                tab2.setAttribute('aria-disabled', 'false');
                tab2.removeAttribute('tabindex');
            }

            function enableTab3() {
                const tab3 = document.getElementById('tab3-tab');
                tab3.classList.remove('disabled');
                tab3.setAttribute('aria-disabled', 'false');
                tab3.removeAttribute('tabindex');
            }

            const nextButton1 = document.getElementById('nextButton1');
            nextButton1.addEventListener('click', function() {
                const errors = validateTab1();
                if (errors.length === 0) {
                    enableTab2();
                    activateTab('tab2-tab');
                } else {
                    showErrors(errors);
                }
            });

            const nextButton2 = document.getElementById('nextButton2');
            nextButton2.addEventListener('click', function() {
                const errors = validateTab2();
                if (errors.length === 0) {
                    enableTab3();
                    activateTab('tab3-tab');
                } else {
                    showErrors(errors);
                }
            });

            const prevButton2 = document.getElementById('prevButton2');
            prevButton2.addEventListener('click', function() {
                activateTab('tab1-tab');
            });

            const prevButton3 = document.getElementById('prevButton3');
            prevButton3.addEventListener('click', function() {
                activateTab('tab2-tab');
            });

            // ============================== Start Tambah User dan Pasien ==============================
            function clearValidationErrors(form) {
                form.find('.text-danger').remove();
                form.find('.is-invalid').removeClass('is-invalid');
            }

            $('#kt_sign_up_form').on('submit', function(e) {
                e.preventDefault();
                const errors = validateTab3();
                var url =
                    '{{ route('register.store') }}';
                let form = $(this);
                var formData = new FormData(this);

                var formData = new FormData();
                formData.append('password', $('#password').val());
                formData.append('password_confirmation', $('#password_confirmation').val());
                formData.append('username', $('#username').val());
                formData.append('name', $('#name').val());
                formData.append('nik', $('#nik').val());
                formData.append('tanggal_lahir', $('#tanggal_lahir').val());
                formData.append('jenis_kelamin', $('#jenis_kelamin').val());
                formData.append('alamat', $('#alamat').val());
                formData.append('no_hp', $('#no_hp').val());
                formData.append('email_pasien', $('#email_pasien').val());
                formData.append('nama_pasien', $('#name').val());
                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                clearValidationErrors(form);

                if (errors.length > 0) {
                    activateTab('tab3-tab');
                    showErrors(errors);
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Memproses...',
                            text: 'Silakan tunggu sebentar.',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        Swal.close();
                        Swal.fire({
                            icon: 'success',
                            title: 'User berhasil didaftarkan!',
                            text: response.message
                        });

                        setTimeout(() => {
                            window.location.href = '{{ route('login') }}';
                        }, 2000);

                    },
                    error: function(xhr) {
                        Swal.close();
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $('.text-danger').remove();

                            $.each(errors, function(key, value) {
                                var element = form.find('[name="' + key + '"]');
                                element.addClass('is-invalid');

                                if (element.is('select')) {
                                    element.next().after(
                                        '<div class="text-danger">' +
                                        value[0] + '</div>');
                                } else {
                                    element.after('<div class="text-danger">' +
                                        value[
                                            0] + '</div>');
                                }
                            });

                            var errorMessage = '';
                            $.each(errors, function(key, value) {
                                errorMessage += value[0] + '<br>';
                            });
                            Swal.fire({
                                icon: 'error',
                                title: 'Validasi Error!',
                                html: errorMessage
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Terjadi kesalahan saat menyimpan data.'
                            });
                        }
                    }
                });
            });

            // ============================== End Tambah User dan Pasien ==============================

            const allFields = [...tab1Fields, ...tab2Fields, ...tab3Fields];
            allFields.forEach(field => {
                field.addEventListener('input', function() {
                    if (field.value.trim()) {
                        field.classList.remove('is-invalid');
                        if (field.name === 'nik') {
                            document.getElementById('nik-error').innerText = '';
                        }
                        if (field.name === 'no_hp') {
                            document.getElementById('phone-error').innerText = '';
                        }
                        if (field.name === 'email-pasien') {
                            document.getElementById('email-error').innerText = '';
                        }
                        if (field.name === 'password_confirmation') {
                            document.getElementById('password_confirmation-error').innerText =
                                '';
                        }
                    }
                });
            });
        });

        function togglePasswordVisibility(fieldId) {
            var passwordField = document.getElementById(fieldId);
            var passwordIcon = document.getElementById(fieldId === 'password' ? 'password-icon' :
                'confirm-password-icon');

            if (passwordField.type === "password") {
                passwordField.type = "text";
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = "password";
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }

        function validateName(input) {
            input.value = input.value.replace(/[^A-Za-z\s]/g, '');
        }

        const yesterday = new Date();
        yesterday.setDate(yesterday.getDate() - 1);
        const formattedDate = yesterday.toISOString().split('T')[0];
        document.getElementById('tanggal_lahir')
            .setAttribute('max', formattedDate);

        function validateNIK(input) {
            input.value = input.value.replace(/[^0-9]/g, '');

            if (input.value.length > 16) {
                input.value = input.value.slice(0, 16);
            }
        }

        function validatePhone(input) {
            input.value = input.value.replace(/[^0-9]/g, '');

            if (!input.value.startsWith('08')) {
                input.value = '08' + input.value.replace(/^0+/, '');
            }

            if (input.value.length > 13) {
                input.value = input.value.slice(0, 13);
            }
        }

        function validateEmailFormat() {
            const emailField = document.getElementById('email_pasien');
            const emailValue = emailField.value.trim();

            const atSymbolCount = (emailValue.match(/@/g) || []).length;

            if (emailValue && (atSymbolCount !== 1 || !emailValue.includes('@'))) {
                emailField.setCustomValidity("Email harus mengandung satu simbol @");
                emailField.classList.add('is-invalid');
            } else {
                emailField.setCustomValidity("");
                emailField.classList.remove('is-invalid');
            }
        }
    </script>
    <style>
        #tabNav {
            display: flex;
            justify-content: space-between;
            padding: 0;
            border-bottom: none;
        }

        #tabNav .nav-item {
            flex: 1;
            margin: 0 10px;
        }

        #tabNav .nav-link {
            display: block;
            height: 4px;
            border-radius: 2px;
            background-color: #ccc;
            transition: background-color 0.3s ease;
            padding: 0;
        }

        #tabNav .nav-link.active {
            background-color: #13C5DD;
        }

        #tabNav .nav-link.disabled {
            background-color: #e0e0e0;
            cursor: not-allowed;
        }

        .nav-tabs {
            border-bottom: none;
        }
    </style>
@endpush
