<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemakaian Perangkat</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }
        .container {
            flex: 1;
        }
         /* Navbar Styling */
         .navbar {
            background-color: #4e73df;
            color: white;
            padding: 0;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            width: 100%;
            padding: 0.5rem 1rem;
        }
        .navbar > .container {
            max-width: 100%;
            padding: 0;
            margin: 0;
        }
        .header-title {
            color: #4e73df;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
            font-weight: bold;
        }
        .table th {
            background-color: #4e73df;
            color: white;
        }
        .table-hover tbody tr:hover {
            background-color: #e2e6ea;
        }
        .btn {
            margin-right: 5px;
            transition: 0.3s;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        .modal-content {
            border-radius: 10px;
        }
         /* Footer Styling */
         .footer {
            background-color: #4e73df;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: 20px;
            width: 100%;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="sb-nav-link-icon"><i class="fa-brands fa-teamspeak"></i> pemakaian Perangkat
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="header-title text-center mb-4">
            <i class="fas fa-desktop"></i> Daftar Pemakaian Perangkat
        </h1>
        <div class="card shadow-lg">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <a href="?page=pemakaian_tambah" class="btn btn-primary mb-3">
                            <i class="fas fa-plus"></i> Tambah Pemakaian
                        </a>
                        <table class="table table-bordered table-hover" id="datatable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>User</th>
                                    <th>Perangkat</th>
                                    <th>Serial Number</th>
                                    <th>Tanggal Pemakaian</th>
                                    <th>Tanggal Pengembalian</th>
                                    <th>Lokasi</th>
                                    <th>Status Pemakaian</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                $query = mysqli_query($koneksi, "SELECT * FROM pemakaian 
                                    LEFT JOIN user on user.id_user = pemakaian.id_user 
                                    LEFT JOIN perangkat on perangkat.id_perangkat = pemakaian.id_perangkat 
                                    WHERE pemakaian.id_user=" . $_SESSION['user']['id_user']);
                                while ($data = mysqli_fetch_array($query)) {
                                ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $data['nama']; ?></td>
                                    <td><?= $data['nama_perangkat']; ?></td>
                                    <td><?= $data['serial_number']; ?></td>
                                    <td><?= $data['tanggal_pemakaian']; ?></td>
                                    <td><?= $data['tanggal_pengembalian']; ?></td>
                                    <td><?= $data['lokasi']; ?></td>
                                    <td><?= $data['status_pemakaian']; ?></td>
                                    <td class="text-center">
                                        <?php if ($data['status_pemakaian'] != 'dikembalikan') { ?>
                                            <a href="?page=pemakaian_ubah&&id=<?= $data['id_pemakaian']; ?>" class="btn btn-info btn-sm">
                                                <i class="fas fa-edit"></i> Ubah
                                            </a>
                                            <a href="pemakaian_hapus.php?id=<?= $data['id_pemakaian']; ?>" 
                                            class="btn btn-danger btn-sm" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>

                                        <?php } ?>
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

    <div class="footer">
        <p>&copy; 2025 Pemakaian Perangkat. All Rights Reserved.</p>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            let table = $('#datatable').DataTable();
        });
    </script>
     <style>
    /* Adjust column width */
    th:nth-child(1), td:nth-child(1) { 
        width: 5%; 
        text-align: center;
    }
   
</style>
</body>
</html>