<?php
// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "jatayu");

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Mengambil ID dari URL
$id = $_GET['id'] ?? null;
$sukses = false; // Untuk mengecek apakah penyimpanan berhasil

// Jika form disubmit
if (isset($_POST['submit'])) {
    $port = json_encode($_POST['port'] ?? []);
    $deskripsi_port = json_encode($_POST['deskripsi_port'] ?? []);
    $mode = json_encode($_POST['mode'] ?? []);
    $vlan = json_encode($_POST['vlan'] ?? []);

    $query = mysqli_query($koneksi, "UPDATE details SET port='$port', deskripsi_port='$deskripsi_port', mode='$mode', vlan='$vlan' WHERE id_details=$id");

    // Cek apakah berhasil
    if ($query) {
        $sukses = true;
    }
}

// Mengambil data dari database
$query = mysqli_query($koneksi, "SELECT * FROM details WHERE id_details=$id");
$data = mysqli_fetch_array($query);

$port = json_decode($data['port'] ?? '[]', true);
$deskripsi_port = json_decode($data['deskripsi_port'] ?? '[]', true);
$mode = json_decode($data['mode'] ?? '[]', true);
$vlan = json_decode($data['vlan'] ?? '[]', true);

// Ambil nama perangkat dari tabel perangkat_aktif
$nama_perangkat = '';
if ($data['id_perangkat_aktif']) {
    $serial_query = mysqli_query($koneksi, "SELECT nama_perangkat_aktif FROM perangkat_aktif WHERE id_perangkat_aktif = '{$data['id_perangkat_aktif']}'");
    if ($serial_row = mysqli_fetch_array($serial_query)) {
        $nama_perangkat = $serial_row['nama_perangkat_aktif'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details Perangkat</title>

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
            <i class="fas fa-edit"></i> Details Perangkat
        </div>
        <div class="card-body">
            <form method="post" id="detailsForm">
                <table class="table table-bordered" id="detailsTable">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Nama Perangkat</th>
                            <th>Port</th>
                            <th>Deskripsi Port</th>
                            <th>Mode</th>
                            <th>VLAN</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rowspan = max(1, count($port)); ?>
                        <?php for ($i = 0; $i < $rowspan; $i++): ?>
                            <tr>
                                <?php if ($i === 0): ?>
                                    <td rowspan="<?= $rowspan ?>" class="align-middle text-center">
                                        <input type="text" class="form-control text-center" value="<?= $nama_perangkat ?>" readonly>
                                    </td>
                                <?php endif; ?>
                                <td><input type="text" name="port[]" value="<?= $port[$i] ?? '' ?>" class="form-control"></td>
                                <td><textarea name="deskripsi_port[]" rows="2" class="form-control"><?= $deskripsi_port[$i] ?? '' ?></textarea></td>
                                <td><input type="text" name="mode[]" value="<?= $mode[$i] ?? '' ?>" class="form-control"></td>
                                <td><textarea name="vlan[]" rows="2" class="form-control"><?= $vlan[$i] ?? '' ?></textarea></td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>

                <!-- Tombol Tambah Baris di Tengah -->
                <div class="text-center my-3">
                    <button type="button" id="addRow" class="btn btn-success">
                        <i class="fas fa-plus"></i> Tambah Baris
                    </button>
                </div>

                <!-- Tombol Kembali & Simpan -->
                <div class="d-flex justify-content-between">
                    <a href="?page=perangkat_aktif" class="btn btn-danger">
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const detailsTable = document.querySelector('#detailsTable tbody');
    const addRowButton = document.getElementById('addRow');

    addRowButton.addEventListener('click', () => {
        const newRow = `
            <tr>
                <td></td>
                <td><input type="text" name="port[]" class="form-control"></td>
                <td><textarea name="deskripsi_port[]" rows="2" class="form-control"></textarea></td>
                <td><input type="text" name="mode[]" class="form-control"></td>
                <td><textarea name="vlan[]" rows="2" class="form-control"></textarea></td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button>
                </td>
            </tr>`;
        detailsTable.insertAdjacentHTML('beforeend', newRow);
    });

    detailsTable.addEventListener('click', (e) => {
        if (e.target.closest('.remove-row')) {
            e.target.closest('tr').remove();
        }
    });

    <?php if ($sukses): ?>
        Swal.fire({
            icon: "success",
            title: "Berhasil!",
            text: "Data berhasil disimpan.",
            timer: 2000,
            timerProgressBar: true,
            confirmButtonColor: "#4e73df"
        });
    <?php endif; ?>
});
</script>

</body>
</html>
