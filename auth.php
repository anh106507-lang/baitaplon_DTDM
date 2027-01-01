<?php
require_once 'config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'register') {
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass  = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $pass);

    if ($stmt->execute()) {
        $_SESSION['user_id']   = $stmt->insert_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['msg']       = "Đăng ký tài khoản thành công!";
    } else {
        $_SESSION['msg'] = "Email này đã được sử dụng!";
    }
    header("Location: index.php");
    exit;
}

if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($user = $res->fetch_assoc()) {
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['msg']       = "Đăng nhập thành công!";
        } else {
            $_SESSION['msg'] = "Sai mật khẩu!";
        }
    } else {
        $_SESSION['msg'] = "Không tìm thấy tài khoản với email này!";
    }
    header("Location: index.php");
    exit;
}

if ($action === 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
