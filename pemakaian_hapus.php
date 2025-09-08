<?php
include 'koneksi.php'; // Pastikan file koneksi sudah disertakan

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Pastikan ID berupa angka untuk keamanan

    $query = mysqli_query($koneksi, "DELETE FROM pemakaian WHERE id_pemakaian=$id");

    if ($query) {
        echo "<script>
            alert('Hapus data berhasil');
            location.href = 'index.php?page=pemakaian';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
            location.href = 'index.php?page=pemakaian';
        </script>";
    }
} else {
    echo "<script>
        alert('ID tidak ditemukan!');
        location.href = 'index.php?page=pemakaian';
    </script>";
}
?>
