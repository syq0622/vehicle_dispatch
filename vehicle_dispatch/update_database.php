<?php
/**
 * XX支队网上派车管理系统 - 数据库更新脚本
 * 
 * 用于在现有数据库基础上添加必要的字段
 */

require_once 'config.php';

$conn = getDBConnection();

// 检查并添加字段
echo "开始检查数据库结构...<br>";

// 1. 为applications表添加contact_phone字段
$result = $conn->query("SHOW COLUMNS FROM applications LIKE 'contact_phone'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE applications ADD COLUMN contact_phone VARCHAR(20) DEFAULT NULL");
    echo "✓ 添加contact_phone字段到applications表<br>";
} else {
    echo "✓ contact_phone字段已存在<br>";
}

// 2. 为applications表添加route字段
$result = $conn->query("SHOW COLUMNS FROM applications LIKE 'route'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE applications ADD COLUMN route VARCHAR(255) DEFAULT NULL");
    echo "✓ 添加route字段到applications表<br>";
} else {
    echo "✓ route字段已存在<br>";
}

// 3. 为applications表添加task字段
$result = $conn->query("SHOW COLUMNS FROM applications LIKE 'task'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE applications ADD COLUMN task VARCHAR(255) DEFAULT NULL");
    echo "✓ 添加task字段到applications表<br>";
} else {
    echo "✓ task字段已存在<br>";
}

// 4. 为applications表添加out_mileage字段
$result = $conn->query("SHOW COLUMNS FROM applications LIKE 'out_mileage'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE applications ADD COLUMN out_mileage INT DEFAULT NULL");
    echo "✓ 添加out_mileage字段到applications表<br>";
} else {
    echo "✓ out_mileage字段已存在<br>";
}

// 5. 创建daily_duty表（如果不存在）
$conn->query("CREATE TABLE IF NOT EXISTS daily_duty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    duty_date DATE NOT NULL,
    duty_officer VARCHAR(50) DEFAULT NULL,
    weather VARCHAR(20) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_date (duty_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo "✓ 创建daily_duty表<br>";

// 6. 为dispatch_orders表添加route字段
$result = $conn->query("SHOW COLUMNS FROM dispatch_orders LIKE 'route'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE dispatch_orders ADD COLUMN route VARCHAR(255) DEFAULT NULL");
    echo "✓ 添加route字段到dispatch_orders表<br>";
} else {
    echo "✓ route字段已存在<br>";
}

// 7. 为dispatch_orders表添加start_end_location字段（如果不存在）
$result = $conn->query("SHOW COLUMNS FROM dispatch_orders LIKE 'start_end_location'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE dispatch_orders ADD COLUMN start_end_location VARCHAR(255) DEFAULT NULL");
    echo "✓ 添加start_end_location字段到dispatch_orders表<br>";
} else {
    echo "✓ start_end_location字段已存在<br>";
}

echo "<br>数据库更新完成！";

$conn->close();
?>