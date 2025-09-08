<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Perangkat Aktif</title>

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
            <i class="fas fa-edit"></i> Ubah Perangkat Aktif
        </div>
        <div class="card-body">
            <form method="post">
                <?php
                    $id = $_GET['id'];
                    if (isset($_POST['submit'])) {
                        $id_kategori = $_POST['id_kategori'];
                        $nama_perangkat_aktif = $_POST['nama_perangkat_aktif'];
                        $serial_number_aktif = $_POST['serial_number_aktif'];

                        $query = mysqli_query($koneksi, "UPDATE perangkat_aktif 
                                                        SET id_kategori='$id_kategori', 
                                                            nama_perangkat_aktif='$nama_perangkat_aktif', 
                                                            serial_number_aktif='$serial_number_aktif' 
                                                        WHERE id_perangkat_aktif=$id");

                        if ($query) {
                            echo '<script>
                                Swal.fire({
                                    icon: "success",
                                    title: "Berhasil!",
                                    text: "Perangkat aktif berhasil diubah.",
                                    timer: 2000,
                                    timerProgressBar: true,
                                    confirmButtonColor: "#4e73df"
                                }).then(() => {
                                    window.location.href = "?page=perangkat_aktif";
                                });
                            </script>';
                        } else {
                            echo '<script>
                                Swal.fire({
                                    icon: "error",
                                    title: "Gagal!",
                                    text: "Perangkat aktif gagal diubah.",
                                    confirmButtonColor: "#d33"
                                });
                            </script>';
                        }
                    }

                    $query = mysqli_query($koneksi, "SELECT * FROM perangkat_aktif WHERE id_perangkat_aktif=$id");
                    $data = mysqli_fetch_array($query);
                ?>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-control" required>
                        <?php
                        $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                        while ($kategori = mysqli_fetch_array($kat)) {
                        ?>
                        <option <?php if ($kategori['id_kategori'] == $data['id_kategori']) echo 'selected'; ?> 
                                value="<?php echo $kategori['id_kategori']; ?>"><?php echo $kategori['kategori']; ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Perangkat</label>
                    <input type="text" class="form-control" name="nama_perangkat_aktif" value="<?php echo $data['nama_perangkat_aktif']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Serial Number</label>
                    <input type="text" class="form-control" name="serial_number_aktif" value="<?php echo $data['serial_number_aktif']; ?>" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="?page=perangkat_aktif" class="btn btn-danger">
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
