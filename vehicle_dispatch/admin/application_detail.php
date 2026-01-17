<?php
/**
 * XX支队网上派车管理系统 - 申请详情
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

// 获取申请ID
$application_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($application_id == 0) {
    $_SESSION['message'] = '无效的申请ID';
    $_SESSION['message_type'] = 'error';
    
    if ($user['level'] == 1) {
        //redirect('applications.php');
    } elseif ($user['level'] == 2) {
        redirect('../level2/applications.php');
   } else {
        //redirect('../level3/applications.php');
    }
}
// 获取申请详情
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT a.*, u.unit_name as applicant_unit, u.username,
                       l2.unit_name as level2_approver_name, l1. unit_name as level1_approver_name
                       FROM applications a 
                       LEFT JOIN users u ON a.applicant_id = u.id
                       LEFT JOIN users l2 ON a.level2_approved_by = l2.id
                       LEFT JOIN users l1 ON a.level1_approved_by = l1.id
                       WHERE a.id = ?");
$stmt->bind_param("i", $application_id);
$stmt->execute();
$application = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$application) {
    $_SESSION['message'] = '申请不存在';
    $_SESSION['message_type'] = 'error';
    $conn->close();
    
    if ($user['level'] == 1) {
        redirect('applications.php');
    } elseif ($user['level'] == 2) {
        redirect('../level2/applications.php');
    } else {
        redirect('../level3/applications.php');
    }
}

// 检查权限
$can_view = false;
if ($user['level'] == 1) {
    $can_view = true; // 管理员可以查看所有
} elseif ($user['level'] == 2) {
    // 二级账号只能查看自己的和下属的
    if ($application['applicant_id'] == $user['id'] || 
        $application['parent_id'] == $user['id']) {
        $can_view = true;
    }
} elseif ($user['level'] == 3) {
    // 三级账号只能查看自己的
    if ($application['applicant_id'] == $user['id']) {
        $can_view = true;
    }
}

if (!$can_view) {
    $_SESSION['message'] = '您无权查看此申请';
    $_SESSION['message_type'] = 'error';
    $conn->close();
    
    if ($user['level'] == 1) {
        redirect('applications.php');
    } elseif ($user['level'] == 2) {
        redirect('../level2/applications.php');
    } else {
        redirect('../level3/applications.php');
    }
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
                <input type="text" class="form-control" value="<?php echo h($application['applicant_unit']); ?>" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">申请时间</label>
                <input type="text" class="form-control" value="<?php echo formatDateTime($application['created_at']); ?>" readonly>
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
                <input type="text" class="form-control" value="<?php echo $application['contact_phone'] ? h($application['contact_phone']) : '无'; ?>" readonly>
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