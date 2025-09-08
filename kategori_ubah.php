<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Kategori Perangkat</title>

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
            <i class="fas fa-edit"></i> Ubah Kategori Perangkat
        </div>
        <div class="card-body">
            <form method="post">
                <?php
                    $id = $_GET['id'];
                    if (isset($_POST['submit'])) {
                        $kategori = $_POST['kategori'];
                        $query = mysqli_query($koneksi, "UPDATE kategori SET kategori='$kategori' WHERE id_kategori=$id");
                    
                        if ($query) {
                            echo '<script>
                                Swal.fire({
                                    icon: "success",
                                    title: "Berhasil!",
                                    text: "Kategori Berhasil Diperbarui.",
                                    timer: 2000,
                                    timerProgressBar: true,
                                    confirmButtonColor: "#4e73df"
                                }).then(() => {
                                    window.location.href = "?page=kategori";
                                });
                            </script>';
                        } else {
                            echo '<script>
                                Swal.fire({
                                    icon: "error",
                                    title: "Gagal!",
                                    text: "Kategori Gagal Diperbarui.",
                                    confirmButtonColor: "#d33"
                                });
                            </script>';
                        }
                    }

                    $query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori=$id");
                    $data = mysqli_fetch_array($query);
                ?>

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control" value="<?php echo $data['kategori']; ?>" name="kategori" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="?page=kategori" class="btn btn-danger">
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
