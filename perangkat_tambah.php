<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Perangkat</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Styling */
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #4e73df;
            color: white;
            font-weight: bold;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .btn {
            transition: 0.3s;
        }
        .btn:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-plus"></i> Tambah Perangkat
        </div>
        <div class="card-body">
            <form method="post">
                <?php
                    if (isset($_POST['submit'])) {
                        $id_kategori = $_POST['id_kategori'];
                        $nama_perangkat = $_POST['nama_perangkat'];
                        $serial_number = $_POST['serial_number'];
                        $deskripsi = $_POST['deskripsi'];

                        $query = mysqli_query($koneksi, "INSERT INTO perangkat(id_kategori, nama_perangkat, serial_number, deskripsi) 
                                                        VALUES ('$id_kategori', '$nama_perangkat', '$serial_number', '$deskripsi')");

                        if ($query) {
                            echo '<script>
                                Swal.fire({
                                    icon: "success",
                                    title: "Berhasil!",
                                    text: "Perangkat berhasil ditambahkan.",
                                    timer: 2000,
                                    timerProgressBar: true,
                                    confirmButtonColor: "#4e73df"
                                }).then(() => {
                                    window.location.href = "?page=perangkat";
                                });
                            </script>';
                        } else {
                            echo '<script>
                                Swal.fire({
                                    icon: "error",
                                    title: "Gagal!",
                                    text: "Perangkat gagal ditambahkan.",
                                    confirmButtonColor: "#d33"
                                });
                            </script>';
                        }
                    }
                ?>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-control" required>
                        <?php
                        $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                        while($kategori = mysqli_fetch_array($kat)) {
                        ?>
                        <option value="<?php echo $kategori['id_kategori']; ?>"><?php echo $kategori['kategori']; ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Perangkat</label>
                    <input type="text" class="form-control" name="nama_perangkat" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Serial Number</label>
                    <input type="text" class="form-control" name="serial_number" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="5" required></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="?page=perangkat" class="btn btn-danger">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary" name="submit" value="submit">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
