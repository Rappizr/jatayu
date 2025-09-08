<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perangkat Aktif</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
         /* Fullscreen Styling */
         body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }
        .container {
            flex: 1;
        }
        
        /* Navbar */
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

        /* Header */
        .header-title {
            color: #4e73df;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
            font-weight: bold;
        }

        /* Table Styling */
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

        /* Modal Styling */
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

   <!-- Navbar -->
   <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fa-brands fa-discord"></i> Perangkat Aktif
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <h1 class="header-title text-center mb-4">
            <i class="fas fa-desktop"></i> Daftar Perangkat Aktif
        </h1>

        <div class="card shadow-lg rounded-3">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-4">
                    <a href="?page=perangkat_aktif_tambah" class="btn btn-primary px-4 py-2">
                        <i class="fas fa-plus"></i> Tambah Data
                    </a>
                </div>
                <table class="table table-bordered table-hover" id="datatable">
                    <thead>
                        <tr>
                            <th >No</th>
                            <th>Nama Kategori</th>
                            <th>Nama Perangkat</th>
                            <th>Serial Number</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $query = mysqli_query($koneksi, "
                        SELECT perangkat_aktif.*, kategori.kategori, details.id_details 
                        FROM perangkat_aktif 
                        LEFT JOIN kategori ON perangkat_aktif.id_kategori = kategori.id_kategori
                        LEFT JOIN details ON perangkat_aktif.id_perangkat_aktif = details.id_perangkat_aktif
                        ");
                        while($data = mysqli_fetch_array($query)){
                        ?>
                        <tr id="row-<?php echo $data['id_perangkat_aktif']; ?>">
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $data['kategori']; ?></td>
                            <td><?php echo $data['nama_perangkat_aktif']; ?></td>
                            <td><?php echo $data['serial_number_aktif']; ?></td>
                            <td>
                                <a href="?page=perangkat_aktif_ubah&&id=<?php echo $data['id_perangkat_aktif']; ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-edit"></i> Ubah
                                </a>
                                <a onclick="return confirm('apakah anda yakin');" href="?page=perangkat_aktif_hapus&&id=<?php echo $data['id_perangkat_aktif']; ?>" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                                <a href="?page=details&&id=<?php echo $data['id_details']; ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-info-circle"></i> Details
                                </a>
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

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2025 Perangkat Aktif. All Rights Reserved.</p>
    </div>

    <!-- JavaScript Dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#datatable').DataTable();
        });
    </script>
<style>
    /* Adjust column width */
    th:nth-child(1), td:nth-child(1) { 
        width: 5%; 
        text-align: center;
    }
    th:nth-child(5), td:nth-child(5) { 
        width: 15%; 
        text-align: center;
        white-space: nowrap;
    }
</style>

</body>
</html>