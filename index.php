<?php
require_once 'config/config.php';

// 检查数据库表是否存在，如果不存在则引导安装
if ($db && !check_database_tables($db)) {
    header('Location: install.php');
    exit;
}

// 获取热门视频号
$featured_accounts = [];
if ($db) {
    try {
        $sql = "SELECT va.*, c.name as category_name, u.username 
                FROM video_accounts va 
                LEFT JOIN categories c ON va.category_id = c.id 
                LEFT JOIN users u ON va.user_id = u.id 
                WHERE va.status = 'approved' 
                ORDER BY va.views_count DESC, va.likes_count DESC 
                LIMIT 12";
        
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $featured_accounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // 记录错误但不中断页面显示
        error_log("Database error in index.php: " . $e->getMessage());
    }
}

// 获取分类
$categories = $db ? get_categories($db) : [];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo SITE_DESCRIPTION; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>
    <!-- 头部导航 -->
    <header class="header">
        <nav class="navbar">
            <div class="nav-brand">
                <a href="<?php echo SITE_URL; ?>"><?php echo SITE_NAME; ?></a>
            </div>
            <ul class="nav-menu">
                <li><a href="<?php echo SITE_URL; ?>">首页</a></li>
                <?php foreach ($categories as $category): ?>
                <li><a href="frontend/category.php?id=<?php echo $category['id']; ?>"><?php echo $category['name']; ?></a></li>
                <?php endforeach; ?>
                <li><a href="frontend/search.php">搜索</a></li>
            </ul>
            <div class="nav-user">
                <?php if (is_logged_in()): ?>
                    <a href="frontend/user/dashboard.php">个人中心</a>
                    <a href="frontend/user/logout.php">退出</a>
                <?php else: ?>
                    <a href="frontend/user/login.php">登录</a>
                    <a href="frontend/user/register.php">注册</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <!-- 主要内容 -->
    <main class="main">
        <!-- 搜索区域 -->
        <section class="search-section">
            <div class="container">
                <h1>发现优质视频号</h1>
                <p class="subtitle">精选各类视频号，一键扫码关注</p>
                <form action="frontend/search.php" method="get" class="search-form">
                    <input type="text" name="q" placeholder="搜索视频号、分类或标签..." class="search-input">
                    <button type="submit" class="search-btn">搜索</button>
                </form>
            </div>
        </section>

        <!-- 热门推荐 -->
        <section class="featured-section">
            <div class="container">
                <h2>热门推荐</h2>
                <?php if (!empty($featured_accounts)): ?>
                <div class="accounts-grid" id="accounts-grid">
                    <?php foreach ($featured_accounts as $account): ?>
                    <div class="account-card">
                        <div class="account-header">
                            <img src="uploads/logos/<?php echo $account['logo'] ?: 'default-logo.png'; ?>" 
                                 alt="<?php echo htmlspecialchars($account['account_name']); ?>" 
                                 class="account-logo"
                                 onerror="this.src='assets/images/default-logo.png'">
                            <h3 class="account-name"><?php echo htmlspecialchars($account['account_name']); ?></h3>
                        </div>
                        <p class="account-desc"><?php echo mb_substr($account['account_desc'], 0, 100); ?>...</p>
                        <div class="account-meta">
                            <span class="category"><?php echo $account['category_name']; ?></span>
                            <span class="views"><?php echo $account['views_count']; ?> 浏览</span>
                        </div>
                        <div class="account-actions">
                            <a href="frontend/detail.php?id=<?php echo $account['id']; ?>" class="btn btn-primary">查看详情</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <p>暂无视频号数据</p>
                    <?php if (is_logged_in()): ?>
                    <a href="frontend/user/submit.php" class="btn btn-primary">提交第一个视频号</a>
                    <?php else: ?>
                    <a href="frontend/user/register.php" class="btn btn-primary">注册账号开始提交</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- 分类浏览 -->
        <section class="categories-section">
            <div class="container">
                <h2>分类浏览</h2>
                <?php if (!empty($categories)): ?>
                <div class="categories-grid">
                    <?php foreach ($categories as $category): ?>
                    <a href="frontend/category.php?id=<?php echo $category['id']; ?>" class="category-card">
                        <h3><?php echo $category['name']; ?></h3>
                        <p><?php echo $category['description']; ?></p>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <p>暂无分类数据</p>
                </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <!-- 页脚 -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>