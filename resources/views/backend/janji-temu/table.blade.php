<table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_janji_temu">
    <thead>
        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
            <th class="w-10px pe-2">#</th>
            <th class="min-w-150px">Pasien</th>
            <th class="min-w-200px">Tanggal</th>
            <th class="min-w-125px">Jam Awal</th>
            <th class="min-w-125px">Jam Akhir</th>
            <th class="min-w-125px">Dokter</th>
            <th class="min-w-125px">Ruangan</th>
            <th class="min-w-200px">Keterangan</th>
            <th class="min-w-200px">Status Verifikasi</th>
            @canany(['janji-temu.verif', 'janji-temu.show'])
                <th class="text-center min-w-350px">Aksi</th>
            @endcanany
        </tr>
    </thead>
    <tbody class="text-gray-600 fw-semibold">
        <!-- DataTables will populate this tbody -->
    </tbody>
</table>
