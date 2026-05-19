<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("location: login.php");
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Khách Sạn</title>

    <!-- Kết nối CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>

        <h1>HỆ THỐNG QUẢN LÝ KHÁCH SẠN 1505</h1>

        <!-- Logout -->
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>

    </header>

    <div class="container">

        <div class="menu">

            <div class="card">
                <h2>Khách Hàng</h2>
                <p>Quản lý thông tin khách hàng</p>
                <a href="khach_hang/index.php">Truy cập</a>
            </div>

            <div class="card">
                <h2>Nhân Viên</h2>
                <p>Quản lý nhân viên khách sạn</p>
                <a href="nhan_vien/index.php">Truy cập</a>
            </div>

            <div class="card">
                <h2>Phòng</h2>
                <p>Quản lý danh sách phòng</p>
                <a href="phong/index.php">Truy cập</a>
            </div>

            <div class="card">
                <h2>Loại Phòng</h2>
                <p>Quản lý loại phòng khách sạn</p>
                <a href="loai_phong/index.php">Truy cập</a>
            </div>

            <div class="card">
                <h2>Đặt Phòng</h2>
                <p>Quản lý đặt phòng khách hàng</p>
                <a href="dat_phong/index.php">Truy cập</a>
            </div>

            <div class="card">
                <h2>Dịch Vụ</h2>
                <p>Quản lý dịch vụ khách sạn</p>
                <a href="dich_vu/index.php">Truy cập</a>
            </div>

            <div class="card">
                <h2>Chi Tiết Dịch Vụ</h2>
                <p>Quản lý sử dụng dịch vụ</p>
                <a href="chi_tiet_dich_vu/index.php">Truy cập</a>
            </div>

            <div class="card">
                <h2>Hóa Đơn</h2>
                <p>Quản lý hóa đơn thanh toán</p>
                <a href="hoa_don/index.php">Truy cập</a>
            </div>

            <div class="card">
                <h2>Thống Kê Doanh Thu</h2>
                <p>Xem báo cáo doanh thu</p>
                <a href="thong_ke_doanh_thu/index.php">Truy cập</a>
            </div>

        </div>

    </div>

    <footer>
    </footer>

</body>

</html>