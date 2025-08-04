<table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_jadwal_dokter">
    <thead>
        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
            <th class="w-10px pe-2">#</th>
            <th class="min-w-200px">Dokter</th>
            <th class="min-w-200px">Jam Awal</th>
            <th class="min-w-200px">Jam Akhir</th>
            <th class="min-w-200px">Ruangan</th>
            <th class="min-w-200px">Maksimal Pasien</th>
            <th class="min-w-200px">Status Jadwal</th>
            @canany(['jadwal-dokter.edit', 'jadwal-dokter.delete'])
                <th class="text-center min-w-250px">Aksi</th>
            @endcanany
        </tr>
    </thead>
    <tbody class="text-gray-600 fw-semibold">
        <!-- DataTables will populate this tbody -->
    </tbody>
</table>
