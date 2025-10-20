<?php
require_once 'config/config.php';

// 检查是否已经安装
if ($db && check_database_tables($db)) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// 处理安装请求
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 读取SQL文件
        $sql_file = __DIR__ . '/sql/install.sql';
        if (!file_exists($sql_file)) {
            throw new Exception('安装文件不存在');
        }
        
        $sql = file_get_contents($sql_file);
        if (!$sql) {
            throw new Exception('无法读取安装文件');
        }
        
        // 分割SQL语句并执行
        $queries = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($queries as $query) {
            if (!empty($query)) {
                $db->exec($query);
            }
        }
        
        $success = '系统安装成功！';
        
    } catch (Exception $e) {
        $error = '安装失败: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>系统安装 - <?php echo SITE_NAME; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'PingFang SC', 'Microsoft YaHei', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .install-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }
        
        .install-container h1 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .install-container p {
            margin-bottom: 30px;
            color: #666;
            line-height: 1.6;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background: #0056b3;
        }
        
        .requirements {
            text-align: left;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .requirements h3 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .requirements ul {
            list-style: none;
        }
        
        .requirements li {
            padding: 5px 0;
            color: #666;
        }
        
        .requirements .check {
            color: #28a745;
            margin-right: 8px;
        }
        
        .requirements .cross {
            color: #dc3545;
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <h1>系统安装</h1>
        <p>欢迎安装 <?php echo SITE_NAME; ?> 系统</p>
        
        <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
            <br><br>
            <a href="index.php" class="btn">进入网站</a>
        </div>
        <?php else: ?>
        
        <div class="requirements">
            <h3>系统要求检查</h3>
            <ul>
                <li>
                    <?php if (version_compare(PHP_VERSION, '7.4.0') >= 0): ?>
                    <span class="check">✓</span> PHP 7.4+ (当前: <?php echo PHP_VERSION; ?>)
                    <?php else: ?>
                    <span class="cross">✗</span> PHP 7.4+ (当前: <?php echo PHP_VERSION; ?>)
                    <?php endif; ?>
                </li>
                <li>
                    <?php if (extension_loaded('pdo_mysql')): ?>
                    <span class="check">✓</span> PDO MySQL 扩展
                    <?php else: ?>
                    <span class="cross">✗</span> PDO MySQL 扩展
                    <?php endif; ?>
                </li>
                <li>
                    <?php if (is_writable(__DIR__ . '/uploads')): ?>
                    <span class="check">✓</span> uploads 目录可写
                    <?php else: ?>
                    <span class="cross">✗</span> uploads 目录可写
                    <?php endif; ?>
                </li>
                <li>
                    <?php if ($db): ?>
                    <span class="check">✓</span> 数据库连接正常
                    <?php else: ?>
                    <span class="cross">✗</span> 数据库连接失败
                    <?php endif; ?>
                </li>
            </ul>
        </div>
        
        <?php if ($db): ?>
        <form method="post">
            <button type="submit" class="btn">开始安装</button>
        </form>
        <?php else: ?>
        <p style="color: #dc3545;">请先配置数据库连接，然后刷新页面</p>
        <?php endif; ?>
        
        <?php endif; ?>
    </div>
</body>
</html>