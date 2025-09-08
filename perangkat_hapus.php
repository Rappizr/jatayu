<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM perangkat WHERE id_perangkat=$id");
?>
<script>
    alert('Hapus data berhasil');
    location.href = "index.php?page=perangkat";
</script>