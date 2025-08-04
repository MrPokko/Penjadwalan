<table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_pasiens">
    <thead>
        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
            <th class="w-10px pe-2">#</th>
            <th class="min-w-175px">Nama Pasien</th>
            <th class="min-w-175px">NIK</th>
            <th class="min-w-125px">Jenis Kelamin</th>
            <th class="min-w-125px">Tanggal Lahir</th>
            <th class="min-w-175px">No HP</th>
            <th class="min-w-175px">Alamat</th>
            <th class="min-w-175px">Email</th>
            <th class="min-w-175px">Dibuat Pada</th>
            @canany(['pasien.edit', 'pasien.delete'])
                <th class="text-center min-w-200px">Aksi</th>
            @endcanany
        </tr>
    </thead>
    <tbody class="text-gray-600 fw-semibold">
        <!-- DataTables will populate this tbody -->
    </tbody>
</table>
