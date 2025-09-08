<?php  
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Register ke Jatayu</title>
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-control {
            border-radius: 10px;
            transition: 0.3s;
        }
        .form-control:focus {
            border-color: #764ba2;
            box-shadow: 0 0 8px rgba(118, 75, 162, 0.5);
        }
        .btn-primary {
            background-color: #764ba2;
            border: none;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color: #5b3a8a;
        }
        .shake {
            animation: shake 0.3s;
        }
        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            50% { transform: translateX(5px); }
            75% { transform: translateX(-5px); }
            100% { transform: translateX(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 mt-5 p-4">
                    <div class="card-header text-center">
                        <h3 class="text-primary fw-bold"><i class="fa fa-user-plus"></i> Register Akun Jatayu</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        if(isset($_POST['register'])) {
                            $nama = $_POST['nama'];
                            $email = $_POST['email'];
                            $alamat = $_POST['alamat'];
                            $no_telephone = $_POST['no_telephone'];
                            $username = $_POST['username'];
                            $password = md5($_POST['password']);
                            $level = $_POST['level'];

                            $insert = mysqli_query($koneksi, "INSERT INTO user(nama,email,alamat,no_telephone,username,password,level) VALUES('$nama','$email','$alamat','$no_telephone','$username','$password','$level')");
                            
                            if($insert){
                                echo '<script>alert("Selamat, Register berhasil, silahkan login"); location.href="login.php"</script>';
                            } else {
                                echo '<script>alert("Register gagal, silahkan ulangi kembali.")</script>';
                            }
                        }
                        ?>
                        <form method="post" action="register.php" id="registerForm">
                            <div class="form-floating mb-3">
                                <input class="form-control" name="nama" required type="text" placeholder="Masukkan Nama Lengkap" />
                                <label>Nama Lengkap</label>   
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" name="email" required type="email" placeholder="Masukkan Email" />
                                <label>Email</label>  
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" name="no_telephone" required type="text" placeholder="Masukkan No. Telephone" />
                                <label>No. Telephone</label>   
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" name="alamat" required type="text" placeholder="Masukkan Alamat" />
                                <label>Alamat</label>   
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" name="username" required type="text" placeholder="Masukkan Username" />
                                <label>Username</label>   
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" name="password" required type="password" placeholder="Masukkan Password" />
                                <label>Password</label>
                            </div>
                            <div class="form-group mb-3">
                                <label class="small">Status</label>
                                <select name="level" class="form-control">
                                    <option>Pilih Status</option>
                                    <option value="pemakaian">Pemakaian</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <button class="btn btn-primary w-50 me-2" type="submit" name="register">Register</button>
                                <a class="btn btn-danger w-50" href="login.php">Login</a>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted">
                        &copy; 2025 Jatayu Perangkat
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("registerForm").addEventListener("submit", function(event) {
            let inputs = document.querySelectorAll("input[required]");
            let valid = true;

            inputs.forEach(function(input) {
                if (input.value.trim() === "") {
                    valid = false;
                    input.classList.add("shake", "border-danger");
                    setTimeout(() => input.classList.remove("shake", "border-danger"), 500);
                }
            });

            if (!valid) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>
