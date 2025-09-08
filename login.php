<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login ke Jatayu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Style CSS sama seperti sebelumnya */
        body {
            background: linear-gradient(-45deg, #1e3c72, #2a5298, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            transition: all 0.4s ease;
            max-width: 400px;
            width: 90%;
            margin: auto;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .card-header {
            border-bottom: none;
            padding-bottom: 2rem;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff;
            padding: 15px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 16px;
            transform-origin: top left;
            width: 100%;
        }

        .input-group label {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            font-size: 16px;
        }

        .form-control:focus,
        .form-control:not(:placeholder-shown) {
            padding-top: 20px;
            padding-bottom: 10px;
        }

        .form-control:focus + label,
        .form-control:not(:placeholder-shown) + label {
            transform: translateY(-130%) scale(0.8);
            color: #fff;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
            outline: none;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(45deg, #6a11cb, #2575fc);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            width: 100%;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #5219c0, #1e6ffc);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 117, 252, 0.4);
        }

        .text-center a {
            color: #f8f9fa;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .text-center a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background: #ffcc00;
            transition: width 0.3s ease;
        }

        .text-center a:hover:after {
            width: 100%;
        }

        .card-footer {
            border-top: none;
            padding-top: 1.5rem;
            color: white;
        }

        .shake {
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            animation: fadeIn 1s ease-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card text-white">
            <div class="card-header text-center">
                <h3 class="mb-0">Login Akun Jatayu</h3>
            </div>
            <div class="card-body">
                <?php
               if(isset($_POST['login'])) {
                $username = $_POST['username'];
                $password = md5($_POST['password']);
                
                $data = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
                $cek = mysqli_num_rows($data);
                
                if($cek > 0) {
                    $_SESSION['user'] = mysqli_fetch_array($data);
                    echo '<script>
                        Swal.fire({
                        icon: "success",
                        title: "Berhasil!",
                        text: "Selamat datang di PT. Tujuh Delapan Sembilan Net.",
                        confirmButtonColor: "#4e73df",
                        timer: 3000,  // Tunggu 2 detik sebelum pindah halaman
                        timerProgressBar: true
                        }).then(() => {
                            window.location.href = "index.php";
                        });
                    </script>';
                } else {
                    echo '<script>
                        Swal.fire({
                            title: "Login Gagal!",
                            text: "Username atau password anda salah",
                            icon: "error",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    </script>';
                }
            }
            
                ?>
                <form method="post">
                    <div class="input-group">
                        <input class="form-control" id="inputusername" name="username" type="text" placeholder=" " required />
                        <label for="inputusername">Username</label>
                       
                    </div>
                    <div class="input-group">
                        <input class="form-control" id="inputPassword" name="password" type="password" placeholder=" " required />
                        <label for="inputPassword">Password</label>
                        <span class="input-icon password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <div class="d-grid">
                        <button class="btn btn-primary" type="submit" name="login">
                            Login
                        </button>
                    </div>
                </form>
                <div class="text-center mt-4">
                    <p>Belum punya akun? <a href="register.php">Buat akun di sini</a></p>
                </div>
            </div>
            <div class="card-footer text-center">
                &copy; 2025 Jatayu Perangkat.
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('inputPassword');
            const toggleIcon = document.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('.input-icon').style.color = 'white';
            });

            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.parentElement.querySelector('.input-icon').style.color = 'rgba(255, 255, 255, 0.7)';
                }
            });
        });
    </script>
</body>
</html>