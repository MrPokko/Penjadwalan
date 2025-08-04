@extends('frontend.page.auth.main')

@section('content')
<!-- Contact Start -->
<div class="container-fluid d-flex align-items-center justify-content-center vh-100">
    <div class="container text-center">
        <div class="mx-auto mb-5" style="max-width: 500px;">
            <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Ada Pertanyaan?</h5>
            <h1 class="display-4">Silahkan Hubungi Kami</h1>
        </div>
        <div class="row g-5 justify-content-center">
            <div class="col-lg-5">
                <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center text-center" style="height: 200px;">
                    <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 100px; height: 70px; transform: rotate(-15deg);">
                        <i class="fa fa-2x fa-location-arrow text-white" style="transform: rotate(15deg);"></i>
                    </div>
                    <h6 class="mb-0">Jl. Satria RT 03 RW 04, Kramat, Kec. Kota Kudus</h6>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="bg-light rounded d-flex flex-column align-items-center justify-content-center text-center" style="height: 200px;">
                    <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle mb-4" style="width: 100px; height: 70px; transform: rotate(-15deg);">
                        <i class="fa fa-2x fa-phone text-white" style="transform: rotate(15deg);"></i>
                    </div>
                    <h6 class="mb-0">+6282226697291</h6>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

@endsection