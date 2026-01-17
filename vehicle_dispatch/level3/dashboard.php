<?php
/**
 * XX支队网上派车管理系统 - 三级账号控制面板
 */

$page_title = '控制面板';
require_once '../includes/header.php';

// 获取统计数据
$conn = getDBConnection();

// 本月申请总数
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications WHERE applicant_id = ? AND MONTH(created_at) = MONTH(CURRENT_DATE())");
$stmt->bind_param("i", $current_user['id']);
$stmt->execute();
$result = $stmt->get_result();
$month_total = $result->fetch_assoc()['total'];
$stmt->close();

// 待审批申请
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications WHERE applicant_id = ? AND status = 0");
$stmt->bind_param("i", $current_user['id']);
$stmt->execute();
$result = $stmt->get_result();
$pending_count = $result->fetch_assoc()['total'];
$stmt->close();

// 已通过申请
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications WHERE applicant_id = ? AND status IN (1, 3)");
$stmt->bind_param("i", $current_user['id']);
$stmt->execute();
$result = $stmt->get_result();
$approved_count = $result->fetch_assoc()['total'];
$stmt->close();

// 最近5条申请记录
$stmt = $conn->prepare("SELECT * FROM applications WHERE applicant_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param("i", $current_user['id']);
$stmt->execute();
$result = $stmt->get_result();
$recent_applications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>

<div class="stats-container">
    <div class="stat-card">
        <h3>本月申请总数</h3>
        <div class="number"><?php echo $month_total; ?></div>
    </div>
    <div class="stat-card">
        <h3>待审批申请</h3>
        <div class="number"><?php echo $pending_count; ?></div>
    </div>
    <div class="stat-card">
        <h3>已通过申请</h3>
        <div class="number"><?php echo $approved_count; ?></div>
    </div>
</div>

<div class="content-box">
    <div class="box-header">
        快捷操作
    </div>
    <div class="box-content">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <a href="apply.php" class="btn btn-primary" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">🚗</div>
                申请用车
            </a>
            <a href="applications.php" class="btn btn-info" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">📋</div>
                我的申请
            </a>
        </div>
    </div>
</div>

<div class="content-box">
    <div class="box-header">
        最近申请记录
    </div>
    <div class="box-content">
        <?php if (empty($recent_applications)): ?>
            <p style="text-align: center; color: #999; padding: 40px;">暂无申请记录</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>申请单号</th>
                        <th>申请时间</th>
                        <th>车型</th>
                        <th>带车干部</th>
                        <th>事由</th>
                        <th>状态</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_applications as $app): ?>
                        <tr>
                            <td><?php echo h($app['application_no']); ?></td>
                            <td><?php echo formatDateTime($app['created_at']); ?></td>
                            <td><?php echo h($app['vehicle_type']); ?></td>
                            <td><?php echo h($app['leader_name']); ?></td>
                            <td><?php echo mb_substr(h($app['reason']), 0, 20) . '...'; ?></td>
                            <td>
                                <span class="<?php echo getStatusClass($app['status']); ?>">
                                    <?php echo getStatusText($app['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="application_detail.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-info">查看</a>
                                <?php if ($app['status'] == 0 || $app['status'] == 2): ?>
                                    <a href="apply.php?edit=<?php echo $app['id']; ?>" class="btn btn-sm btn-warning">编辑</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>