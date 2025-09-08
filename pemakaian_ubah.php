<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemakaian Perangkat</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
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
            <i class="fas fa-tasks"></i> Pemakaian Perangkat
        </div>
        <div class="card-body">
            <form method="post">
                <?php
                $id = $_GET['id'];
                if (isset($_POST['submit'])) {
                    $id_perangkat = $_POST['id_perangkat'];
                    $id_user = $_SESSION['user']['id_user'];
                    $tanggal_pemakaian = $_POST['tanggal_pemakaian'];
                    $tanggal_pengembalian = $_POST['tanggal_pengembalian'];
                    $lokasi = $_POST['lokasi'];
                    $status_pemakaian = $_POST['status_pemakaian'];
                    $query = mysqli_query($koneksi, "UPDATE pemakaian SET id_perangkat='$id_perangkat', tanggal_pemakaian='$tanggal_pemakaian', tanggal_pengembalian='$tanggal_pengembalian', lokasi='$lokasi', status_pemakaian='$status_pemakaian' WHERE id_pemakaian=$id");

                    if ($query) {
                        echo '<script>
                            Swal.fire({
                                icon: "success",
                                title: "Berhasil!",
                                text: "Berhasil Mengembalikan Perangkat, Tolong Beri Ulasan perangkat Kami.",
                                timer: 2000,
                                timerProgressBar: true,
                                confirmButtonColor: "#4e73df"
                            }).then(() => {
                                window.location.href = "?page=pemakaian";
                            });
                        </script>';
                    } else {
                        echo '<script>
                            Swal.fire({
                                icon: "error",
                                title: "Gagal!",
                                text: "Gagal Mengembalikan Perangkat.",
                                confirmButtonColor: "#d33"
                            });
                        </script>';
                    }
                }
               
                $query = mysqli_query($koneksi, "SELECT * FROM pemakaian WHERE id_pemakaian=$id");
                $data = mysqli_fetch_array($query);
                ?>

                <div class="mb-3">
                    <label class="form-label">Perangkat</label>
                    <select name="id_perangkat" class="form-control" required>
                        <?php
                        $result_perangkat = mysqli_query($koneksi, "SELECT * FROM perangkat");
                        while ($row = mysqli_fetch_array($result_perangkat)) {
                        ?>
                        <option value="<?php echo $row['id_perangkat']; ?>" <?php if ($row['id_perangkat'] == $data['id_perangkat']) echo 'selected'; ?>>
                            <?php echo $row['nama_perangkat']; ?>
                        </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Serial Number</label>
                    <?php
                    $serial_number = '';
                    if ($data['id_perangkat']) {
                        $serial_query = mysqli_query($koneksi, "SELECT serial_number FROM perangkat WHERE id_perangkat = '{$data['id_perangkat']}'");
                        if ($serial_row = mysqli_fetch_array($serial_query)) {
                            $serial_number = $serial_row['serial_number'];
                        }
                    }
                    ?>
                    <input type="text" class="form-control" value="<?php echo $serial_number; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pemakaian</label>
                    <input type="date" class="form-control" value="<?php echo $data['tanggal_pemakaian']; ?>" name="tanggal_pemakaian" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pengembalian</label>
                    <input type="date" class="form-control" value="<?php echo $data['tanggal_pengembalian']; ?>" name="tanggal_pengembalian">
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <textarea name="lokasi" class="form-control" rows="3" required><?php echo $data['lokasi']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Pemakaian</label>
                    <select class="form-control" name="status_pemakaian" required>
                        <option value="">Pilih Status</option>
                        <option value="dipakai" <?php if ($data['status_pemakaian'] == 'dipakai') echo 'selected'; ?>>Dipakai</option>
                        <option value="dikembalikan" <?php if ($data['status_pemakaian'] == 'dikembalikan') echo 'selected'; ?>>Dikembalikan</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="?page=pemakaian" class="btn btn-danger">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
