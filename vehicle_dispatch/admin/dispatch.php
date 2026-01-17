<?php
/**
 * XX支队网上派车管理系统 - 车辆派遣管理
 */

$page_title = '车辆派遣';
require_once '../includes/header.php';

// 获取待派遣的申请（终审通过但未派遣）
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT a.*, u.unit_name 
                       FROM applications a 
                       JOIN users u ON a.applicant_id = u.id 
                       WHERE a.status = 3 AND a.id NOT IN 
                       (SELECT application_id FROM dispatch_orders WHERE application_id IS NOT NULL)
                       ORDER BY a.created_at DESC");
$stmt->execute();
$pending_applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// 获取已派遣记录
$dispatch_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$stmt = $conn->prepare("SELECT do.*, a.unit_name, a.leader_name, a.reason, a.vehicle_type
                       FROM dispatch_orders do
                       JOIN applications a ON do.application_id = a.id
                       WHERE DATE(do.dispatch_time) = ?
                       ORDER BY do.dispatch_time DESC");
$stmt->bind_param("s", $dispatch_date);
$stmt->execute();
$dispatched = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>

<div class="content-box">
    <div class="box-header">
        待派遣申请
    </div>
    <div class="box-content">
        <?php if (empty($pending_applications)): ?>
            <p style="text-align: center; color: #999; padding: 20px;">暂无待派遣申请</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>申请单号</th>
                        <th>申请单位</th>
                        <th>申请时间</th>
                        <th>车型</th>
                        <th>带车干部</th>
                        <th>事由</th>
                        <th>计划时间</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending_applications as $app): ?>
                        <tr>
                            <td><?php echo h($app['application_no']); ?></td>
                            <td><?php echo h($app['unit_name']); ?></td>
                            <td><?php echo formatDateTime($app['created_at']); ?></td>
                            <td><?php echo h($app['vehicle_type']); ?></td>
                            <td><?php echo h($app['leader_name']); ?></td>
                            <td><?php echo mb_substr(h($app['reason']), 0, 20) . '...'; ?></td>
                            <td><?php echo formatDateTime($app['planned_time']); ?></td>
                            <td>
                                <a href="create_dispatch.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-primary">
                                    创建派遣
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<div class="content-box">
    <div class="box-header">
        今日派遣记录
        <form method="GET" action="" style="display: inline; margin-left: 20px;">
            <input type="date" name="date" value="<?php echo $dispatch_date; ?>" onchange="this.form.submit()">
        </form>
    </div>
    <div class="box-content">
        <?php if (empty($dispatched)): ?>
            <p style="text-align: center; color: #999; padding: 20px;">暂无派遣记录</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>派遣单号</th>
                        <th>派遣时间</th>
                        <th>单位</th>
                        <th>任务名称</th>
                        <th>车号</th>
                        <th>车型</th>
                        <th>驾驶员</th>
                        <th>带车干部</th>
                        <th>状态</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dispatched as $dispatch): ?>
                        <tr>
                            <td><?php echo h($dispatch['dispatch_no']); ?></td>
                            <td><?php echo $dispatch['dispatch_time'] ? formatDateTime($dispatch['dispatch_time']) : ''; ?></td>
                            <td><?php echo h($dispatch['unit_name']); ?></td>
                            <td><?php echo mb_substr(h($dispatch['task_name']), 0, 15) . '...'; ?></td>
                            <td><?php echo h($dispatch['vehicle_number']); ?></td>
                            <td><?php echo h($dispatch['vehicle_type']); ?></td>
                            <td><?php echo h($dispatch['driver_name']); ?></td>
                            <td><?php echo h($dispatch['leader_name']); ?></td>
                            <td>
                                <?php if ($dispatch['status'] == 0): ?>
                                    <span style="color: orange;">待派遣</span>
                                <?php elseif ($dispatch['status'] == 1): ?>
                                    <span style="color: blue;">已派遣</span>
                                <?php elseif ($dispatch['status'] == 2): ?>
                                    <span style="color: green;">已回场</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="dispatch_detail.php?id=<?php echo $dispatch['id']; ?>" class="btn btn-sm btn-info">
                                    详情
                                </a>
                                <a href="print_dispatch.php?id=<?php echo $dispatch['id']; ?>" class="btn btn-sm btn-primary" target="_blank">
                                    打印
                                </a>
                                <?php if ($dispatch['status'] == 1): ?>
                                    <a href="return.php?id=<?php echo $dispatch['id']; ?>" class="btn btn-sm btn-success">
                                        回场
                                    </a>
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