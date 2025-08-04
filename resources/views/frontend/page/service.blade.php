@extends('frontend.page.auth.main')

@section('content')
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
@endsection