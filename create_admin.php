<?php
// create_admin.php - 创建管理员账号
require_once 'config/config.php';

if (!$db) {
    die('数据库连接失败');
}

$username = 'admin';
$email = 'admin@example.com';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // 检查是否已存在管理员账号
    $sql = "SELECT id FROM users WHERE username = :username OR role = 'admin'";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    if ($stmt->fetch()) {
        echo "<p style='color: orange;'>管理员账号已存在！</p>";
    } else {
        // 创建管理员账号
        $sql = "INSERT INTO users (username, email, password, role, status) 
                VALUES (:username, :email, :password, 'admin', 'active')";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>管理员账号创建成功！</p>";
            echo "<p><strong>用户名:</strong> $username</p>";
            echo "<p><strong>邮箱:</strong> $email</p>";
            echo "<p><strong>密码:</strong> $password</p>";
            echo "<p><strong>角色:</strong> 管理员</p>";
        } else {
            echo "<p style='color: red;'>创建失败</p>";
        }
    }
    
    // 显示所有管理员账号
    echo "<h3>当前管理员账号：</h3>";
    $sql = "SELECT id, username, email, role, status FROM users WHERE role = 'admin'";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($admins)) {
        echo "<p>没有找到管理员账号</p>";
    } else {
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>用户名</th><th>邮箱</th><th>角色</th><th>状态</th></tr>";
        foreach ($admins as $admin) {
            echo "<tr>";
            echo "<td>{$admin['id']}</td>";
            echo "<td>{$admin['username']}</td>";
            echo "<td>{$admin['email']}</td>";
            echo "<td>{$admin['role']}</td>";
            echo "<td>{$admin['status']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>错误: " . $e->getMessage() . "</p>";
}
?>