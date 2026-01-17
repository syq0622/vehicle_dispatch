<?php
/**
 * XX支队网上派车管理系统 - 二级账号申请详情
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

// 获取申请ID
$application_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($application_id == 0) {
    $_SESSION['message'] = '无效的申请ID';
    $_SESSION['message_type'] = 'error';
    redirect('applications.php');
}

// 获取申请详情（只显示下属单位的申请）
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT a.*, u.unit_name as applicant_unit, u.username
                       FROM applications a 
                       JOIN users u ON a.applicant_id = u.id
                       WHERE a.id = ? AND u.parent_id = ?");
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
        
        <!-- PDF上传功能 -->
        <hr style="margin: 30px 0;">
        <h4 style="margin-bottom: 20px; color: var(--army-green);">审批单上传</h4>
        
        <form action="upload_pdf.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="application_id" value="<?php echo $application['id']; ?>">
            <div class="form-group">
                <label class="form-label">上传审批单PDF</label>
                <input type="file" name="pdf_file" accept=".pdf" class="form-control" required>
                <small class="form-text text-muted">请上传领导签字后的审批单扫描件（PDF格式）</small>
            </div>
            <button type="submit" class="btn btn-primary">上传PDF</button>
        </form>
        
        <?php if ($application['pdf_path']): ?>
        <div class="form-group" style="margin-top: 20px;">
            <label class="form-label">已上传审批单</label>
            <div>
                <a href="<?php echo h($application['pdf_path']); ?>" target="_blank" class="btn btn-sm btn-info">查看PDF</a>
                <span style="margin-left: 10px; color: #666;"><?php echo basename($application['pdf_path']); ?></span>
            </div>
        </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <?php if ($application['status'] == 0): ?>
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
