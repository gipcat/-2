<?php
// fix_admin_paths.php - 批量修复后台文件路径
echo "<h2>批量修复后台文件路径</h2>";

$files_to_fix = [
    'admin/accounts.php',
    'admin/categories.php',
    'admin/users.php',
    'admin/messages.php',
    'admin/settings.php',
    'admin/analytics.php'
];

foreach ($files_to_fix as $file) {
    if (!file_exists($file)) {
        echo "<p style='color: red;'>✗ {$file} - 文件不存在，跳过</p>";
        continue;
    }
    
    $content = file_get_contents($file);
    $lines = explode("\n", $content);
    
    // 检查第一行
    if (count($lines) > 0) {
        $first_line = $lines[0];
        
        if (strpos($first_line, 'require_once') !== false && strpos($first_line, 'config.php') !== false) {
            // 检查路径是否正确
            if (strpos($first_line, '../config/config.php') === false) {
                // 修复路径
                $lines[0] = "<?php\n// {$file} - 修复路径\nrequire_once '../config/config.php';";
                
                // 重新写入文件
                file_put_contents($file, implode("\n", $lines));
                echo "<p style='color: green;'>✓ {$file} - 路径已修复</p>";
            } else {
                echo "<p style='color: green;'>✓ {$file} - 路径正确</p>";
            }
        } else {
            // 添加正确的引入
            array_unshift($lines, "<?php\n// {$file}\nrequire_once '../config/config.php';");
            file_put_contents($file, implode("\n", $lines));
            echo "<p style='color: green;'>✓ {$file} - 添加配置文件引入</p>";
        }
    }
}

echo "<h3>修复完成！</h3>";
echo "<p>请测试后台管理功能是否正常。</p>";
echo "<p><a href='admin/'>访问后台</a></p>";
?>