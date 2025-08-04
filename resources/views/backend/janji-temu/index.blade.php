@extends('backend.parts.master')
@section('content')
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <!--begin::Page title-->
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <!--begin::Title-->
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                        Janji Temu
                    </h1>
                    <!--end::Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('dashboard') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">Janji Temu</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <!--begin::Search-->
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" id="janji_temu_search" data-kt-janji-temu-filter="search"
                                    class="form-control form-control-solid w-250px ps-13" placeholder="Cari..." />
                            </div>
                            <!--end::Search-->
                        </div>
                        <!--end::Card title-->
                        <!--begin::Card toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Toolbar-->
                            <div class="d-flex justify-content-end" data-kt-janji-temu-toolbar="base">
                                <!-- kosong -->
                            </div>
                            <!--end::Toolbar-->
                        </div>
                        <!--end::Card toolbar-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <div id="janji_temu_table">
                            @include('backend.janji-temu.table')
                        </div>
                        <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
    @can('janji-temu.show')
        @include('backend.janji-temu.show')
    @endcan
@endsection

@push('customScripts')
    <script>
        $(document).ready(function() {

            // ============================ Start DataTable ==============================
            var table = $('#kt_table_janji_temu').DataTable({
                processing: true,
                serverSide: true,
                order: [
                    [2, 'asc']
                ],
                ajax: '{{ route('janji-temu.index') }}',
                columns: [{
                        data: 'iteration',
                        name: 'iteration',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama_pasien',
                        name: 'nama_pasien'
                    },
                    {
                        data: 'tanggal',
                        name: 'tanggal'
                    },
                    {
                        data: 'jam_awal',
                        name: 'jam_awal'
                    },
                    {
                        data: 'jam_akhir',
                        name: 'jam_akhir'
                    },
                    {
                        data: 'nama_dokter',
                        name: 'nama_dokter'
                    },
                    {
                        data: 'nama_ruangan',
                        name: 'nama_ruangan'
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                    {
                        data: 'status_verif',
                        name: 'status_verif'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('#janji_temu_search').on('keyup', function() {
                table.search(this.value).draw();
            });
            // ============================ End DataTable ==============================

            // ============================ Start Reset Form ==============================
            function resetForm(form) {
                $(form)[0].reset();
                $(form).find('input[name="id_janji_temu"]').val('');
                $(form).find('select').val('').trigger('change');
                $('.is-invalid').removeClass('is-invalid');
                $('.text-danger').remove();
            }

            function clearValidationErrors(form) {
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.text-danger').remove();
            }
            // ============================ End Reset Form ==============================

            // ============================ Start Show Modal Detail ==============================
            $(document).on('click', '.show-button', function() {
                var id = $(this).data('id');
                var showUrl = '{{ route('janji-temu.show', ':id') }}'.replace(':id', id);

                $.ajax({
                    type: 'GET',
                    url: showUrl,
                    success: function(response) {
                        $('#show_id_janji_temu').val(response.id);
                        $('#show_tanggal').val(response.tanggal);
                        $('#show_keterangan').val(response.keterangan);
                        $('#show_status_verif').val(response.status_verif);
                        $('#show_nama_pasien').val(response.nama_pasien);
                        $('#show_jam_awal').val(response.jam_awal);
                        $('#show_jam_akhir').val(response.jam_akhir);
                        $('#show_nama_dokter').val(response.nama_dokter);
                        $('#show_nama_ruangan').val(response.nama_ruangan);
                        $('#kt_modal_show_janji_temu').modal('show');
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON.message
                        });
                    }
                });
            });
            // ============================ End Show Modal Detail ==============================

            // ============================ Start Close Modal Detail ==============================
            $('#close_show_button, #close_modal_show_button').on('click', function(e) {
                e.preventDefault();
                $('#kt_modal_show_janji_temu').modal('hide');
                resetForm('#kt_modal_show_janji_temu_form');
            });
            // ============================ End Close Modal Detail ==============================

            // ============================ Start Verif Janji Temu ==============================
            $(document).on('click', '.setuju-verif-button, .tolak-verif-button', function(e) {
                e.preventDefault();

                var id_janji_temu = $(this).data('id');
                var status_verif = $(this).hasClass('setuju-verif-button') ? 'Sudah Verifikasi' :
                'Ditolak'; // Tentukan status berdasarkan tombol yang ditekan
                var url = '{{ route('janji-temu.verif', ':id') }}'.replace(':id', id_janji_temu);
                var form = $(this); // Form yang akan diproses
                var formData = new FormData();
                formData.append('status_verif', status_verif); // Tambahkan status_verif ke dalam form data

                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                clearValidationErrors(form); // Fungsi untuk membersihkan error

                Swal.fire({
                    title: 'Apakah Kamu Yakin?',
                    text: "Data akan disimpan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan data!',
                    cancelButtonText: 'Tidak, Batal!',
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: 'btn btn-danger'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            data: formData,
                            contentType: false,
                            processData: false,
                            headers: {
                                'X-CSRF-TOKEN': csrfToken // Tambahkan token CSRF ke header
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message
                                });

                                var row = form.closest('tr'); // Cari baris tabel
                                row.find('.setuju-verif-button').remove();
                                row.find('.tolak-verif-button').remove();

                                table.ajax.reload(); // Reload table setelah berhasil
                            },
                            error: function(xhr) {
                                if (xhr.status === 422) {
                                    var errors = xhr.responseJSON.errors;
                                    $('.text-danger').remove();

                                    $.each(errors, function(key, value) {
                                        var element = form.find('[name="' +
                                            key + '"]');
                                        element.addClass('is-invalid');

                                        if (element.is('select')) {
                                            element.next().after(
                                                '<div class="text-danger">' +
                                                value[0] + '</div>');
                                        } else {
                                            element.after(
                                                '<div class="text-danger">' +
                                                value[0] + '</div>');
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
                                        text: 'An error occurred while saving the data.'
                                    });
                                }
                            }
                        });
                    }
                });
            });

            // ============================ End Verif Janji Temu ==============================
        });
    </script>
@endpush
