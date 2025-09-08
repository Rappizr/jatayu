<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Global Styles */
        body {
            background-color: #f9f9f9;
            font-family: 'Roboto', sans-serif;
        }
        h1, h4 {
            color: #4e73df;
        }

        /* Enhanced Dashboard Title */
        .dashboard-title {
            font-size: 2.5rem; /* Increase font size */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2); /* Add shadow effect */
            font-weight: bold; /* Make it bold */
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 8px;
            text-align: center;
        }
        .card:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.15);
        }

        /* Custom Colors */
        .bg-primary { background-color: #4e73df !important; }
        .bg-warning { background-color: #f6c23e !important; }
        .bg-dark { background-color: rgb(10, 10, 8) !important; }
        .bg-success { background-color: #1cc88a !important; }
        .bg-danger { background-color: #e74a3b !important; }

        .card-header { background-color: #4e73df; color: white; text-align: center; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4 dashboard-title">Dashboard</h1>
        <ol class="breadcrumb mb-4 text-center">
            <li class="breadcrumb-item active">Dashboard Overview</li>
        </ol>

        <!-- Combined Cards Section -->
        <div class="row justify-content-center mb-4">
            <div class="col-md-2 col-sm-6 mb-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h3><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategori")); ?></h3>
                        <p>Total Kategori</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 mb-4">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <h3><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM perangkat")); ?></h3>
                        <p>Total Perangkat</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 mb-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h3><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM perangkat_aktif")); ?></h3>
                        <p>Total Perangkat Aktif</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 mb-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h3><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM ulasan")); ?></h3>
                        <p>Total Ulasan</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 mb-4">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h3><?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM user")); ?></h3>
                        <p>Total User</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Information -->
        <div class="card mt-4">
            <div class="card-header">
                <h4>Informasi Pengguna</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <td width="200"><strong>Nama</strong></td>
                        <td width="1">:</td>
                        <td><?php echo $_SESSION['user']['nama']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Level User</strong></td>
                        <td>:</td>
                        <td><?php echo $_SESSION['user']['level']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Login</strong></td>
                        <td>:</td>
                        <td><?php echo date('d-m-y'); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Statistics -->
        <div class="card mt-4">
            <div class="card-header">
                <h4>Statistik Penggunaan</h4>
            </div>
            <div class="card-body">
                <canvas id="myChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Kategori', 'Perangkat', 'Perangkat Aktif', 'Ulasan', 'User '],
                datasets: [{
                    label: 'Total Data',
                    data: [
                        <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kategori")); ?>,
                        <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM perangkat")); ?>,
                        <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM perangkat_aktif")); ?>,
                        <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM ulasan")); ?>,
                        <?php echo mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM user")); ?>
                    ],
                    backgroundColor: ['#4e73df', '#343a40', '#f6c23e', '#1cc88a', '#e74a3b'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>