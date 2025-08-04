@extends('frontend.page.auth.main')

@section('content')
    <!-- Hero Start -->
    <div class="container-fluid bg-primary py-5 mb-5 hero-header">
        <div class="container py-5">
            <div class="row justify-content-start">
                <div class="col-lg-8 text-center text-lg-start">
                    <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5"
                        style="border-color: rgba(256, 256, 256, .3) !important;">Selamat Datang Di SIMA</h5>
                    <h1 class="display-1 text-white mb-md-4">Senyumkan Hari Anda</h1>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded" src="{{ asset('fe-assets/image/blog-1.jpg') }}"
                            style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="mb-4">
                        <h1 class="display-4">Klinik Gigi yang berkomitmen menjaga gigi anda</h1>
                    </div>
                    <div class="row g-3 pt-3">
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-user-md text-primary mb-3"></i>
                                <h6 class="mb-0">Berkualifikasi<small class="d-block text-primary">Dokter</small></h6>
                            </div>
                        </div>
                        <div class="col-sm-3 col-6">
                            <div class="bg-light text-center rounded-circle py-4">
                                <i class="fa fa-3x fa-microscope text-primary mb-3"></i>
                                <h6 class="mb-0">Akurat<small class="d-block text-primary">Pelayanan</small></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Services Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Pelayanan</h5>
                <h1 class="display-4">Pelayanan Medis yang Unggul</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <div
                        class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-user-md text-white"></i>
                        </div>
                        <h4 class="mb-3">Perawatan Gigi Umum</h4>
                        <p class="m-0">Pemeriksaan dan pembersihan gigi untuk menjaga kesehatan mulut dan mencegah masalah gigi.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div
                        class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-user-md text-white"></i>
                        </div>
                        <h4 class="mb-3">Perawatan Ortodontik</h4>
                        <p class="m-0">Merapikan gigi yang tidak teratur atau gigi tonggos untuk senyuman lebih indah.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div
                        class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-user-md text-white"></i>
                        </div>
                        <h4 class="mb-3">Perawatan Estetika Gigi</h4>
                        <p class="m-0">Pemutihan gigi dan perbaikan tampilan gigi untuk senyuman yang lebih cerah dan percaya diri.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->

    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Dokter Kami</h5>
                <h1 class="display-4">Tenaga Kesehatan Profesional yang Berkualifikasi</h1>
                <p class="m-0">Klinik gigi kami didukung oleh tenaga kesehatan profesional berpengalaman dan bersertifikat. Tim kami, 
                    termasuk dokter gigi, perawat, dan ahli kebersihan gigi, telah menjalani pelatihan khusus untuk memberikan pelayanan 
                    berkualitas tinggi. Kami berkomitmen menyediakan perawatan gigi yang aman, nyaman, dan sesuai standar medis terbaru.</p>
            </div>            
        </div>
    </div>
    <!-- Team End -->
@endsection
