<?php
/**
 * XX支队网上派车管理系统 - 公共函数库
 */

require_once __DIR__ . '/../config.php';

/**
 * 检查用户是否已登录
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * 获取当前登录用户信息
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND status = 1");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    
    return $user;
}

/**
 * 检查用户权限级别
 */
function hasPermission($requiredLevel) {
    $user = getCurrentUser();
    if (!$user) {
        return false;
    }
    return $user['level'] <= $requiredLevel;
}

/**
 * 生成申请单号（年月日+序号）
 */
function generateApplicationNo() {
    $date = date('Ymd');
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM applications WHERE application_no LIKE ? ");
    $likePattern = $date . '%';
    $stmt->bind_param("s", $likePattern);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $count = $row['count'] + 1;
    $stmt->close();
    
    // 生成10位数单号
    $serial = str_pad($count, 2, '0', STR_PAD_LEFT);
    $application_no = $date . $serial;
    
    $conn->close();
    return $application_no;
}

/**
 * 生成派遣单号（年月日+序号）
 */
function generateDispatchNo() {
    $date = date('Ymd');
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM dispatch_orders WHERE dispatch_no LIKE ? AND DATE(created_at) = CURDATE()");
    $likePattern = $date . '%';
    $stmt->bind_param("s", $likePattern);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $count = $row['count'] + 1;
    $stmt->close();
    
    // 生成10位数单号
    $serial = str_pad($count, 2, '0', STR_PAD_LEFT);
    $dispatch_no = $date . $serial;
    
    $conn->close();
    return $dispatch_no;
}

/**
 * 获取下级单位列表（用于二级和一级账号）
 */
function getSubUnits($userId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE parent_id = ? AND status = 1 ORDER BY unit_name");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $units = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    
    return $units;
}

/**
 * 获取申请单状态文字
 */
function getStatusText($status) {
    switch ($status) {
        case 0: return '待审批';
        case 1: return '预审通过';
        case 2: return '预审拒绝';
        case 3: return '终审通过';
        case 4: return '终审拒绝';
        case 5: return '已撤回';
        default: return '未知状态';
    }
}

/**
 * 获取状态样式类
 */
function getStatusClass($status) {
    switch ($status) {
        case 0: return 'status-pending';
        case 1: return 'status-approved';
        case 2: return 'status-rejected';
        case 3: return 'status-approved';
        case 4: return 'status-rejected';
        case 5: return 'status-cancelled';
        default: return '';
    }
}

/**
 * 显示消息提示
 */
function showMessage($message, $type = 'info') {
    $class = '';
    switch ($type) {
        case 'success': $class = 'alert-success'; break;
        case 'error': $class = 'alert-danger'; break;
        case 'warning': $class = 'alert-warning'; break;
        default: $class = 'alert-info';
    }
    
    return "<div class='alert $class'>$message</div>";
}

/**
 * 安全输出HTML
 */
 function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * 重定向到指定页面
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * 格式化日期时间
 */
function formatDateTime($datetime) {
    if (empty($datetime)) return '';
    return date('Y-m-d H:i', strtotime($datetime));
}

/**
 * 格式化日期
 */
function formatDate($date) {
    if (empty($date)) return '';
    return date('Y-m-d', strtotime($date));
}

/**
 * 获取车辆列表
 */
function getVehicleList($type = null) {
    $conn = getDBConnection();
    $sql = "SELECT * FROM vehicles WHERE status = 1";
    if ($type) {
        $sql .= " AND vehicle_type = '$type'";
    }
    $sql .= " ORDER BY vehicle_number";
    
    $result = $conn->query($sql);
    $vehicles = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
    
    return $vehicles;
}

/**
 * 获取驾驶员列表
 */
function getDriverList() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM drivers WHERE status = 1 ORDER BY name");
    $drivers = $result->fetch_all(MYSQLI_ASSOC);
    $conn->close();
    
    return $drivers;
}

/**
 * 获取系统设置
 */
function getSetting($key) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    
    return $row ? $row['setting_value'] : null;
}

/**
 * 设置系统设置
 */
function setSetting($key, $value) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                           ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->bind_param("sss", $key, $value, $value);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    
    return $result;
}
?>