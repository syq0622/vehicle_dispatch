<?php
/**
 * XX支队网上派车管理系统 - 三级账号申请列表
 */

session_start();
require_once '../config.php';
require_once '../includes/functions.php';

// 检查登录
if (!isLoggedIn()) {
    redirect('../index.php');
}

$user = getCurrentUser();
if (!$user || $user['level'] != 3) {
    redirect('../logout.php');
}

// 获取分页参数
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 15;
$offset = ($page - 1) * $limit;

// 获取筛选参数
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_filter = isset($_GET['date']) ? $_GET['date'] : '';

// 构建查询条件
$where_conditions = ["applicant_id = {$user['id']}"];
$params = [];
$types = "";

if ($status_filter !== '') {
    $where_conditions[] = "status = ?";
    $params[] = $status_filter;
    $types .= "i";
}

if ($date_filter !== '') {
    $where_conditions[] = "DATE(created_at) = ?";
    $params[] = $date_filter;
    $types .= "s";
}

$where_clause = implode(" AND ", $where_conditions);

// 获取总记录数
$conn = getDBConnection();
$count_sql = "SELECT COUNT(*) as total FROM applications WHERE $where_clause";
$stmt = $conn->prepare($count_sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total_records = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 获取申请列表
$list_sql = "SELECT * FROM applications WHERE $where_clause ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($list_sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// 计算总页数
$total_pages = ceil($total_records / $limit);

$conn->close();

$page_title = '我的申请';
require_once '../includes/header.php';
?>

<div class="content-box">
    <div class="box-header">
        我的用车申请
    </div>
    <div class="box-content">
        <!-- 筛选表单 -->
        <form method="GET" action="" class="form-inline" style="margin-bottom: 20px;">
            <div class="form-row" style="gap: 10px; align-items: flex-end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="margin-bottom: 5px;">状态筛选</label>
                    <select name="status" class="form-control" style="width: 150px;">
                        <option value="">全部状态</option>
                        <option value="0" <?php echo $status_filter === '0' ? 'selected' : ''; ?>>待审批</option>
                        <option value="1" <?php echo $status_filter === '1' ? 'selected' : ''; ?>>预审通过</option>
                        <option value="2" <?php echo $status_filter === '2' ? 'selected' : ''; ?>>预审拒绝</option>
                        <option value="3" <?php echo $status_filter === '3' ? 'selected' : ''; ?>>终审通过</option>
                        <option value="4" <?php echo $status_filter === '4' ? 'selected' : ''; ?>>终审拒绝</option>
                        <option value="5" <?php echo $status_filter === '5' ? 'selected' : ''; ?>>已撤回</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="margin-bottom: 5px;">日期筛选</label>
                    <input type="date" name="date" class="form-control" value="<?php echo h($date_filter); ?>">
                </div>
                <button type="submit" class="btn btn-primary" style="margin-bottom: 0;">筛选</button>
                <a href="applications.php" class="btn btn-secondary" style="margin-bottom: 0;">重置</a>
            </div>
        </form>
        
        <?php if (empty($applications)): ?>
            <div style="text-align: center; padding: 40px; color: #999;">
                <p>暂无申请记录</p>
                <a href="apply.php" class="btn btn-primary" style="margin-top: 20px;">立即申请用车</a>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>申请单号</th>
                        <th>申请时间</th>
                        <th>车型</th>
                        <th>带车干部</th>
                        <th>事由</th>
                        <th>计划时间</th>
                        <th>状态</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td><?php echo h($app['application_no']); ?></td>
                            <td><?php echo formatDateTime($app['created_at']); ?></td>
                            <td><?php echo h($app['vehicle_type']); ?></td>
                            <td><?php echo h($app['leader_name']); ?></td>
                            <td><?php echo mb_substr(h($app['reason']), 0, 15) . (mb_strlen($app['reason']) > 15 ? '...' : ''); ?></td>
                            <td><?php echo formatDateTime($app['planned_time']); ?></td>
                            <td>
                                <span class="<?php echo getStatusClass($app['status']); ?>">
                                    <?php echo getStatusText($app['status']); ?>
                                </span>
                                <?php if ($app['status'] == 2 || $app['status'] == 4): ?>
                                    <br><small style="color: #999;">
                                        原因：<?php echo h($app['level2_remark'] ?? $app['level1_remark'] ?? ''); ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="application_detail.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-info">查看</a>
                                <?php if ($app['status'] == 0 || $app['status'] == 2 || $app['status'] == 4): ?>
                                    <a href="apply.php?edit=<?php echo $app['id']; ?>" class="btn btn-sm btn-warning">编辑</a>
                                    <?php if ($app['status'] == 0): ?>
                                        <a href="withdraw.php?id=<?php echo $app['id']; ?>" 
                                           onclick="return confirm('确定要撤回此申请吗？')" 
                                           class="btn btn-sm btn-danger">撤回</a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <!-- 分页 -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&status=<?php echo h($status_filter); ?>&date=<?php echo h($date_filter); ?>">上一页</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="current"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>&status=<?php echo h($status_filter); ?>&date=<?php echo h($date_filter); ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&status=<?php echo h($status_filter); ?>&date=<?php echo h($date_filter); ?>">下一页</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>