<table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_ruangan">
    <thead>
        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
            <th class="w-10px pe-2">#</th>
            <th class="min-w-200px">Nama Ruangan</th>
            <th class="min-w-200px">Nama Dokter</th>
            @canany(['ruangan.edit', 'ruangan.delete'])
                <th class="text-center min-w-300px">Aksi</th>
            @endcanany
        </tr>
    </thead>
    <tbody class="text-gray-600 fw-semibold">
        <!-- DataTables will populate this tbody -->
    </tbody>
</table>
