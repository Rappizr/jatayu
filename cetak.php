<h2 align="center">Laporan Pemakaian Perangkat Jatayu</h2>
<table border="1" cellspacing="0" cellpadding="5" width="100%">
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Perangkat</th>
                    <th>Tanggal pemakaian</th>
                    <th>Tanggal pengembalian</th>
                    <th>Status pemakaian</th>
                </tr>
                <?php
                include "koneksi.php";
                $i = 1;
                    $query = mysqli_query($koneksi, "SELECT*FROM pemakaian LEFT JOIN user on user.id_user = pemakaian.id_user LEFT JOIN perangkat on perangkat.id_perangkat = pemakaian.id_perangkat");
                    while($data = mysqli_fetch_array($query)){
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $data['nama']; ?></td>
                            <td><?php echo $data['nama_perangkat']; ?></td>
                            <td><?php echo $data['tanggal_pemakaian']; ?></td>
                            <td><?php echo $data['tanggal_pengembalian']; ?></td>
                            <td><?php echo $data['status_pemakaian']; ?></td>
                        </tr>
                    <?php 
                    }
                    ?>
            </table>
            <script>
                window.print();
                setTimeout(function(){
                    window.close();
                }, 100);
                    
               
            </script>
