@extends('backend.parts.auth.master')
@section('content')
<div class="d-flex flex-column flex-column-fluid flex-lg-row min-vh-100">
    <!-- Kolom Kiri -->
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
    <!-- Kolom Kanan -->
    <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-0">
        <div class="bg-body d-flex flex-column align-items-stretch flex-center rounded-4 w-md-600px p-10 h-100">
            <div class="d-flex flex-center flex-column flex-column-fluid px-lg-10">
                <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" method="POST"
                    action="{{ route('login.post') }}">
                    @csrf
                    <div class="text-center mb-11">
                        <div class="d-block d-md-none d-flex align-items-center justify-content-center mb-4">
                            <i class="fa fa-clinic-medical" style="font-size: 3rem; color: #13C5DD"></i>
                            <h1 class="m-0 text-uppercase"
                                style="font-size: 3rem; font-family: 'Montserrat', sans-serif; color: #13C5DD">
                                SIMA
                            </h1>
                        </div>
                        <h1 class="text-gray-900 fw-bolder mb-3" style="font-size: 2rem;">Masuk</h1>
                        <span class="w-auto text-gray-500 fw-semibold fs-7">Masuk untuk Mengatur Janji Temu dengan
                            Dokter Pilihan Anda.</span>
                    </div>
                    <div class="fv-row mb-8">
                        <label for="username" class="form-label fw-bold text-gray-700">Username<span
                                class="text-danger">*</span></label>
                        <input type="text" placeholder="Masukkan username" name="username" autocomplete="off"
                            class="form-control bg-transparent @error('username') is-invalid @enderror"
                            value="{{ old('username') }}" />
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="fv-row mb-10 position-relative">
                        <label for="password" class="form-label fw-bold text-gray-700">Password<span
                                class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input type="password" placeholder="Masukkan password" name="password" autocomplete="off"
                                class="form-control bg-transparent @error('password') is-invalid @enderror" />
                            <span class="btn btn-sm btn-icon position-absolute top-50 end-0 translate-middle-y"
                                onclick="togglePasswordVisibility()">
                                <i class="fa fa-eye"></i>
                            </span>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="fv-row mb-10">
                        <label class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input" type="checkbox" name="remember" />
                            <span class="form-check-label text-gray-700 fw-bold">Remember Me</span>
                        </label>
                    </div>
                    <div class="d-grid mb-10">
                        <button type="submit" id="kt_sign_in_submit" class="btn btn-primary"
                            style="background-color: #13C5DD !important;">
                            <span class="indicator-label">Masuk</span>
                        </button>
                    </div>
                    <div class="text-center mb-2">
                        <a class="text-gray-500 fw-semibold">Belum punya akun?</a> <a href="/register" class="fw-bold"
                            style="color: #13C5DD">Daftar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('customScripts')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                title: '<span style="font-size: 24px; font-weight: bold;">Error</span>',
                html: `
                    @foreach ($errors->all() as $error)
                        <p style="font-size: 16px; color: #2d3436;">{{ $error }}</p>
                    @endforeach
                `,
            });
        </script>
    @endif

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.querySelector('input[name="password"]');
            const eyeIcon = document.querySelector('.fa-eye');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
@endpush
