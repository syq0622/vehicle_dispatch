<?php
/**
 * XX支队网上派车管理系统 - 二级账号审批处理
 */

session_start();
require_once '../config.php';
require_once '../includes/functions.php';

// 检查登录
if (!isLoggedIn()) {
    redirect('../index.php');
}

$user = getCurrentUser();
if (!$user || $user['level'] != 2) {
    redirect('../logout.php');
}

// 获取参数
$application_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($application_id == 0 || !in_array($action, ['approve', 'reject'])) {
    $_SESSION['message'] = '参数错误';
    $_SESSION['message_type'] = 'error';
    redirect('applications.php');
}

$conn = getDBConnection();

// 获取申请详情（只处理下属单位的申请）
$stmt = $conn->prepare("SELECT a.* FROM applications a 
                       JOIN users u ON a.applicant_id = u.id 
                       WHERE a.id = ? AND u.parent_id = ?");
$stmt->bind_param("ii", $application_id, $user['id']);
$stmt->execute();
$application = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$application) {
    $_SESSION['message'] = '申请不存在或您无权审批';
    $_SESSION['message_type'] = 'error';
    $conn->close();
    redirect('applications.php');
}

// 审批处理
if ($action == 'approve') {
    $stmt = $conn->prepare("UPDATE applications SET status = 1, level2_approved_by = ?, level2_approved_at = NOW() WHERE id = ?");
    $stmt->bind_param("ii", $user['id'], $application_id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = '预审通过成功';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = '审批失败';
        $_SESSION['message_type'] = 'error';
    }
    $stmt->close();
} else {
    $stmt = $conn->prepare("UPDATE applications SET status = 2, level2_approved_by = ?, level2_approved_at = NOW() WHERE id = ?");
    $stmt->bind_param("ii", $user['id'], $application_id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = '预审拒绝成功';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = '审批失败';
        $_SESSION['message_type'] = 'error';
    }
    $stmt->close();
}

$conn->close();
redirect('applications.php');
?>
