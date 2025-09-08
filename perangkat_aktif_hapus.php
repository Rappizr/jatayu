<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM perangkat_aktif WHERE id_perangkat_aktif=$id");
?>
<script>
    alert('Hapus data berhasil');
    location.href = "index.php?page=perangkat_aktif";
</script>