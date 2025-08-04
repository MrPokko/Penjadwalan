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
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">Dokter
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
                        <li class="breadcrumb-item text-muted">Dokter</li>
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
                                <input type="text" id="dokter_search" data-kt-dokter-table-filter="search"
                                    class="form-control form-control-solid w-250px ps-13" placeholder="Search..." />
                            </div>
                            <!--end::Search-->
                        </div>
                        <!--end::Card title-->
                        <!--begin::Card toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Toolbar-->
                            <div class="d-flex justify-content-end" data-kt-dokter-table-toolbar="base">
                                <!--begin::Add user-->
                                @can('dokter.create')
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_add_dokter">
                                        <i class="ki-duotone ki-plus fs-2"></i> Tambah Dokter
                                    </button>
                                @endcan
                                <!--end::Add user-->
                            </div>
                            <!--end::Toolbar-->
                        </div>
                        <!--end::Card toolbar-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <div id="dokter_table">
                            @include('backend.dokter.table')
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
    @can('dokter.create')
        @include('backend.dokter.create')
    @endcan
    @can('dokter.edit')
        @include('backend.dokter.edit')
    @endcan
@endsection

@push('customScripts')
    <script>
        $(document).ready(function() {

            // ============================ Start Load data form ==============================
            function loadUsers(selector, selecteduserId = null) {
                $.ajax({
                    url: '{{ route('user.data') }}',
                    type: 'GET',
                    success: function(data) {
                        let userSelect = $(selector);
                        userSelect.empty();
                        userSelect.append('<option value="">Pilih user</option>');
                        $.each(data, function(index, user) {
                            userSelect.append('<option value="' + user.id + '">' + user.name +
                                '</option>');
                        });
                        if (selecteduserId) {
                            userSelect.val(selecteduserId).trigger('change');
                        }
                    }
                });
            };

            function loadKategoriDokters(selector, selectedkategoriDokterId = null) {
                $.ajax({
                    url: '{{ route('kategori-dokter.data') }}',
                    type: 'GET',
                    success: function(data) {
                        let kategoriDokterSelect = $(selector);
                        kategoriDokterSelect.empty();
                        kategoriDokterSelect.append('<option value="">Pilih Kategori Dokter</option>');
                        $.each(data, function(index, kategoriDokter) {
                            kategoriDokterSelect.append('<option value="' + kategoriDokter.id +
                                '">' + kategoriDokter.kategori_dokter +
                                '</option>');
                        });
                        if (selectedkategoriDokterId) {
                            kategoriDokterSelect.val(selectedkategoriDokterId).trigger('change');
                        }
                    }
                });
            };


            $('#kt_modal_add_dokter').on('show.bs.modal', function() {
                loadKategoriDokters('#id_kategori_dokter_create_dokter');
                loadUsers('#id_user');
            });
            // ============================ End Load data form ==============================

            // ============================ Start DataTable ==============================
            var table = $('#kt_table_dokter').DataTable({
                processing: true,
                serverSide: true,
                order: [
                    [1, 'desc']
                ],
                ajax: '{{ route('dokter.index') }}',
                columns: [{
                        data: 'iteration',
                        name: 'iteration',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama_dokter',
                        name: 'nama_dokter'
                    },
                    {
                        data: 'kategori_dokter',
                        name: 'kategori_dokter'
                    },
                    {
                        data: 'deskripsi',
                        name: 'deskripsi'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('#dokter_search').on('keyup', function() {
                table.search(this.value).draw();
            });
            // ============================ End DataTable ==============================

            // ============================ Start Reset Form ==============================
            function resetForm(form) {
                $(form)[0].reset();
                $(form).find('input[name="id_user"]').val('');
                $(form).find('select').val('').trigger('change');
                $('.is-invalid').removeClass('is-invalid');
                $('.text-danger').remove();
            }

            function clearValidationErrors(form) {
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.text-danger').remove();
            }
            // ============================ End Reset Form ==============================


            // ============================ Start Action Cancel Add ==============================
            $('#cancel_button, #close_modal_button').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Apakah Kamu Yakin?',
                    text: "Data yang diinputkan akan hilang!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Batalkan!',
                    cancelButtonText: 'Tidak, Lanjutkan!',
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: 'btn btn-danger'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#kt_modal_add_dokter').modal('hide');
                        resetForm('#kt_modal_add_dokter_form');
                    }
                });
            });
            // ============================ End Action Cancel Add ==============================


            // ============================ Start Tambah Dokter =============================
            $('#kt_modal_add_dokter_form').on('submit', function(e) {
                e.preventDefault();
                var url = '{{ route('dokter.store') }}';
                let form = $(this);
                var formData = new FormData(this);

                clearValidationErrors(form);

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
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message
                                });
                                $('#kt_modal_add_dokter').modal('hide');
                                table.ajax.reload();
                                resetForm('#kt_modal_add_dokter_form');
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
                                        text: 'Error ketika menyimpan data.'
                                    });
                                }
                            }
                        });
                    }
                });
            });
            // ============================ End Tambah Dokter =============================

            // ============================ Start Show Modal Edit ==============================
            $(document).on('click', '.edit-button', function() {
                var id = $(this).data('id');
                var editUrl = '{{ route('dokter.edit', ':id') }}'.replace(':id', id);

                $.ajax({
                    type: 'GET',
                    url: editUrl,
                    success: function(response) {
                        $('#edit_id_dokter').val(response.id);
                        $('#edit_nama_dokter').val(response.nama_dokter);
                        $('#edit_deskripsi').val(response.deskripsi);
                        $('#kt_modal_edit_dokter_form').attr('action',
                            '{{ route('dokter.update', ':id') }}'.replace(':id', response
                                .id));
                        loadUsers('#edit_id_user', response.id_user);
                        loadKategoriDokters('#edit_id_kategori_dokter_edit_dokter', response
                            .id_kategori_dokter);
                        $('#kt_modal_edit_dokter').modal('show');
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
            // ============================ End Show Modal Edit ==============================

            // ============================ Start Cancel Edit ==============================
            $('#cancel_edit_button, #close_modal_edit_button').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Apakah Kamu Yakin?',
                    text: "Data yang diinputkan akan hilang!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Batalkan!',
                    cancelButtonText: 'Tidak, Lanjutkan!',
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: 'btn btn-danger'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#kt_modal_edit_dokter').modal('hide');
                        resetForm('#kt_modal_edit_dokter_form');
                    }
                });
            });
            // ============================ End Cancel Edit ==============================

            // ============================ Start Edit Dokter =============================
            $('#kt_modal_edit_dokter_form').on('submit', function(e) {
                e.preventDefault();
                var id_dokter = $('#edit_id_dokter').val();
                var url = '{{ route('dokter.update', ':id') }}'.replace(':id', id_dokter);
                let form = $(this);
                var formData = new FormData(this);

                clearValidationErrors(form);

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
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message
                                });
                                $('#kt_modal_edit_dokter').modal('hide');
                                table.ajax.reload();
                                resetForm('#kt_modal_edit_dokter_form');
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
                                        text: 'Error tidak diketahui saat menyimpan data.'
                                    });
                                }
                            }
                        });
                    }
                });
            });
            // ============================ End Edit Dokter =============================

            // ============================ Start Delete Dokter =============================
            $(document).on('click', '.delete-button', function() {
                var id = $(this).data('id');

                Swal.fire({
                    title: 'Apakah Kamu Yakin?',
                    text: "Data tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Hapus!',
                    cancelButtonText: 'Tidak, Batal!',
                    customClass: {
                        confirmButton: "btn btn-danger",
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'DELETE',
                            url: '{{ route('dokter.destroy', ':id') }}'.replace(':id', id),
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message
                                });
                                table.ajax.reload();
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: 'Error tidak diketahui saat menghapus data.'
                                });
                            }
                        });
                    }
                });
            });
            // ============================ End Delete Dokter =============================
        });
    </script>
@endpush
