<?php
include 'database.php'; // Đảm bảo đường dẫn đúng

$user = 'admin';
$pass = 'Admin@1234';
// Tạo chuỗi mã hóa chuẩn (hash)
$hashed_password = password_hash($pass, PASSWORD_DEFAULT);

$sql = "UPDATE admins SET password = ? WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hashed_password, $user);

if ($stmt->execute()) {
    echo "Cập nhật mật khẩu Hash thành công! Bây giờ bạn có thể đăng nhập bằng Admin@123";
} else {
    echo "Lỗi: " . $conn->error;
}
?>