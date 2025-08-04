@extends('frontend.page.auth.main')

@section('content')
    <div class="container-fluid py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 500px;">
            <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Riwayat Janji Temu</h5>
            <h1 class="display-4">Lihat Riwayat Janji Temu Anda</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="text-center py-4">
                            <h5 class="mb-0 text-black">Riwayat Janji Temu</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col" style="width: 5%;">No</th>
                                        <th scope="col" style="width: 15%;">Tanggal</th>
                                        <th scope="col">Keterangan</th>
                                        <th scope="col" style="width: 20%;">Nama Dokter</th>
                                        <th scope="col" style="width: 15%;">Status Verifikasi</th>
                                        <th scope="col" style="width: 10%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="appointment-table-body">
                                    <tr id="skeleton-row">
                                        <td colspan="6">
                                            <div class="dots-loader">
                                                <div></div>
                                                <div></div>
                                                <div></div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-center" id="pagination">
                            </ul>
                        </nav>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header bg-dark">
                    <h5 class="modal-title text-white" id="detailModalLabel">
                        <i class="bi bi-calendar-check-fill mr-2"></i> Detail Janji Temu
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center py-4" id="modal-loading-spinner">
                        <div class="dots-loader mb-3">
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>
                        <p class="text-muted">Memuat detail janji temu...</p>
                    </div>

                    <div id="detail-content" style="display: none;">
                        <div class="row mb-3 border-bottom pb-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-calendar-event-fill mr-2 text-dark"></i>
                                    <h6 class="mb-0 font-weight-bold">Tanggal</h6>
                                </div>
                                <p id="detail-tanggal" class="ml-4 text-muted"></p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-clock-fill mr-2 text-dark"></i>
                                    <h6 class="mb-0 font-weight-bold">Jam</h6>
                                </div>
                                <p id="detail-jam" class="ml-4 text-muted"></p>
                            </div>
                        </div>
                        <div class="row mb-3 border-bottom pb-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-person-fill mr-2 text-dark"></i>
                                    <h6 class="mb-0 font-weight-bold">Nama Dokter</h6>
                                </div>
                                <p id="detail-dokter" class="ml-4 text-muted"></p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-people-fill mr-2 text-dark"></i>
                                    <h6 class="mb-0 font-weight-bold">Nama Pasien</h6>
                                </div>
                                <p id="detail-pasien" class="ml-4 text-muted"></p>
                            </div>
                        </div>
                        <div class="row mb-3 border-bottom pb-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-house-fill mr-2 text-dark"></i>
                                    <h6 class="mb-0 font-weight-bold">Ruangan</h6>
                                </div>
                                <p id="detail-ruangan" class="ml-4 text-muted"></p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-info-circle-fill mr-2 text-dark"></i>
                                    <h6 class="mb-0 font-weight-bold">Keterangan</h6>
                                </div>
                                <p id="detail-keterangan" class="ml-4 text-muted"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-shield-lock-fill mr-2 text-dark"></i>
                                    <h6 class="mb-0 font-weight-bold">Status Verifikasi</h6>
                                </div>
                                <p id="detail-status" class="ml-4">
                                    <span class="badge" id="status-badge"></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary text-white" data-dismiss="modal">
                        <i class="bi bi-x-circle-fill mr-2"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal Detail -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const appointments = JSON.parse('{!! json_encode($dataHistory) !!}');
            const tableBody = document.getElementById('appointment-table-body');
            const pagination = document.getElementById('pagination');
            const rowsPerPage = 5;
            let currentPage = 1;
            const totalPages = Math.ceil(appointments.length / rowsPerPage);

            function displayTable(page) {
                if (page < 1) page = 1;
                if (page > totalPages) page = totalPages;
                currentPage = page;
                showLoading();
                setTimeout(() => {
                    const start = (page - 1) * rowsPerPage;
                    const end = start + rowsPerPage;
                    const paginatedItems = appointments.slice(start, end);
                    tableBody.innerHTML = '';
                    if (paginatedItems.length > 0) {
                        paginatedItems.forEach((appointment, index) => {
                            const globalIndex = start + index + 1;
                            const row = document.createElement('tr');

                            const noCell = document.createElement('th');
                            noCell.scope = 'row';
                            noCell.textContent = globalIndex;
                            row.appendChild(noCell);

                            const tanggalCell = document.createElement('td');
                            tanggalCell.textContent = appointment.tanggal;
                            row.appendChild(tanggalCell);

                            const keteranganCell = document.createElement('td');
                            keteranganCell.textContent = appointment.keterangan;
                            row.appendChild(keteranganCell);

                            const namaDokterCell = document.createElement('td');
                            namaDokterCell.textContent = appointment.nama_dokter;
                            row.appendChild(namaDokterCell);

                            const kategoriDokterCell = document.createElement('td');
                            const badge = document.createElement('span');
                            badge.classList.add('badge', 'bg-info', 'text-white');
                            badge.textContent = appointment.status_verif;
                            kategoriDokterCell.appendChild(badge);
                            row.appendChild(kategoriDokterCell);

                            // Kolom Aksi
                            const aksiCell = document.createElement('td');
                            const detailBtn = document.createElement('button');
                            detailBtn.classList.add('btn', 'btn-sm', 'btn-primary');
                            detailBtn.textContent = 'Detail';
                            detailBtn.addEventListener('click', function() {
                                fetchDetail(appointment.id);
                            });
                            aksiCell.appendChild(detailBtn);
                            row.appendChild(aksiCell);

                            tableBody.appendChild(row);
                        });
                    } else {
                        const noDataRow = document.createElement('tr');
                        const noDataCell = document.createElement('td');
                        noDataCell.colSpan = 6;
                        noDataCell.classList.add('text-center', 'py-5');
                        noDataCell.innerHTML = `
                    <div class="d-flex flex-column align-items-center py-3 animated-icon">
                        <i class="bi bi-calendar-x-fill fa-3x text-muted mb-3 no-data-icon"></i>
                        <h5 class="text-muted">Tidak ada Riwayat Janji Temu</h5>
                        <p class="text-muted mb-0 text-center">Anda belum memiliki janji temu yang terdaftar.</p>
                    </div>
                `;
                        noDataRow.appendChild(noDataCell);
                        tableBody.appendChild(noDataRow);
                    }
                    hideLoading();
                    renderPagination();
                }, 500);
            }

            function showLoading() {
                tableBody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center">
                    <div class="dots-loader">
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </td>
            </tr>
        `;
            }

            function hideLoading() {}

            function renderPagination() {
                pagination.innerHTML = '';
                if (totalPages <= 1) return;
                const prevLi = document.createElement('li');
                prevLi.classList.add('page-item');
                if (currentPage === 1) {
                    prevLi.classList.add('disabled');
                }
                const prevLink = document.createElement('a');
                prevLink.classList.add('page-link');
                prevLink.href = '#';
                prevLink.setAttribute('aria-label', 'Previous');
                prevLink.innerHTML = '&laquo;';
                prevLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (currentPage > 1) {
                        displayTable(currentPage - 1);
                    }
                });
                prevLi.appendChild(prevLink);
                pagination.appendChild(prevLi);

                const maxVisiblePages = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                let endPage = startPage + maxVisiblePages - 1;
                if (endPage > totalPages) {
                    endPage = totalPages;
                    startPage = Math.max(1, endPage - maxVisiblePages + 1);
                }

                if (startPage > 1) {
                    pagination.appendChild(createPageItem(1));
                    if (startPage > 2) {
                        pagination.appendChild(createEllipsis());
                    }
                }

                for (let i = startPage; i <= endPage; i++) {
                    pagination.appendChild(createPageItem(i));
                }

                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                        pagination.appendChild(createEllipsis());
                    }
                    pagination.appendChild(createPageItem(totalPages));
                }

                const nextLi = document.createElement('li');
                nextLi.classList.add('page-item');
                if (currentPage === totalPages) {
                    nextLi.classList.add('disabled');
                }
                const nextLink = document.createElement('a');
                nextLink.classList.add('page-link');
                nextLink.href = '#';
                nextLink.setAttribute('aria-label', 'Next');
                nextLink.innerHTML = '&raquo;';
                nextLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (currentPage < totalPages) {
                        displayTable(currentPage + 1);
                    }
                });
                nextLi.appendChild(nextLink);
                pagination.appendChild(nextLi);
            }

            function createPageItem(page) {
                const pageLi = document.createElement('li');
                pageLi.classList.add('page-item');
                if (page === currentPage) {
                    pageLi.classList.add('active');
                }
                const pageLink = document.createElement('a');
                pageLink.classList.add('page-link');
                pageLink.href = '#';
                pageLink.textContent = page;
                pageLink.setAttribute('aria-label', `Page ${page}`);
                pageLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    displayTable(page);
                });
                pageLi.appendChild(pageLink);
                return pageLi;
            }

            function createEllipsis() {
                const ellipsisLi = document.createElement('li');
                ellipsisLi.classList.add('page-item', 'disabled');
                const ellipsisSpan = document.createElement('span');
                ellipsisSpan.classList.add('page-link');
                ellipsisSpan.textContent = '...';
                ellipsisLi.appendChild(ellipsisSpan);
                return ellipsisLi;
            }

            // Fungsi fetch detail
            function fetchDetail(id) {
                const detailModal = $('#detailModal');
                const modalLoading = document.getElementById('modal-loading-spinner');
                const detailContent = document.getElementById('detail-content');

                modalLoading.style.display = 'block';
                detailContent.style.display = 'none';
                detailModal.modal('show');

                fetch("{{ url('/get-data-detail-janjitemu') }}/" + id)
                    .then(response => response.json())
                    .then(data => {
                        modalLoading.style.display = 'none';
                        detailContent.style.display = 'block';

                        document.getElementById('detail-tanggal').textContent = data.tanggal;
                        document.getElementById('detail-jam').textContent = data.jam_awal + " - " + data
                            .jam_akhir;
                        document.getElementById('detail-dokter').textContent = data.nama_dokter;
                        document.getElementById('detail-pasien').textContent = data.nama_pasien;
                        document.getElementById('detail-ruangan').textContent = data.nama_ruangan;
                        document.getElementById('detail-keterangan').textContent = data.keterangan;
                        document.getElementById('detail-status').innerHTML = `
                            <span class="badge bg-info text-white" id="status-badge">${data.status_verif}</span>
                        `;
                    })
                    .catch(error => {
                        modalLoading.style.display = 'none';
                        detailContent.style.display = 'block';
                        document.getElementById('detail-content').innerHTML = `
                            <div class="alert alert-danger">Gagal mengambil data.</div>
                        `;
                        console.error(error);
                    });
            }

            displayTable(currentPage);
        });
    </script>
    <style>
        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-15px);
            }

            60% {
                transform: translateY(-7px);
            }
        }

        .animated-icon {
            animation: bounce 2s infinite;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        .animated-text {
            animation: fadeIn 2s ease-in;
        }

        .animated-icon {
            color: #6c757d;
            transition: transform 0.3s, color 0.3s;
        }

        .animated-icon:hover {
            transform: scale(1.1);
            color: #495057;
        }

        .animated-text {
            font-size: 1.2rem;
            color: #6c757d;
            transition: color 0.3s;
        }

        .animated-text:hover {
            color: #495057;
        }

        .dots-loader {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .dots-loader div {
            width: 0.8rem;
            height: 0.8rem;
            margin: 0 0.2rem;
            background-color: #0d6efd;
            border-radius: 50%;
            animation: dots 1.4s infinite ease-in-out both;
        }

        .dots-loader div:nth-child(1) {
            animation-delay: -0.32s;
        }

        .dots-loader div:nth-child(2) {
            animation-delay: -0.16s;
        }

        @keyframes dots {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1);
            }
        }
    </style>
@endsection
