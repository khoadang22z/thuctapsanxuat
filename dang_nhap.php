<?php
require_once "ket_noi.php";

$loi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $sql = "SELECT id, username, password, full_name FROM users WHERE username = :u LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([":u" => $username]);
    $user = $stmt->fetch();

    if ($user && ($password === trim($user["password"]) || password_verify($password, $user["password"]))) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["full_name"] ?: $user["username"];
        header("Location: trang_chu.php");
        exit;
    } else {
        $loi = "Sai tên đăng nhập hoặc mật khẩu.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Quản lý chi tiêu cá nhân</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 28px; border-radius: 8px; width: 340px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; text-align: center; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 9px; margin-top: 6px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; margin-top: 18px; padding: 10px; background: #0d6efd; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #0b5ed7; }
        .loi { color: #b02a37; background: #f8d7da; padding: 8px 10px; border-radius: 4px; margin-bottom: 12px; font-size: 14px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Đăng nhập</h2>
    <?php if ($loi !== ""): ?>
        <div class="loi"><?= htmlspecialchars($loi) ?></div>
    <?php endif; ?>
    <form method="POST">
        <label for="username">Tên đăng nhập</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Mật khẩu</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Đăng nhập</button>
    </form>
</div>
</body>
</html>