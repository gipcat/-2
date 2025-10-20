<?php
// reset_admin_password.php - 重置管理员密码
require_once 'config/config.php';

if (!$db) {
    die('数据库连接失败');
}

$new_password = 'admin123'; // 新密码
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

try {
    $sql = "UPDATE users SET password = :password WHERE username = 'admin'";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':password', $hashed_password);
    
    if ($stmt->execute()) {
        echo "管理员密码重置成功！<br>";
        echo "新密码: <strong>admin123</strong><br>";
        echo "请立即删除此文件！";
    } else {
        echo "密码重置失败";
    }
} catch (PDOException $e) {
    echo "错误: " . $e->getMessage();
}
?>