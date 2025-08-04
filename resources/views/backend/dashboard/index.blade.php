@extends('backend.parts.master')
@section('content')
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                        Dashboard</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('dashboard') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Dashboards</li>
                    </ul>
                </div>
            </div>
        </div>
        <!--end::Toolbar-->

        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-fluid">
                <div class="row g-4">
                    @if (Auth::user()->hasRole('admin'))
                        <!-- Total Pasien -->
                        <div class="col-xl-3 col-sm-6">
                            <div class="card h-lg-100">
                                <div class="card-body d-flex justify-content-between align-items-start flex-column">
                                    <div class="m-0">
                                        <i class="ki-duotone ki-profile-user fs-2hx text-gray-600"></i>
                                    </div>
                                    <div class="d-flex flex-column my-4">
                                        <span class="fw-semibold fs-3x text-gray-800 lh-1 ls-n2">{{ $totalPasien }}</span>
                                        <div class="m-0">
                                            <span class="fw-semibold fs-6 text-gray-500">Total Pasien</span>
                                        </div>
                                    </div>
                                    <span class="badge badge-light-success fs-base">
                                        <i class="ki-duotone ki-arrow-up fs-5 text-success ms-n1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Total Dokter -->
                        <div class="col-xl-3 col-sm-6">
                            <div class="card h-lg-100">
                                <div class="card-body d-flex justify-content-between align-items-start flex-column">
                                    <div class="m-0">
                                        <i class="ki-duotone ki-chart-simple-3 fs-2hx text-gray-600"></i>
                                    </div>
                                    <div class="d-flex flex-column my-4">
                                        <span class="fw-semibold fs-3x text-gray-800 lh-1 ls-n2">{{ $totalDokter }}</span>
                                        <div class="m-0">
                                            <span class="fw-semibold fs-6 text-gray-500">Total Dokter</span>
                                        </div>
                                    </div>
                                    <span class="badge badge-light-success fs-base">
                                        <i class="ki-duotone ki-arrow-up fs-5 text-success ms-n1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Total Kunjungan -->
                        <div class="col-xl-3 col-sm-6">
                            <div class="card h-lg-100">
                                <div class="card-body d-flex justify-content-between align-items-start flex-column">
                                    <div class="m-0">
                                        <i class="ki-duotone ki-calendar fs-2hx text-gray-600"></i>
                                    </div>
                                    <div class="d-flex flex-column my-4">
                                        <span
                                            class="fw-semibold fs-3x text-gray-800 lh-1 ls-n2">{{ $totalJadwalDokter }}</span>
                                        <div class="m-0">
                                            <span class="fw-semibold fs-6 text-gray-500">Total Jadwal Dokter</span>
                                        </div>
                                    </div>
                                    <span class="badge badge-light-info fs-base">
                                        <i class="ki-duotone ki-arrow-up fs-5 text-info ms-n1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Total Janji Temu -->
                        <div class="col-xl-3 col-sm-6">
                            <div class="card h-lg-100">
                                <div class="card-body d-flex justify-content-between align-items-start flex-column">
                                    <div class="m-0">
                                        <i class="ki-duotone ki-clock fs-2hx text-gray-600"></i>
                                    </div>
                                    <div class="d-flex flex-column my-4">
                                        <span
                                            class="fw-semibold fs-3x text-gray-800 lh-1 ls-n2">{{ $totalJanjiTemu }}</span>
                                        <div class="m-0">
                                            <span class="fw-semibold fs-6 text-gray-500">Total Janji Temu</span>
                                        </div>
                                    </div>
                                    <span class="badge badge-light-warning fs-base">
                                        <i class="ki-duotone ki-arrow-up fs-5 text-warning ms-n1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Total Kunjungan -->
                        <div class="col-xl-3 col-sm-6">
                            <div class="card h-lg-100">
                                <div class="card-body d-flex justify-content-between align-items-start flex-column">
                                    <div class="m-0">
                                        <i class="ki-duotone ki-calendar fs-2hx text-gray-600"></i>
                                    </div>
                                    <div class="d-flex flex-column my-4">
                                        <span
                                            class="fw-semibold fs-3x text-gray-800 lh-1 ls-n2">{{ $totalJadwalDokter }}</span>
                                        <div class="m-0">
                                            <span class="fw-semibold fs-6 text-gray-500">Total Jadwal Dokter</span>
                                        </div>
                                    </div>
                                    <span class="badge badge-light-info fs-base">
                                        <i class="ki-duotone ki-arrow-up fs-5 text-info ms-n1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Total Janji Temu -->
                        <div class="col-xl-3 col-sm-6">
                            <div class="card h-lg-100">
                                <div class="card-body d-flex justify-content-between align-items-start flex-column">
                                    <div class="m-0">
                                        <i class="ki-duotone ki-clock fs-2hx text-gray-600"></i>
                                    </div>
                                    <div class="d-flex flex-column my-4">
                                        <span
                                            class="fw-semibold fs-3x text-gray-800 lh-1 ls-n2">{{ $totalJanjiTemu }}</span>
                                        <div class="m-0">
                                            <span class="fw-semibold fs-6 text-gray-500">Total Janji Temu</span>
                                        </div>
                                    </div>
                                    <span class="badge badge-light-warning fs-base">
                                        <i class="ki-duotone ki-arrow-up fs-5 text-warning ms-n1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
        <!--end::Content-->
    </div>
@endsection
