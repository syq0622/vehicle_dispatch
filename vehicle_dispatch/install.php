<?php
/**
 * XX支队网上派车管理系统 - 数据库安装脚本
 * 
 * 首次使用时请访问此文件创建数据库和表结构
 */

require_once 'config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// 检查连接
if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}

// 创建数据库
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql) === TRUE) {
    echo "数据库创建成功或已存在<br>";
} else {
    die("创建数据库失败: " . $conn->error);
}

// 选择数据库
$conn->select_db(DB_NAME);

// 创建用户表
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    unit_name VARCHAR(100) NOT NULL,
    unit_phone VARCHAR(20),
    level INT NOT NULL COMMENT '1=一级, 2=二级, 3=三级',
    parent_id INT DEFAULT NULL COMMENT '上级ID（用于三级->二级, 二级->一级）',
    status INT DEFAULT 1 COMMENT '1=启用, 0=禁用',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_level (level),
    INDEX idx_parent (parent_id),
    FOREIGN KEY (parent_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql_users) === TRUE) {
    echo "用户表创建成功<br>";
} else {
    echo "创建用户表失败: " . $conn->error . "<br>";
}

// 创建车辆信息表
$sql_vehicles = "CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_number VARCHAR(20) NOT NULL UNIQUE COMMENT '车牌号',
    vehicle_type VARCHAR(10) NOT NULL COMMENT '车型（大车/小车）',
    vehicle_model VARCHAR(50) COMMENT '车辆型号',
    status INT DEFAULT 1 COMMENT '1=可用, 0=不可用',
    current_mileage INT DEFAULT 0 COMMENT '当前里程数',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql_vehicles) === TRUE) {
    echo "车辆信息表创建成功<br>";
} else {
    echo "创建车辆信息表失败: " . $conn->error . "<br>";
}

// 创建驾驶员信息表
$sql_drivers = "CREATE TABLE IF NOT EXISTS drivers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    license_type VARCHAR(20) COMMENT '驾照类型',
    status INT DEFAULT 1 COMMENT '1=在职, 0=离职',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql_drivers) === TRUE) {
    echo "驾驶员信息表创建成功<br>";
} else {
    echo "创建驾驶员信息表失败: " . $conn->error . "<br>";
}

// 创建用车申请表
$sql_applications = "CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_no VARCHAR(20) NOT NULL UNIQUE COMMENT '申请单号（年月日+序号）',
    applicant_id INT NOT NULL,
    unit_name VARCHAR(100) NOT NULL,
    vehicle_type VARCHAR(10) NOT NULL COMMENT '车型',
    vehicle_number VARCHAR(20) DEFAULT NULL COMMENT '车号',
    driver_name VARCHAR(50) DEFAULT NULL COMMENT '驾驶员',
    leader_name VARCHAR(50) NOT NULL COMMENT '带车干部',
    reason TEXT NOT NULL COMMENT '用车事由',
    planned_time DATETIME NOT NULL COMMENT '计划出车时间',
    status INT DEFAULT 0 COMMENT '0=待审批, 1=预审通过, 2=预审拒绝, 3=终审通过, 4=终审拒绝, 5=已撤回',
    level2_approved_by INT DEFAULT NULL COMMENT '二级审批人',
    level2_approved_at TIMESTAMP NULL DEFAULT NULL,
    level2_remark TEXT DEFAULT NULL,
    level1_approved_by INT DEFAULT NULL COMMENT '一级审批人',
    level1_approved_at TIMESTAMP NULL DEFAULT NULL,
    level1_remark TEXT DEFAULT NULL,
    pdf_path VARCHAR(255) DEFAULT NULL COMMENT '审批单PDF路径',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_applicant (applicant_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at),
    FOREIGN KEY (applicant_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (level2_approved_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (level1_approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql_applications) === TRUE) {
    echo "用车申请表创建成功<br>";
} else {
    echo "创建用车申请表失败: " . $conn->error . "<br>";
}

// 创建派遣命令表
$sql_dispatch = "CREATE TABLE IF NOT EXISTS dispatch_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dispatch_no VARCHAR(20) NOT NULL UNIQUE COMMENT '派遣单号',
    application_id INT NOT NULL,
    dispatch_date DATE NOT NULL,
    unit_name VARCHAR(100) NOT NULL,
    task_name TEXT NOT NULL,
    start_end_location VARCHAR(255) DEFAULT NULL COMMENT '起止地点',
    approver VARCHAR(50) DEFAULT NULL COMMENT '批准人',
    task_receiver VARCHAR(50) DEFAULT NULL COMMENT '受领任务人',
    dispatcher VARCHAR(50) DEFAULT NULL COMMENT '派车人',
    vehicle_number VARCHAR(20) NOT NULL,
    vehicle_type VARCHAR(10) NOT NULL,
    driver_name VARCHAR(50) DEFAULT NULL,
    leader_name VARCHAR(50) NOT NULL,
    dispatch_time DATETIME DEFAULT NULL COMMENT '派车时间',
    status INT DEFAULT 0 COMMENT '0=待派遣, 1=已派遣, 2=已回场',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_application (application_id),
    INDEX idx_dispatch_no (dispatch_no),
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql_dispatch) === TRUE) {
    echo "派遣命令表创建成功<br>";
} else {
    echo "创建派遣命令表失败: " . $conn->error . "<br>";
}

// 创建回场记录表
$sql_return = "CREATE TABLE IF NOT EXISTS return_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dispatch_id INT NOT NULL,
    return_time DATETIME NOT NULL COMMENT '回场时间',
    return_mileage INT NOT NULL COMMENT '回场里程',
    fuel_type VARCHAR(20) DEFAULT NULL COMMENT '加油类别',
    fuel_amount DECIMAL(10,2) DEFAULT NULL COMMENT '加油升数',
    leader_comment TEXT DEFAULT NULL COMMENT '带车干部意见',
    status INT DEFAULT 1 COMMENT '1=已回场',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dispatch_id) REFERENCES dispatch_orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql_return) === TRUE) {
    echo "回场记录表创建成功<br>";
} else {
    echo "创建回场记录表失败: " . $conn->error . "<br>";
}

// 创建系统配置表
$sql_settings = "CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql_settings) === TRUE) {
    echo "系统配置表创建成功<br>";
} else {
    echo "创建系统配置表失败: " . $conn->error . "<br>";
}

// 插入默认设置
$conn->query("INSERT IGNORE INTO settings (setting_key, setting_value, description) VALUES 
('registration_enabled', '1', '是否允许注册（1=允许, 0=禁止）'),
('system_name', 'XX支队网上派车管理系统', '系统名称')");

// 创建admin用户（如果不存在）
$hashed_password = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);
$sql_admin = "INSERT IGNORE INTO users (username, password, unit_name, level, status) VALUES 
('" . ADMIN_USERNAME . "', '$hashed_password', '系统管理员', 1, 1)";

if ($conn->query($sql_admin) === TRUE) {
    echo "Admin用户创建成功<br>";
} else {
    echo "创建Admin用户失败: " . $conn->error . "<br>";
}

$conn->close();

echo "<h2>数据库安装完成！</h2>";
echo "<p>默认管理员账号：</p>";
echo "<p>用户名：admin</p>";
echo "<p>密码：mz123456.</p>";
echo "<p><a href='index.php'>点击这里返回首页</a></p>";
?>