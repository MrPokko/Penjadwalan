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
                        Jadwal Dokter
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
                        <li class="breadcrumb-item text-muted">Jadwal Dokter</li>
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
                                <input type="text" id="jadwal_dokter_search" data-kt-jadwal-dokter-filter="search"
                                    class="form-control form-control-solid w-250px ps-13" placeholder="Cari..." />
                            </div>
                            <!--end::Search-->
                        </div>
                        <!--end::Card title-->
                        <!--begin::Card toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Toolbar-->
                            <div class="d-flex justify-content-end" data-kt-jadwal-dokter-toolbar="base">
                                <!--begin::Add pasien-->
                                @can('jadwal-dokter.create')
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_add_jadwal_dokter">
                                        <i class="ki-duotone ki-plus fs-2"></i> Tambah Jadwal Dokter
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
                        <div id="jadwal_dokter_table">
                            @include('backend.jadwal-dokter.table')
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
    @can('jadwal-dokter.create')
        @include('backend.jadwal-dokter.create')
    @endcan
    @can('jadwal-dokter.edit')
        @include('backend.jadwal-dokter.edit')
    @endcan
@endsection

@push('customScripts')
    <script>
        $(document).ready(function() {

            // ============================ Start Load data form ==============================
            function loadRuangan(selector, selectedRuanganId = null) {
                $.ajax({
                    url: '{{ route('ruangan-lengkap.data') }}',
                    type: 'GET',
                    success: function(data) {
                        let ruanganSelect = $(selector);
                        ruanganSelect.empty();
                        ruanganSelect.append('<option value="">Pilih Ruangan</option>');
                        $.each(data, function(index, ruangan) {
                            ruanganSelect.append('<option value="' + ruangan.id + '">' + ruangan
                                .nama_ruangan + ' - ' + ruangan.kategori_dokter + ' - ' + ruangan.nama_dokter +
                                '</option>');
                        });
                        if (selectedRuanganId) {
                            ruanganSelect.val(selectedRuanganId).trigger('change');
                        }
                    }
                });
            }

            $('#kt_modal_add_jadwal_dokter').on('show.bs.modal', function() {
                loadRuangan('#id_ruangan');
            });
            // ============================ End Load data form ==============================

            // ============================ Start DataTable ==============================
            var table = $('#kt_table_jadwal_dokter').DataTable({
                processing: true,
                serverSide: true,
                order: [
                    [1, 'asc']
                ],
                ajax: '{{ route('jadwal-dokter.index') }}',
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
                        data: 'jam_awal',
                        name: 'jam_awal'
                    },
                    {
                        data: 'jam_akhir',
                        name: 'jam_akhir'
                    },
                    {
                        data: 'nama_ruangan',
                        name: 'nama_ruangan'
                    },
                    {
                        data: 'maksimal_pasien',
                        name: 'maksimal_pasien'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('#jadwal_dokter_search').on('keyup', function() {
                table.search(this.value).draw();
            });
            // ============================ End DataTable ==============================

            // ============================ Start Reset Form ==============================
            function resetForm(form) {
                $(form)[0].reset();
                $(form).find('input[name="id_jadwal_dokter"]').val('');
                $(form).find('select').val('').trigger('change');
                $('.is-invalid').removeClass('is-invalid');
                $('.text-danger').remove();
            }

            function clearValidationErrors(form) {
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.text-danger').remove();
            }
            // ============================ End Reset Form ==============================

            // ============================ Start Tempus Dominus Timepicker ==============================
            $(document).ready(function() {
                function initTimePicker(elementId) {
                    const timePicker = document.getElementById(elementId);

                    new tempusDominus.TempusDominus(timePicker, {
                        useCurrent: false,
                        display: {
                            viewMode: "clock",
                            buttons: {
                                close: true,
                                clear: true,
                            },
                            components: {
                                useTwentyfourHour: true,
                                decades: false,
                                year: false,
                                month: false,
                                date: false,
                                hours: true,
                                minutes: true,
                            },
                        },
                        localization: {
                            format: 'HH:mm',
                        },
                        stepping: 15,
                    });

                }
                initTimePicker("jam_awal");
                initTimePicker("jam_akhir");
            });
            // ============================ End Tempus Dominus Timepicker ==============================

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
                        $('#kt_modal_add_jadwal_dokter').modal('hide');
                        resetForm('#kt_modal_add_jadwal_dokter_form');
                    }
                });
            });
            // ============================ End Action Cancel Add ==============================


            // ============================ Start Tambah Jadwal Dokter ==============================
            $('#kt_modal_add_jadwal_dokter_form').on('submit', function(e) {
                e.preventDefault();
                var url = '{{ route('jadwal-dokter.store') }}';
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
                                $('#kt_modal_add_jadwal_dokter').modal('hide');
                                table.ajax.reload();
                                resetForm('#kt_modal_add_jadwal_dokter_form');
                            },
                            error: function(xhr) {
                                if (xhr.status === 422) {
                                    var errors = xhr.responseJSON.errors;
                                    $('.text-danger').remove();

                                    $.each(errors, function(key, value) {
                                        var element = form.find('[name="' +
                                            key + '"]');
                                        console.log(element);
                                        element.addClass('is-invalid');

                                        if (element.is('select')) {
                                            element.next().after(
                                                '<div class="text-danger">' +
                                                value[0] + '</div>');
                                        } else if (element.parent().hasClass('input-group')) {
                                            element.parent().after(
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
                var editUrl = '{{ route('jadwal-dokter.edit', ':id') }}'.replace(':id', id);

                $.ajax({
                    type: 'GET',
                    url: editUrl,
                    success: function(response) {
                        $('#edit_id_jadwal_dokter').val(response.id);
                        $('#edit_maksimal_pasien').val(response.maksimal_pasien);
                        $('#edit_status').trigger('change').val(response.status)
                            .trigger('change');

                        function initTimePickerEdit(elementId, response) {
                            var timeValue = response[elementId];
                            if (timeValue) {
                                var formattedTime = moment(timeValue, 'HH:mm:ss').format(
                                    'HH:mm');
                                $("#edit_" + elementId + "_input").val(formattedTime);
                            }

                            const timePicker = document.getElementById("edit_" + elementId +
                                "_input");
                            new tempusDominus.TempusDominus(timePicker, {
                                useCurrent: false,
                                display: {
                                    viewMode: "clock",
                                    buttons: {
                                        close: true,
                                        clear: true,
                                    },
                                    components: {
                                        useTwentyfourHour: true,
                                        decades: false,
                                        year: false,
                                        month: false,
                                        date: false,
                                        hours: true,
                                        minutes: true,
                                    },
                                },
                                localization: {
                                    format: 'HH:mm',
                                },
                                stepping: 15,
                            });
                        }


                        initTimePickerEdit("jam_awal", response);
                        initTimePickerEdit("jam_akhir", response);
                        // end time picker edit
                        $('#kt_modal_edit_jadwal_dokter_form').attr('action',
                            '{{ route('jadwal-dokter.update', ':id') }}'.replace(':id',
                                response
                                .id));
                        loadRuangan('#edit_id_ruangan', response.id_ruangan);
                        $('#kt_modal_edit_jadwal_dokter').modal('show');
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
                        $('#kt_modal_edit_jadwal_dokter').modal('hide');
                        resetForm('#kt_modal_edit_jadwal_dokter_form');
                    }
                });
            });
            // ============================ End Cancel Edit ==============================

            // ============================ Start Edit Pasien ==============================
            $('#kt_modal_edit_jadwal_dokter_form').on('submit', function(e) {
                e.preventDefault();
                var id_jadwal_dokter = $('#edit_id_jadwal_dokter').val();
                var url = '{{ route('jadwal-dokter.update', ':id') }}'.replace(':id', id_jadwal_dokter);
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
                                $('#kt_modal_edit_jadwal_dokter').modal('hide');
                                table.ajax.reload();
                                resetForm('#kt_modal_edit_jadwal_dokter_form');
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
                                        } else if (element.parent().hasClass('input-group')) {
                                            element.parent().after(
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
                            url: '{{ route('jadwal-dokter.destroy', ':id') }}'.replace(
                                ':id', id),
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
                                    text: 'Error ketika menghapus data.'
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
