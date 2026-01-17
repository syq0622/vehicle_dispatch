<?php
/**
 * XX支队网上派车管理系统 - 申请审批处理
 */

require_once '../config.php';
require_once '../includes/functions.php';

// 检查登录
if (!isLoggedIn()) {
    redirect('../index.php');
}

$user = getCurrentUser();
if (!$user) {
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

// 获取申请详情
$stmt = $conn->prepare("SELECT * FROM applications WHERE id = ?");
$stmt->bind_param("i", $application_id);
$stmt->execute();
$application = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$application) {
    $_SESSION['message'] = '申请不存在';
    $_SESSION['message_type'] = 'error';
    $conn->close();
    redirect("applicaion_detail.php?id={$applicantion_id}");
}

// 根据用户级别处理审批
if ($user['level'] == 1) {
    // 一级账号终审
    if ($application['status'] != 1) {
        $_SESSION['message'] = '该申请尚未通过预审，无法进行终审';
        $_SESSION['message_type'] = 'error';
    } else {
        if ($action == 'approve') {
            $stmt = $conn->prepare("UPDATE applications SET status = 3, level1_approved_by = ?, level1_approved_at = NOW() WHERE id = ?");
            $stmt->bind_param("ii", $user['id'], $application_id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '终审通过成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '审批失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
			redirect("application_detail.php?id={$application_id}");
        } else {
            $stmt = $conn->prepare("UPDATE applications SET status = 4, level1_approved_by = ?, level1_approved_at = NOW() WHERE id = ?");
            $stmt->bind_param("ii", $user['id'], $application_id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '终审拒绝成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '审批失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
	        redirect("application_detail.php?id={$application_id}");
        }
    }
} elseif ($user['level'] == 2) {
    // 二级账号预审
    // 检查是否是下属单位的申请
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND parent_id = ?");
    $stmt->bind_param("ii", $application['applicant_id'], $user['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        $_SESSION['message'] = '您无权审批该申请';
        $_SESSION['message_type'] = 'error';
    } else {
        if ($action == 'approve') {
            $stmt2 = $conn->prepare("UPDATE applications SET status = 1, level2_approved_by = ?, level2_approved_at = NOW() WHERE id = ?");
            $stmt2->bind_param("ii", $user['id'], $application_id);
            
            if ($stmt2->execute()) {
                $_SESSION['message'] = '预审通过成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '审批失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt2->close();
        } else {
            $stmt2 = $conn->prepare("UPDATE applications SET status = 2, level2_approved_by = ?, level2_approved_at = NOW() WHERE id = ?");
            $stmt2->bind_param("ii", $user['id'], $application_id);
            
            if ($stmt2->execute()) {
                $_SESSION['message'] = '预审拒绝成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '审批失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt2->close();
        }
    }
    $stmt->close();
} else {
    $_SESSION['message'] = '您没有审批权限';
    $_SESSION['message_type'] = 'error';
}

$conn->close();

// 根据用户级别跳转
if ($user['level'] == 1) {
    redirect('application_detail.php?id=' .$application_id);
} else {
    redirect('../level2/application_detail.php?id=' .$application_id);
}
?>