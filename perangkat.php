<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perangkat</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Styling untuk halaman */
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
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

        /* Header */
        .header-title {
            color: #4e73df;
            font-weight: bold;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        /* Card Styling */
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card-body {
            padding: 20px;
        }

        /* Table Styling */
        .table th {
            background-color: #4e73df;
            color: white;
        }
        .table-hover tbody tr:hover {
            background-color: #e2e6ea;
        }

        /* Button Styling */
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
                <i class="fa-brands fa-square-snapchat"></i> Perangkat
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <h1 class="header-title text-center">
            <i class="fas fa-desktop"></i> Daftar Perangkat
        </h1>

        <div class="card shadow-lg">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12"> 
                        <a href="?page=perangkat_tambah" class="btn btn-primary mb-3">
                            <i class="fas fa-plus"></i> Tambah Data
                        </a>       

                        <table class="table table-bordered table-hover" id="datatable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th >No</th>
                                    <th>Nama Kategori</th>
                                    <th>Nama Perangkat</th>
                                    <th>Serial Number</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                $query = mysqli_query($koneksi, "SELECT*FROM perangkat LEFT JOIN kategori on perangkat.id_kategori = kategori.id_kategori");
                                while($data = mysqli_fetch_array($query)){
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $data['kategori']; ?></td>
                                    <td><?php echo $data['nama_perangkat']; ?></td>
                                    <td><?php echo $data['serial_number']; ?></td>
                                    <td><?php echo $data['deskripsi']; ?></td>
                                    <td>
                                        <a href="?page=perangkat_ubah&&id=<?php echo $data['id_perangkat']; ?>" class="btn btn-info">
                                            <i class="fas fa-edit"></i> Ubah
                                        </a>
                                        <a onclick="return confirm('Apakah Anda yakin ingin menghapus perangkat ini?');" href="?page=perangkat_hapus&&id=<?php echo $data['id_perangkat']; ?>" class="btn btn-danger">
                                            <i class="fas fa-trash"></i> Hapus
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
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2025 Perangkat. All Rights Reserved.</p>
    </div>

    <!-- JavaScript Dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#datatable').DataTable(); // Initialize DataTables
        });
    </script>
<style>
    /* Adjust column width */
    th:nth-child(1), td:nth-child(1) { 
        width: 5%; 
        text-align: center;
    }
    th:nth-child(6), td:nth-child(6) { 
        width: 15%; 
        text-align: center;
        white-space: nowrap;
    }
</style>

</body>
</html>