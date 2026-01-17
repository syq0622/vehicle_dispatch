<?php
/**
 * XX支队网上派车管理系统 - 页面头部
 */

// 检查会话是否已启动
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

// 检查用户是否已登录
if (!isLoggedIn()) {
    redirect('../index.php');
}

// 获取当前用户信息
$current_user = getCurrentUser();
if (!$current_user) {
    redirect('../logout.php');
}

// 设置导航菜单
$nav_items = [];

switch ($current_user['level']) {
    case 1: // 一级账号
        $nav_items = [
            ['url' => '/vehicle_dispatch/admin/dashboard.php', 'title' => '控制面板'],
            ['url' => '/vehicle_dispatch/admin/applications.php', 'title' => '申请审批'],
            ['url' => '/vehicle_dispatch/admin/dispatch.php', 'title' => '车辆派遣'],
            ['url' => '/vehicle_dispatch/admin/return.php', 'title' => '回场管理'],
            ['url' => '/vehicle_dispatch/admin/summary.php', 'title' => '汇总分析'],
            ['url' => '/vehicle_dispatch/admin/vehicles.php', 'title' => '车辆管理'],
            ['url' => '/vehicle_dispatch/admin/drivers.php', 'title' => '驾驶员管理'],
            ['url' => '/vehicle_dispatch/admin/users.php', 'title' => '用户管理'],
            ['url' => '/vehicle_dispatch/admin/settings.php', 'title' => '系统设置'],
        ];
        //$dashboard_url = '/vehicle_dispatch/admin/dashboard.php';
        break;
        
    case 2: // 二级账号
        $nav_items = [
            ['url' => '/vehicle_dispatch/level2/dashboard.php', 'title' => '控制面板'],
            ['url' => '/vehicle_dispatch/level2/applications.php', 'title' => '申请审批'],
            ['url' => '/vehicle_dispatch/level2/applications_list.php', 'title' => '我的申请'],
            ['url' => '/vehicle_dispatch/level2/summary.php', 'title' => '申请汇总'],
        ];
        $dashboard_url = '/vehicle_dispatch/level2/dashboard.php';
        break;
        
    case 3: // 三级账号
        $nav_items = [
            ['url' => '/vehicle_dispatch/level3/dashboard.php', 'title' => '控制面板'],
            ['url' => '/vehicle_dispatch/level3/apply.php', 'title' => '申请用车'],
            ['url' => '/vehicle_dispatch/level3/applications.php', 'title' => '我的申请'],
        ];
        $dashboard_url = '/vehicle_dispatch/level3/dashboard.php';
        break;
}

// 获取当前页面URL
$current_page = basename($_SERVER['PHP_SELF']);
$current_url = $_SERVER['REQUEST_URI'];
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? '控制面板'; ?> - <?php echo SYSTEM_NAME; ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <?php if (isset($extra_css)): ?>
        <?php echo $extra_css; ?>
    <?php endif; ?>
</head>
<body>
    <!-- 头部 -->
    <header class="header">
        <div class="header-content">
            <h1><?php echo SYSTEM_NAME; ?></h1>
            <div class="header-right">
                <div class="user-info">
                    欢迎，<?php echo h($current_user['unit_name']); ?>
                    (<?php 
                        $level_names = ['', '一级账号', '二级账号', '三级账号'];
                        echo $level_names[$current_user['level']] ?? '未知级别';
                    ?>)
                </div>
                <a href="../logout.php" class="logout-btn">退出登录</a>
            </div>
        </div>
    </header>
    
    <!-- 导航栏 -->
    <nav class="navbar">
        <div class="nav-container">
            <ul class="nav-menu">
                <?php foreach ($nav_items as $item): ?>
                    <?php 
                        $is_active = false;
                       if(isset($item['url'])){
						   if(strpos($current_url,$item['url'])!=false){
                                $is_active = true;
                            }
                        }
                    ?>
                    <li>
                        <a href="<?php echo $item['url']; ?>" 
                           class="<?php echo $is_active ? 'active' : ''; ?>">
                            <?php echo $item['title']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
    
    <!-- 主内容区域 -->
    <div class="main-container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] ?? 'info'; ?>">
                <?php echo $_SESSION['message']; ?>
            </div>
            <?php 
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
            ?>
        <?php endif; ?>