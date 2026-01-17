<?php
/**
 * XX支队网上派车管理系统 - 管理员控制面板
 */

$page_title = '控制面板';
require_once '../includes/header.php';

// 获取统计数据
$conn = getDBConnection();

// 二级单位数量
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE level = 2 AND status = 1");
$stmt->execute();
$level2_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 三级单位数量
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE level = 3 AND status = 1");
$stmt->execute();
$level3_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 今日待终审申请
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications WHERE status = 1 AND DATE(created_at) = CURDATE()");
$stmt->execute();
$pending_final_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 今日已终审申请
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM applications WHERE level1_approved_by = ? AND DATE(level1_approved_at) = CURDATE()");
$stmt->bind_param("i", $current_user['id']);
$stmt->execute();
$approved_today = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 车辆总数
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM vehicles WHERE status = 1");
$stmt->execute();
$vehicle_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 驾驶员总数
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM drivers WHERE status = 1");
$stmt->execute();
$driver_count = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 最近5条待终审申请
$stmt = $conn->prepare("SELECT a.*, u.unit_name as applicant_unit 
                       FROM applications a 
                       JOIN users u ON a.applicant_id = u.id 
                       WHERE a.status = 1 
                       ORDER BY a.created_at DESC 
                       LIMIT 5");
$stmt->execute();
$pending_final_applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>

<div class="stats-container">
    <div class="stat-card">
        <h3>二级单位</h3>
        <div class="number"><?php echo $level2_count; ?></div>
    </div>
    <div class="stat-card">
        <h3>三级单位</h3>
        <div class="number"><?php echo $level3_count; ?></div>
    </div>
    <div class="stat-card">
        <h3>今日待终审</h3>
        <div class="number"><?php echo $pending_final_count; ?></div>
    </div>
    <div class="stat-card">
        <h3>今日已终审</h3>
        <div class="number"><?php echo $approved_today; ?></div>
    </div>
    <div class="stat-card">
        <h3>可用车辆</h3>
        <div class="number"><?php echo $vehicle_count; ?></div>
    </div>
    <div class="stat-card">
        <h3>驾驶员</h3>
        <div class="number"><?php echo $driver_count; ?></div>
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
                申请审批
            </a>
            <a href="dispatch.php" class="btn btn-info" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">🚗</div>
                车辆派遣
            </a>
            <a href="summary.php" class="btn btn-success" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">📊</div>
                汇总分析
            </a>
            <a href="vehicles.php" class="btn btn-warning" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">🚙</div>
                车辆管理
            </a>
            <a href="drivers.php" class="btn btn-secondary" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">👨‍✈️</div>
                驾驶员管理
            </a>
            <a href="users.php" class="btn btn-danger" style="text-align: center; padding: 30px 20px; font-size: 18px;">
                <div style="font-size: 36px; margin-bottom: 10px;">👥</div>
                用户管理
            </a>
        </div>
    </div>
</div>

<?php if (!empty($pending_final_applications)): ?>
<div class="content-box">
    <div class="box-header">
        待终审申请（最近5条）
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
                <?php foreach ($pending_final_applications as $app): ?>
                    <tr>
                        <td><?php echo h($app['applicant_unit']); ?></td>
                        <td><?php echo h($app['application_no']); ?></td>
                        <td><?php echo formatDateTime($app['created_at']); ?></td>
                        <td><?php echo h($app['vehicle_type']); ?></td>
                        <td><?php echo h($app['leader_name']); ?></td>
                        <td><?php echo mb_substr(h($app['reason']), 0, 20) . '...'; ?></td>
                        <td>
                            <a href="approve.php?id=<?php echo $app['id'];?>&action=approve"class="btn btn-primary btn-sm">审批</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="text-align: center; margin-top: 20px;">
            <a href="applications.php" class="btn btn-info">查看全部待终审申请</a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>