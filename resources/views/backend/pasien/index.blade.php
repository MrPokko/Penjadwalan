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
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">Pasien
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
                        <li class="breadcrumb-item text-muted">Pasien</li>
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
                                <input type="text" id="pasien_search" data-kt-pasien-table-filter="search"
                                    class="form-control form-control-solid w-250px ps-13" placeholder="Cari..." />
                            </div>
                            <!--end::Search-->
                        </div>
                        <!--end::Card title-->
                        <!--begin::Card toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Toolbar-->
                            <div class="d-flex justify-content-end" data-kt-pasien-table-toolbar="base">
                                <!--begin::Add pasien-->
                                @can('pasien.create')
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_add_pasien">
                                        <i class="ki-duotone ki-plus fs-2"></i> Tambah Pasien
                                    </button>
                                @endcan
                                <!--end::Add pasien-->
                            </div>
                            <!--end::Toolbar-->
                        </div>
                        <!--end::Card toolbar-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <div id="pasien_table">
                            @include('backend.pasien.table')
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
    @can('pasien.create')
        @include('backend.pasien.create')
    @endcan
    @can('pasien.edit')
        @include('backend.pasien.edit')
    @endcan
@endsection

@push('customScripts')
    <script>
        $(document).ready(function() {

            // ============================ Start Load data form ==============================
            function loadUsers(selector, selectedUserId = null) {
                $.ajax({
                    url: '{{ route('user.data') }}',
                    type: 'GET',
                    success: function(data) {
                        let userSelect = $(selector);
                        userSelect.empty();
                        userSelect.append('<option value="">Pilih Pengguna</option>');
                        $.each(data, function(index, user) {
                            userSelect.append('<option value="' + user.id + '">' + user.name +
                                '</option>');
                        });
                        if (selectedUserId) {
                            userSelect.val(selectedUserId).trigger('change');
                        }
                    }
                });
            }

            $('#kt_modal_add_pasien').on('show.bs.modal', function() {
                loadUsers('#id_user');
            });
            // ============================ End Load data form ==============================

            // ============================ Start DataTable ==============================
            var table = $('#kt_table_pasiens').DataTable({
                processing: true,
                serverSide: true,
                order: [
                    [8, 'asc']
                ],
                ajax: '{{ route('pasien.index') }}',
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
                        data: 'nik',
                        name: 'nik'
                    },
                    {
                        data: 'jenis_kelamin',
                        name: 'jenis_kelamin'
                    },
                    {
                        data: 'tanggal_lahir',
                        name: 'tanggal_lahir'
                    },
                    {
                        data: 'no_hp',
                        name: 'no_hp'
                    },
                    {
                        data: 'alamat',
                        name: 'alamat'
                    },
                    {
                        data: 'email_pasien',
                        name: 'email_pasien'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('#pasien_search').on('keyup', function() {
                table.search(this.value).draw();
            });
            // ============================ End DataTable ==============================

            // ============================ Start DatePicker ==============================
            $(document).ready(function() {
                function initializeDatepicker(elementId) {
                    $("#" + elementId).val('');
                    $("#" + elementId).daterangepicker({
                            singleDatePicker: true,
                            showDropdowns: true,
                            parentEl: '#kt_modal_app_pasien',
                            minYear: 1901,
                            maxYear: parseInt(moment().format("YYYY"), 12),
                            autoUpdateInput: false
                        },
                        function(start, end, label) {
                            if (start) {
                                var years = moment().diff(start, "years");
                                $("#" + elementId).val(start.format('YYYY/MM/DD'));
                            }
                        });
                }
                initializeDatepicker("tanggal_lahir");
            });
            // ============================ End DatePicker ==============================

            // ============================ Start Reset Form ==============================
            function resetForm(form) {
                $(form)[0].reset();
                $(form).find('input[name="id_pasien"]').val('');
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
                        $('#kt_modal_add_pasien').modal('hide');
                        resetForm('#kt_modal_add_pasien_form');
                    }
                });
            });
            // ============================ End Action Cancel Add ==============================


            // ============================ Start Tambah Pasien ==============================
            $('#kt_modal_add_pasien_form').on('submit', function(e) {
                e.preventDefault();
                var url = '{{ route('pasien.store') }}';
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
                                $('#kt_modal_add_pasien').modal('hide');
                                table.ajax.reload();
                                resetForm('#kt_modal_add_pasien_form');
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
            // ============================ End Tambah Pasien ==============================

            // ============================ Start Show Modal Edit ==============================
            $(document).on('click', '.edit-button', function() {
                var id = $(this).data('id');
                var editUrl = '{{ route('pasien.edit', ':id') }}'.replace(':id', id);

                $.ajax({
                    type: 'GET',
                    url: editUrl,
                    success: function(response) {
                        $('#edit_id_pasien').val(response.id);
                        $('#edit_nama_pasien').val(response.nama_pasien);
                        $('#edit_nik').val(response.nik);
                        $('#edit_jenis_kelamin').trigger('change').val(response.jenis_kelamin)
                            .trigger('change');
                        $('#edit_no_hp').val(response.no_hp);
                        $('#edit_alamat').val(response.alamat);
                        $('#edit_email_pasien').val(response.email_pasien);

                        function initializeDatepickerEdit(elementId, response) {
                            var dateValue = response[elementId];
                            if (dateValue) {
                                var formattedDate = moment(dateValue, 'YYYY-MM-DD').format(
                                    'MM/DD/YYYY');
                                $("#edit_" + elementId).val(formattedDate);
                            }

                            $("#edit_" + elementId).daterangepicker({
                                singleDatePicker: true,
                                showDropdowns: true,
                                parentEl: '#kt_modal_edit_pasien',
                                minYear: 1901,
                                maxYear: parseInt(moment().format("YYYY"), 12),
                                autoUpdateInput: false
                            }, function(start, end, label) {
                                if (start) {
                                    $("#edit_" + elementId).val(start.format(
                                        'MM/DD/YYYY'));
                                }
                            });
                        }

                        console.log(response.tanggal_lahir);

                        initializeDatepickerEdit("tanggal_lahir", response);

                        $('#kt_modal_edit_pasien_form').attr('action',
                            '{{ route('pasien.update', ':id') }}'.replace(':id', response
                                .id));
                        loadUsers('#edit_user', response.id_user);
                        $('#kt_modal_edit_pasien').modal('show');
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
                        $('#kt_modal_edit_pasien').modal('hide');
                        resetForm('#kt_modal_edit_pasien_form');
                    }
                });
            });
            // ============================ End Cancel Edit ==============================

            // ============================ Start Edit Pasien ==============================
            $('#kt_modal_edit_pasien_form').on('submit', function(e) {
                e.preventDefault();
                var id_pasien = $('#edit_id_pasien').val();
                var url = '{{ route('pasien.update', ':id') }}'.replace(':id', id_pasien);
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
                                $('#kt_modal_edit_pasien').modal('hide');
                                table.ajax.reload();
                                resetForm('#kt_modal_edit_pasien_form');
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
            // ============================ End Edit Pasien ==============================

            // ============================ Start Delete Pasien ==============================
            $(document).on('click', '.delete-button', function() {
                var id = $(this).data('id');

                Swal.fire({
                    title: 'Apakah Kamu Yakin?',
                    text: "Data tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Tidak, Batal!',
                    customClass: {
                        confirmButton: "btn btn-danger",
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'DELETE',
                            url: '{{ route('pasien.destroy', ':id') }}'.replace(':id', id),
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
            // ============================ End Delete Pasien ==============================
        });
    </script>
@endpush
