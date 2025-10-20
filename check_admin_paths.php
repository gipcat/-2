<?php
// check_admin_paths.php - 检查后台文件路径
echo "<h2>后台管理文件路径检查</h2>";

$admin_files = [
    'admin/index.php' => '后台首页',
    'admin/login.php' => '后台登录',
    'admin/dashboard.php' => '仪表盘',
    'admin/accounts.php' => '视频号管理',
    'admin/categories.php' => '分类管理',
    'admin/users.php' => '用户管理',
    'admin/messages.php' => '消息管理',
    'admin/settings.php' => '系统设置',
    'admin/analytics.php' => '数据分析',
    'admin/logout.php' => '退出登录'
];

$config_file = 'config/config.php';

echo "<h3>配置文件检查:</h3>";
if (file_exists($config_file)) {
    echo "<p style='color: green;'>✓ 主配置文件存在</p>";
    
    // 检查配置文件内容
    $config_content = file_get_contents($config_file);
    if (strpos($config_content, 'database.php') !== false) {
        echo "<p style='color: green;'>✓ 配置文件包含数据库连接</p>";
    } else {
        echo "<p style='color: red;'>✗ 配置文件可能不完整</p>";
    }
} else {
    echo "<p style='color: red;'>✗ 主配置文件不存在</p>";
}

echo "<h3>后台文件检查:</h3>";
foreach ($admin_files as $file => $desc) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ {$desc} ({$file}) - 存在</p>";
        
        // 检查文件内容
        $content = file_get_contents($file);
        $lines = explode("\n", $content);
        $first_lines = array_slice($lines, 0, 3);
        
        $has_config = false;
        $has_admin_check = false;
        
        foreach ($first_lines as $line) {
            if (strpos($line, 'config.php') !== false) {
                $has_config = true;
            }
            if (strpos($line, 'is_admin()') !== false || strpos($line, '!is_admin()') !== false) {
                $has_admin_check = true;
            }
        }
        
        if ($has_config) {
            echo "<p style='color: green; margin-left: 20px;'>✓ 包含配置文件引用</p>";
        } else {
            echo "<p style='color: red; margin-left: 20px;'>✗ 缺少配置文件引用</p>";
        }
        
        if ($has_admin_check) {
            echo "<p style='color: green; margin-left: 20px;'>✓ 包含权限检查</p>";
        } else {
            echo "<p style='color: orange; margin-left: 20px;'>⚠ 可能缺少权限检查</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ {$desc} ({$file}) - 不存在</p>";
    }
}

echo "<h3>包含文件检查:</h3>";
$include_files = [
    'admin/includes/sidebar.php' => '后台侧边栏',
    'includes/header.php' => '通用头部',
    'includes/footer.php' => '通用页脚'
];

foreach ($include_files as $file => $desc) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ {$desc} ({$file}) - 存在</p>";
    } else {
        echo "<p style='color: red;'>✗ {$desc} ({$file}) - 不存在</p>";
    }
}

echo "<h3>CSS/JS资源检查:</h3>";
$asset_files = [
    'assets/css/admin.css' => '后台CSS样式',
    'assets/js/admin.js' => '后台JavaScript'
];

foreach ($asset_files as $file => $desc) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ {$desc} ({$file}) - 存在</p>";
        
        // 测试URL访问
        $file_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/' . $file;
        echo "<p style='margin-left: 20px;'>访问测试: <a href='{$file_url}' target='_blank'>{$file_url}</a></p>";
    } else {
        echo "<p style='color: red;'>✗ {$desc} ({$file}) - 不存在</p>";
    }
}

// 提供修复建议
echo "<h3>修复建议:</h3>";
echo "<p>如果后台文件路径有问题，请确保：</p>";
echo "<ol>";
echo "<li>所有后台文件的第一行使用: <code>require_once '../config/config.php';</code></li>";
echo "<li>所有后台文件包含权限检查: <code>if (!is_admin()) { redirect('login.php'); }</code></li>";
echo "<li>CSS/JS资源使用相对路径: <code>../assets/css/admin.css</code></li>";
echo "<li>包含文件使用正确路径: <code>include 'includes/sidebar.php';</code></li>";
echo "</ol>";
?>