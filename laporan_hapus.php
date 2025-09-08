<?php
include 'koneksi.php'; // Pastikan file koneksi sudah benar

// Cek apakah parameter ID tersedia
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menghapus data berdasarkan id_pemakaian
    $query = "DELETE FROM pemakaian WHERE id_pemakaian = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        $execute = mysqli_stmt_execute($stmt);

        if ($execute) {
            echo "<script>
                alert('Data berhasil dihapus!');
                window.location.href = '?page=laporan';
            </script>";
        } else {
            echo "<script>
                alert('Gagal menghapus data.');
                window.location.href = '?page=laporan';
            </script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>
            alert('Terjadi kesalahan dalam query.');
            window.location.href = '?page=laporan';
        </script>";
    }
} else {
    echo "<script>
        alert('ID tidak ditemukan.');
        window.location.href = '?page=laporan';
    </script>";
}

mysqli_close($koneksi);
?>
