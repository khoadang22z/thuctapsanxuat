<?php
require_once "ket_noi.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: dang_nhap.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];
$user_name = $_SESSION["user_name"] ?? "Người dùng";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ - Quản lý chi tiêu cá nhân</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; }
        .topbar { background: #1e293b; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #fff; text-decoration: none; background: #dc3545; padding: 7px 14px; border-radius: 4px; font-size: 14px; }
        .topbar a:hover { background: #bb2d3b; }
        .container { max-width: 900px; margin: 28px auto; padding: 0 16px; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 18px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .card h3 { margin: 0 0 8px; font-size: 15px; color: #475569; }
        .card p { margin: 0; font-size: 20px; font-weight: bold; color: #0f172a; }
    </style>
</head>
<body>
<div class="topbar">
    <div><strong>Quản lý chi tiêu cá nhân</strong> — Xin chào, <?= htmlspecialchars($user_name) ?></div>
    <a href="dang_xuat.php">Đăng xuất</a>
</div>

<div class="container">
    <h2>Tổng quan</h2>
    <p>Tài khoản đang hoạt động (ID: <?= $user_id ?>).</p>

    <div class="grid">
        <div class="card">
            <h3>Ví tiền (wallets)</h3>
            <p>Đang cập nhật</p>
        </div>
        <div class="card">
            <h3>Giao dịch (transactions)</h3>
            <p>Đang cập nhật</p>
        </div>
        <div class="card">
            <h3>Ngân sách (budgets)</h3>
            <p>Đang cập nhật</p>
        </div>
    </div>
</div>
</body>
</html>