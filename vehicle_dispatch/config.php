<?php
/**
 * XX支队网上派车管理系统 - 数据库配置文件
 * 
 * 该配置文件兼容XAMPP和宝塔环境
 * 使用前请根据实际情况修改数据库连接参数
 */

// 数据库配置
define('DB_HOST', 'localhost');     // 数据库主机地址
define('DB_USER', 'root');          // 数据库用户名（XAMPP默认为root，宝塔根据实际情况修改）
define('DB_PASS', '');              // 数据库密码（XAMPP默认为空，宝塔根据实际情况修改）
define('DB_NAME', 'vehicle_dispatch'); // 数据库名称

// 创建数据库连接
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // 检查连接
    if ($conn->connect_error) {
        die("数据库连接失败: " . $conn->connect_error);
    }
    
    // 设置字符集
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// 系统配置
define('SYSTEM_NAME', '梅州支队网上派车管理系统');
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'mz123456.');
define('DEFAULT_PASSWORD', '123456');

// 账号级别
define('LEVEL_ONE', 1);    // 一级账号（admin）
define('LEVEL_TWO', 2);    // 二级账号
define('LEVEL_THREE', 3);  // 三级账号

// 审批状态
define('STATUS_PENDING', 0);      // 待审批
define('STATUS_APPROVED', 1);     // 已批准
define('STATUS_REJECTED', 2);     // 已拒绝
define('STATUS_CANCELLED', 3);    // 已撤回

// 注册开关（一级账号可以在后台控制）
define('REGISTRATION_ENABLED', true);
?>