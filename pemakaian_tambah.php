<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pemakaian Perangkat</title>
    
    <!-- Link ke CSS jika diperlukan -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.css" rel="stylesheet">

    <!-- Tambahkan SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <h1 class="mt-4"><i class="fas fa-laptop-code"></i> Tambah Pemakaian Perangkat</h1>
    <div class="card shadow-lg border-0 rounded-lg">
        <div class="card-body">
            <form method="post">
                <?php
                    if(isset($_POST['submit'])){
                        $id_perangkat = $_POST['id_perangkat'];
                        $id_user = $_SESSION['user']['id_user'];  
                        $tanggal_pemakaian = $_POST['tanggal_pemakaian'];
                        $tanggal_pengembalian = $_POST['tanggal_pengembalian'];
                        $lokasi = $_POST['lokasi'];
                        $status_pemakaian = $_POST['status_pemakaian'];

                        $query = mysqli_query($koneksi, "INSERT INTO pemakaian(id_perangkat, id_user, tanggal_pemakaian, tanggal_pengembalian, lokasi, status_pemakaian) 
                                                         VALUES('$id_perangkat','$id_user','$tanggal_pemakaian','$tanggal_pengembalian','$lokasi','$status_pemakaian')");
                        
                        if ($query) {
                            echo '<script>
                                window.onload = function() {
                                    Swal.fire({
                                        icon: "success",
                                        title: "Berhasil!",
                                        text: "Perangkat Berhasil Dipinjam.",
                                        timer: 2000,
                                        timerProgressBar: true,
                                        confirmButtonColor: "#4e73df"
                                    }).then(() => {
                                        window.location.href = "?page=pemakaian";
                                    });
                                };
                            </script>';
                        } else {
                            echo '<script>
                                window.onload = function() {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Gagal!",
                                        text: "Perangkat gagal Dipinjam.",
                                        confirmButtonColor: "#d33"
                                    });
                                };
                            </script>';
                        }
                    }
                ?>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-microchip"></i> Pilih Perangkat</label>
                    <select name="id_perangkat" id="id_perangkat" class="form-control" required>
                        <option value="">-- Pilih Perangkat --</option>
                        <?php
                        $perangkat_query = mysqli_query($koneksi, "SELECT * FROM perangkat");
                        while ($perangkat = mysqli_fetch_array($perangkat_query)) {
                            echo '<option value="'.$perangkat['id_perangkat'].'" data-serial="'.$perangkat['serial_number'].'">'
                                .$perangkat['nama_perangkat'].'</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-barcode"></i> Serial Number</label>
                    <input type="text" id="serial_number" class="form-control" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-calendar-alt"></i> Tanggal Pemakaian</label>
                    <input type="date" class="form-control" name="tanggal_pemakaian" required>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-calendar-check"></i> Tanggal Pengembalian</label>
                    <input type="date" class="form-control" name="tanggal_pengembalian" required>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-map-marker-alt"></i> Lokasi</label>
                    <textarea name="lokasi" rows="3" class="form-control" placeholder="Masukkan lokasi penggunaan" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-tasks"></i> Status Pemakaian</label>
                    <select class="form-control" name="status_pemakaian" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="dipakai">Dipakai</option>
                        <option value="dikembalikan">Dikembalikan</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary" name="submit" value="submit">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="?page=pemakaian" class="btn btn-danger">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

    <script>
        // JavaScript untuk menampilkan serial number tanpa submit ulang
        document.getElementById('id_perangkat').addEventListener('change', function() {
            let serialNumber = this.options[this.selectedIndex].getAttribute('data-serial');
            document.getElementById('serial_number').value = serialNumber || '';
        });
    </script>
</body>

</html>
