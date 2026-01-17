<?php
/**
 * XX支队网上派车管理系统 - 二级账号申请汇总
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

// 获取日期参数
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// 获取下属单位的申请汇总
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT a.*, u.unit_name as applicant_unit
                       FROM applications a 
                       JOIN users u ON a.applicant_id = u.id
                       WHERE u.parent_id = ? AND DATE(a.created_at) = ?
                       ORDER BY a.created_at ASC");
$stmt->bind_param("is", $user['id'], $date);
$stmt->execute();
$applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();

$page_title = '申请汇总';
require_once '../includes/header.php';
?>

<div class="content-box">
    <div class="box-header">
        申请汇总
        <form method="GET" action="" style="display: inline; margin-left: 20px;">
            <input type="date" name="date" value="<?php echo $date; ?>" onchange="this.form.submit()">
        </form>
        <button type="button" onclick="printSummary()" class="btn btn-success" style="float: right;">
            打印汇总
        </button>
    </div>
    <div class="box-content">
        <?php if (empty($applications)): ?>
            <div style="text-align: center; padding: 40px; color: #999;">
                <p><?php echo date('Y年m月d日', strtotime($date)); ?> 暂无申请记录</p>
            </div>
        <?php else: ?>
            <div class="print-content">
                <div style="text-align: center; margin-bottom: 20px;">
                    <h3>XX单位用车申请汇总表</h3>
                    <p>日期：<?php echo date('Y年m月d日', strtotime($date)); ?></p>
                </div>
                
                <table class="data-table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>序号</th>
                            <th>申请单位</th>
                            <th>申请单号</th>
                            <th>车型</th>
                            <th>带车干部</th>
                            <th>事由</th>
                            <th>计划时间</th>
                            <th>状态</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $seq = 1; ?>
                        <?php foreach ($applications as $app): ?>
                            <tr>
                                <td>
