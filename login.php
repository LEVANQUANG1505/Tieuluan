<?php

session_start();

include "config.php";

if (isset($_POST['login'])) {
    $ten_dang_nhap = $_POST['ten_dang_nhap'];
    $mat_khau = $_POST['mat_khau'];

    $sql = "SELECT * FROM nhan_vien
            WHERE ten_dang_nhap='$ten_dang_nhap'
            AND mat_khau='$mat_khau'
            AND trang_thai = 1";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['admin'] = $row['ho_ten'];
        $_SESSION['vai_tro'] = $row['vai_tro'];

        header("location: index.php");
    } else {
        $error = "Sai tài khoản hoặc mật khẩu";
    }
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .login-box {
            width: 350px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #0d6efd;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #084298;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>

</head>

<body>

    <div class="login-box">

        <h2>ĐĂNG NHẬP HỆ THỐNG</h2>

        <?php
        if (isset($error)) {
            echo "<div class='error'>$error</div>";
        }
        ?>

        <form method="POST">

            <input type="text" name="ten_dang_nhap" placeholder="Tên đăng nhập" required>

            <input type="password" name="mat_khau" placeholder="Mật khẩu" required>

            <button type="submit" name="login">
                Đăng nhập
            </button>

        </form>

    </div>

</body>

</html>