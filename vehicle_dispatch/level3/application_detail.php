<?php
/**
 * XX支队网上派车管理系统 - 三级账号申请详情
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

// 获取申请ID
$application_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($application_id == 0) {
    $_SESSION['message'] = '无效的申请ID';
    $_SESSION['message_type'] = 'error';
    redirect('applications.php');
}

// 获取申请详情（只能查看自己的申请）
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT a.*, 
                       l2.unit_name as level2_approver_name, 
                       l1.unit_name as level1_approver_name
                       FROM applications a 
                       LEFT JOIN users l2 ON a.level2_approved_by = l2.id
                       LEFT JOIN users l1 ON a.level1_approved_by = l1.id
                       WHERE a.id = ? AND a.applicant_id = ?");
$stmt->bind_param("ii", $application_id, $user['id']);
$stmt->execute();
$application = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$application) {
    $_SESSION['message'] = '申请不存在或您无权查看';
    $_SESSION['message_type'] = 'error';
    $conn->close();
    redirect('applications.php');
}

$conn->close();

$page_title = '申请详情';
require_once '../includes/header.php';
?>

<div class="content-box">
    <div class="box-header">
        用车申请详情
        <div style="float: right;">
            <span class="<?php echo getStatusClass($application['status']); ?>" style="font-size: 14px;">
                <?php echo getStatusText($application['status']); ?>
            </span>
        </div>
    </div>
    <div class="box-content">
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">申请单号</label>
                <input type="text" class="form-control" value="<?php echo h($application['application_no']); ?>" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">申请单位</label>
                <input type="text" class="form-control" value="<?php echo h($application['unit_name']); ?>" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">申请时间</label>
                <input type="text" class="form-control" value="<?php echo formatDateTime($application['created_at']); ?>" style="width:100%;"readonly>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">车型</label>
                <input type="text" class="form-control" value="<?php echo h($application['vehicle_type']); ?>" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">车号</label>
                <input type="text" class="form-control" value="<?php echo $application['vehicle_number'] ? h($application['vehicle_number']) : '待分配'; ?>" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">计划出车时间</label>
                <input type="text" class="form-control" value="<?php echo formatDateTime($application['planned_time']); ?>" readonly>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">带车干部</label>
                <input type="text" class="form-control" value="<?php echo h($application['leader_name']); ?>" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">联系电话</label>
                <input type="text" class="form-control" value="<?php echo $application['phone'] ? h($application['phone']) : '无'; ?>" readonly>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">用车事由</label>
            <textarea class="form-control" rows="4" readonly><?php echo h($application['reason']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">备注</label>
            <textarea class="form-control" rows="2" readonly><?php echo $application['remark'] ? h($application['remark']) : '无'; ?></textarea>
        </div>
        
        <?php if ($application['status'] > 0): ?>
        <hr style="margin: 30px 0;">
        
        <h4 style="margin-bottom: 20px; color: var(--army-green);">审批信息</h4>
        
        <?php if ($application['level2_approved_by']): ?>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">二级审批人</label>
                <input type="text" class="form-control" value="<?php echo h($application['level2_approver_name'] ?? ''); ?>" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">二级审批时间</label>
                <input type="text" class="form-control" value="<?php echo $application['level2_approved_at'] ? formatDateTime($application['level2_approved_at']) : ''; ?>" readonly>
            </div>
        </div>
        <?php if ($application['level2_remark']): ?>
        <div class="form-group">
            <label class="form-label">二级审批备注</label>
            <textarea class="form-control" rows="2" readonly><?php echo h($application['level2_remark']); ?></textarea>
        </div>
        <?php endif; ?>
        <?php endif; ?>
        
        <?php if ($application['level1_approved_by']): ?>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">一级审批人</label>
                <input type="text" class="form-control" value="<?php echo h($application['level1_approver_name'] ?? ''); ?>" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">一级审批时间</label>
                <input type="text" class="form-control" value="<?php echo $application['level1_approved_at'] ? formatDateTime($application['level1_approved_at']) : ''; ?>" readonly>
            </div>
        </div>
        <?php if ($application['level1_remark']): ?>
        <div class="form-group">
            <label class="form-label">一级审批备注</label>
            <textarea class="form-control" rows="2" readonly><?php echo h($application['level1_remark']); ?></textarea>
        </div>
        <?php endif; ?>
        <?php endif; ?>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <?php if ($user['level'] == 1 && $application['status'] == 1): ?>
                <a href="approve.php?id=<?php echo $application['id']; ?>&action=approve" 
                   class="btn btn-success" style="margin: 0 10px;"
                   onclick="return confirm('确定要批准此申请吗？')">终审通过</a>
                <a href="approve.php?id=<?php echo $application['id']; ?>&action=reject" 
                   class="btn btn-danger" style="margin: 0 10px;"
                   onclick="return confirm('确定要拒绝此申请吗？')">终审拒绝</a>
            <?php elseif ($user['level'] == 2 && $application['status'] == 0): ?>
                <a href="approve.php?id=<?php echo $application['id']; ?>&action=approve" 
                   class="btn btn-success" style="margin: 0 10px;"
                   onclick="return confirm('确定要批准此申请吗？')">预审通过</a>
                <a href="approve.php?id=<?php echo $application['id']; ?>&action=reject" 
                   class="btn btn-danger" style="margin: 0 10px;"
                   onclick="return confirm('确定要拒绝此申请吗？')">预审拒绝</a>
            <?php endif; ?>
            
            <button type="button" class="btn btn-secondary" onclick="window.history.back()" style="margin: 0 10px;">
                返回
            </button>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>