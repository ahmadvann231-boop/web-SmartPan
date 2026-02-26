<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = $conn->query("SELECT * FROM tb_user WHERE username = '$username'");
    $akun = $sql->fetch_assoc();

    if ($akun) {
        if ($password == $akun['password'] || password_verify($password, $akun['password'])) {
            $_SESSION['id_user'] = $akun['id_user'];
            $_SESSION['nama']    = $akun['nama_lengkap'];
            $_SESSION['level']   = $akun['level'];
            $_SESSION['status']  = "login";

            echo "<script>alert('Login Berhasil!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Password Salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login SmartPan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins',sans-serif;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            overflow:hidden;
        }

        body::before{
            content:'';
            position:absolute;
            width:500px;
            height:500px;
            background:rgba(255,255,255,0.15);
            border-radius:50%;
            top:-150px;
            left:-150px;
            filter:blur(120px);
        }

        body::after{
            content:'';
            position:absolute;
            width:500px;
            height:500px;
            background:rgba(255,255,255,0.1);
            border-radius:50%;
            bottom:-150px;
            right:-150px;
            filter:blur(120px);
        }

        .box{
            position:relative;
            background:rgba(255,255,255,0.15);
            backdrop-filter: blur(20px);
            padding:55px 40px;
            border-radius:25px;
            width:400px;
            text-align:center;
            box-shadow:0 25px 60px rgba(0,0,0,0.3);
            color:white;
        }

        .logo img{
            width:130px;
            height:130px;
            border-radius:50%;
            object-fit:cover;
            border:4px solid white;
            box-shadow:0 10px 30px rgba(0,0,0,0.4);
        }

        /* Nama SMARTPAN besar & tegas */
        .brand{
            margin-top:15px;
            font-size:28px;
            font-weight:700;
            letter-spacing:2px;
        }

        .subtitle{
            font-size:14px;
            opacity:0.9;
            margin-bottom:25px;
        }

        input{
            width:100%;
            padding:14px;
            margin:10px 0;
            border-radius:10px;
            border:none;
            outline:none;
        }

        input:focus{
            box-shadow:0 0 0 2px #ffffffaa;
        }

        button{
            width:100%;
            padding:14px;
            margin-top:10px;
            background:white;
            color:#4f46e5;
            border:none;
            border-radius:10px;
            font-weight:600;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#e0e7ff;
            transform:translateY(-2px);
        }
    </style>
</head>

<body>
    <div class="box">

        <div class="logo">
            <img src="epn.jpeg" alt="Logo SmartPan">
        </div>

        <div class="brand">SMARTPAN</div>
        <div class="subtitle">Sistem Kasir Modern & Profesional</div>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">LOGIN</button>
        </form>

    </div>
</body>
</html>