<?php
// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "jatayu");

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Ambil ID dari URL
$id = $_GET['id'] ?? null;
$sukses = false; // Untuk SweetAlert

// Proses form ketika tombol submit ditekan
if (isset($_POST['submit'])) {
    $id_perangkat = $_POST['id_perangkat'];
    $id_user = $_SESSION['user']['id_user'];
    $ulasan = $_POST['ulasan'];
    $rating = $_POST['rating'];

    $query = mysqli_query($koneksi, "UPDATE ulasan SET id_perangkat='$id_perangkat', ulasan='$ulasan', rating='$rating' WHERE id_ulasan=$id");

    if ($query) {
        $sukses = true; // Berhasil simpan data
    }
}

// Ambil data dari database berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM ulasan WHERE id_ulasan=$id");
$data = mysqli_fetch_array($query);

// Ambil daftar perangkat untuk dropdown
$perangkat_list = mysqli_query($koneksi, "SELECT * FROM perangkat");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Ulasan</title>

    <!-- Bootstrap & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
            max-width: 700px;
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
    <h1 class="mb-4 text-center">Ubah Ulasan Perangkat</h1>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-edit"></i> Form Ubah Ulasan
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Perangkat</label>
                    <select name="id_perangkat" class="form-control">
                        <?php while ($perangkat = mysqli_fetch_array($perangkat_list)) { ?>
                            <option value="<?= $perangkat['id_perangkat']; ?>"
                                <?= ($data['id_perangkat'] == $perangkat['id_perangkat']) ? 'selected' : ''; ?>>
                                <?= $perangkat['nama_perangkat']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ulasan</label>
                    <textarea name="ulasan" rows="4" class="form-control"><?= $data['ulasan']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rating</label>
                    <select name="rating" class="form-control">
                        <option value="">Pilih Rating</option>
                        <?php for ($i = 1; $i <= 10; $i++) { ?>
                            <option value="<?= $i; ?>" <?= ($data['rating'] == $i) ? 'selected' : ''; ?>>
                                <?= $i; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Tombol Simpan & Kembali -->
                <div class="d-flex justify-content-between">
                    <a href="?page=ulasan" class="btn btn-danger">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" name="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SweetAlert Notifikasi & Redirect -->
<?php if ($sukses): ?>
    <script>
        Swal.fire({
            icon: "success",
            title: "Berhasil!",
            text: "Data Ulasan Berhasil Diubah.",
            confirmButtonColor: "#4e73df",
            timer: 2000,  // Tunggu 2 detik sebelum pindah halaman
            timerProgressBar: true
        }).then(() => {
            window.location.href = "?page=ulasan"; // Redirect ke ulasan.php
        });
    </script>
<?php endif; ?>

</body>
</html>
