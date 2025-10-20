<?php
// check_admin.php - 检查管理员账号
require_once 'config/config.php';

if (!$db) {
    die('数据库连接失败');
}

try {
    $sql = "SELECT id, username, email, role, status, created_at FROM users WHERE username = 'admin' OR role = 'admin'";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $admin_users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>管理员账号检查</h2>";
    
    if (empty($admin_users)) {
        echo "<p style='color: red;'>未找到管理员账号！</p>";
        echo "<p>正在创建管理员账号...</p>";
        
        // 创建管理员账号
        $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@example.com', :password, 'admin')";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':password', $hashed_password);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>管理员账号创建成功！</p>";
            echo "<p>用户名: <strong>admin</strong></p>";
            echo "<p>密码: <strong>admin123</strong></p>";
        }
    } else {
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>用户名</th><th>邮箱</th><th>角色</th><th>状态</th><th>创建时间</th></tr>";
        foreach ($admin_users as $user) {
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td>{$user['username']}</td>";
            echo "<td>{$user['email']}</td>";
            echo "<td>{$user['role']}</td>";
            echo "<td>{$user['status']}</td>";
            echo "<td>{$user['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (PDOException $e) {
    echo "错误: " . $e->getMessage();
}
?>