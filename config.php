<?php
session_start();

$db_host = getenv('DB_HOST') ?: 'localhost';          // Ví dụ: honeynail-server.mysql.database.azure.com
$db_user = getenv('DB_USER') ?: 'root';               // Ví dụ: adminweb
$db_pass = getenv('DB_PASS') ?: '';                   // Mật khẩu database trên Azure
$db_name = getenv('DB_NAME') ?: 'honeynail_db';

$conn = mysqli_init();
// Bật SSL khi kết nối tới Azure MySQL (nếu chạy localhost thì bỏ qua)
if ($db_host !== 'localhost') {
    mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);
    mysqli_real_connect($conn, $db_host, $db_user, $db_pass, $db_name, 3306, NULL, MYSQLI_CLIENT_SSL);
} else {
    mysqli_real_connect($conn, $db_host, $db_user, $db_pass, $db_name, 3306);
}

if (!$conn) {
    die("Lỗi kết nối cơ sở dữ liệu: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>
