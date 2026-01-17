<?php
/**
 * XX支队网上派车管理系统 - 二级账号控制面板
 */

$page_title = '控制面板';
require_once '../includes/header.php';

// 获取统计数据
$conn = getDBConnection();

// 下属三级单位数量
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE parent_id = ? AND level = 3 AND status = 1");
$stmt->bind_param("i", $current_user['id']);
$stmt->execute();
$sub_units = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 本月待审批申请
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications WHERE 
                       applicant_id IN (SELECT id FROM users WHERE parent_id = ?) 
                       AND status = 0");
$stmt->bind_param("i", $current_user['id']);
$stmt->execute();
$pending_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 本月已审批申请
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications WHERE 
                       applicant_id IN (SELECT id FROM users WHERE parent_id = ?) 
                       AND level2_approved_by = ? AND MONTH(level2_approved_at) = MONTH(CURRENT_DATE())");
$stmt->bind_param("ii", $current_user['id'], $current_user['id']);
$stmt->execute();
$approved_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 最近5条待审批申请
$stmt = $conn->prepare("SELECT a.*, u.unit_name as applicant_unit 
                       FROM applications a 
                       JOIN users u ON a.applicant_id = u.id 
                       WHERE a.applicant_id IN (SELECT id FROM users WHERE parent_id = ?) 
                       AND a.status = 0 
                       ORDER BY a.created_at DESC 
                       LIMIT 5");
$stmt->bind_param("i", $current_user['id']);
$stmt->execute();
$pending_applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>

<div class="stats-container">
    <div class="stat-card">
        <h3>下属单位</h3>
        <div class="number"><?php echo $sub_units; ?></div>
    </div>
    <div class="stat-card">
        <h3>待审批申请</h3>
        <div class="number"><?php echo $pending_count; ?></div>
    </div>
    <div class="stat-card">
        <h3>本月已审批</h3>
        <div class="number"><?php echo $approved_count; ?></div>
    </div>
</div>

<div class="content-box">
    <div class="box-header">
        快捷操作
    </div>
    <div class="box-content">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <a href="applications.php" class="btn btn-primary" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">📋</div>
                审批申请
            </a>
            <a href="summary.php" class="btn btn-info" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">📊</div>
                申请汇总
            </a>
            <a href="applications_list.php" class="btn btn-warning" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">📝</div>
                我的申请
            </a>
        </div>
    </div>
</div>

<?php if (!empty($pending_applications)): ?>
<div class="content-box">
    <div class="box-header">
        待审批申请（最近5条）
    </div>
    <div class="box-content">
        <table class="data-table">
            <thead>
                <tr>
                    <th>申请单位</th>
                    <th>申请单号</th>
                    <th>申请时间</th>
                    <th>车型</th>
                    <th>带车干部</th>
                    <th>事由</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pending_applications as $app): ?>
                    <tr>
                        <td><?php echo h($app['applicant_unit']); ?></td>
                        <td><?php echo h($app['application_no']); ?></td>
                        <td><?php echo formatDateTime($app['created_at']); ?></td>
                        <td><?php echo h($app['vehicle_type']); ?></td>
                        <td><?php echo h($app['leader_name']); ?></td>
                        <td><?php echo mb_substr(h($app['reason']), 0, 20) . '...'; ?></td>
                        <td>
                            <a href="application_detail.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-primary">审批</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="text-align: center; margin-top: 20px;">
            <a href="applications.php" class="btn btn-info">查看全部待审批申请</a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>