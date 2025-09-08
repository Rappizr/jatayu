<h1 class="mt-4 mb-4 text-primary">
    <i class="sb-nav-link-icon"><i class="fas fa-book"></i> Laporan Pemakaian Perangkat
</h1>
<div class="card shadow-lg">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="mb-3">
                    <a href="cetak.php" target="_blank" class="btn btn-primary">
                        <i class="fa fa-print"></i> Cetak Data
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="datatable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>User</th>
                                <th>Perangkat</th>
                                <th>Serial Number</th>
                                <th>Tanggal pemakaian</th>
                                <th>Tanggal pengembalian</th>
                                <th>Lokasi</th>
                                <th>Status pemakaian</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $query = mysqli_query($koneksi, "SELECT * FROM pemakaian 
                                LEFT JOIN user on user.id_user = pemakaian.id_user 
                                LEFT JOIN perangkat on perangkat.id_perangkat = pemakaian.id_perangkat");
                            while($data = mysqli_fetch_array($query)){
                            ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td><?php echo $data['nama_perangkat']; ?></td>
                                <td><?php echo $data['serial_number']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($data['tanggal_pemakaian'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($data['tanggal_pengembalian'])); ?></td>
                                <td><?php echo $data['lokasi']; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $data['status_pemakaian'] == 'Dikembalikan' ? 'success' : 'warning'; ?>">
                                        <?php echo $data['status_pemakaian']; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-danger btn-sm delete-btn" data-id="<?php echo $data['id_pemakaian']; ?>">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <?php 
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS tambahan -->
<style>
    .table th {
        background-color: #4e73df;
        color: white;
        vertical-align: middle;
    }
    .badge {
        font-size: 0.875rem;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
    }
    .card {
        border: none;
        margin-bottom: 1.5rem;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(78, 115, 223, 0.05);
    }
</style>

<!-- Tambahkan jQuery sebelum script lain -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Tambahkan DataTables -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<!-- Tambahkan SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Inisialisasi DataTables
    $('#datatable').DataTable({
        responsive: true,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        order: [[0, 'asc']],
        columnDefs: [{
            targets: -1,
            orderable: false
        }]
    });

    // Event delegation untuk tombol hapus agar tetap berfungsi dengan DataTables
    $(document).on('click', '.delete-btn', function() {
        let id = $(this).data('id');

        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Apakah Anda yakin ingin menghapus data ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?page=laporan_hapus&id=' + id;
            }
        });
    });
});
</script>
