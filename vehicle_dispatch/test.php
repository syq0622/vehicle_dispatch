<?php
/**
 * XX支队网上派车管理系统 - 测试页面
 */

require_once 'config.php';

echo "<h2>XX支队网上派车管理系统 - 环境检测</h2>";

// 1. 检查PHP版本
echo "<h3>1. PHP环境检测</h3>";
echo "PHP版本：" . PHP_VERSION . "<br>";
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    echo "✓ PHP版本符合要求<br>";
} else {
    echo "✗ PHP版本过低，需要7.4或更高版本<br>";
}

// 2. 检查MySQL连接
echo "<h3>2. 数据库连接检测</h3>";
try {
    $conn = getDBConnection();
    echo "✓ 数据库连接成功<br>";
    echo "服务器信息：" . $conn->server_info . "<br>";
    $conn->close();
} catch (Exception $e) {
    echo "✗ 数据库连接失败：" . $e->getMessage() . "<br>";
}

// 3. 检查必要的类
echo "<h3>3. 函数检测</h3>";
if (function_exists('password_hash')) {
    echo "✓ password_hash函数可用<br>";
} else {
    echo "✗ password_hash函数不可用<br>";
}

if (function_exists('mysqli_connect')) {
    echo "✓ mysqli扩展已安装<br>";
} else {
    echo "✗ mysqli扩展未安装<br>";
}

// 4. 检查目录权限
echo "<h3>4. 目录权限检测</h3>";
$dirs = ['uploads', 'exports'];
foreach ($dirs as $dir) {
    if (is_dir($dir)) {
        if (is_writable($dir)) {
            echo "✓ $dir 目录可写<br>";
        } else {
            echo "✗ $dir 目录不可写<br>";
        }
    } else {
        echo "✗ $dir 目录不存在<br>";
    }
}

// 5. 检查配置
echo "<h3>5. 配置检测</h3>";
echo "系统名称：" . SYSTEM_NAME . "<br>";
echo "管理员用户名：" . ADMIN_USERNAME . "<br>";
echo "默认密码：" . DEFAULT_PASSWORD . "<br>";

echo "<h3>6. 下一步操作</h3>";
echo "1. 如果以上检测全部通过，请访问 <a href='install.php'>install.php</a> 进行系统安装<br>";
echo "2. 安装完成后使用 admin/mz123456. 登录系统<br>";
echo "3. 根据需要修改 config.php 中的数据库配置<br>";

?>