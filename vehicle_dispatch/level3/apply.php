<?php
/**
 * XX支队网上派车管理系统 - 三级账号用车申请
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

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_type = $_POST['vehicle_type'];
    $leader_name = trim($_POST['leader_name']);
    $reason = trim($_POST['reason']);
    $planned_time = $_POST['planned_time'];
    
    if (empty($vehicle_type) || empty($leader_name) || empty($reason) || empty($planned_time)) {
        $_SESSION['message'] = '请填写所有必填项';
        $_SESSION['message_type'] = 'error';
    } else {
        $conn = getDBConnection();
        
        // 生成申请单号
        $application_no = generateApplicationNo();
        
        // 插入申请记录
        $stmt = $conn->prepare("INSERT INTO applications 
                               (application_no, applicant_id, unit_name, vehicle_type, leader_name, reason, planned_time) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssss", $application_no, $user['id'], $user['unit_name'], 
                         $vehicle_type, $leader_name, $reason, $planned_time);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = '用车申请提交成功！申请单号：' . $application_no;
            $_SESSION['message_type'] = 'success';
            redirect('applications.php');
        } else {
            $_SESSION['message'] = '提交失败，请稍后重试';
            $_SESSION['message_type'] = 'error';
        }
        
        $stmt->close();
        $conn->close();
    }
}

$page_title = '申请用车';
require_once '../includes/header.php';
?>

<div class="content-box">
    <div class="box-header">
        用车申请表
    </div>
    <div class="box-content">
        <form method="POST" action="" id="applicationForm">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">申请单位</label>
                    <input type="text" class="form-control" value="<?php echo h($user['unit_name']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">申请日期</label>
                    <input type="text" class="form-control" value="<?php echo date('Y年m月d日'); ?>" readonly>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">车型 <span style="color: red;">*</span></label>
                    <select name="vehicle_type" class="form-control" required>
                        <option value="">请选择车型</option>
                        <option value="大车">大车</option>
                        <option value="小车">小车</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">计划出车时间 <span style="color: red;">*</span></label>
                    <input type="datetime-local" name="planned_time" class="form-control" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">带车干部 <span style="color: red;">*</span></label>
                    <input type="text" name="leader_name" class="form-control" placeholder="请输入带车干部姓名" required>
                </div>
                <div class="form-group">
                    <label class="form-label">联系电话</label>
                    <input type="text" name="contact_phone" class="form-control" placeholder="请输入联系电话">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">用车事由 <span style="color: red;">*</span></label>
                <textarea name="reason" class="form-control" rows="4" placeholder="请详细填写具体用车事项" required></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">备注</label>
                <textarea name="remark" class="form-control" rows="2" placeholder="其他需要说明的事项"></textarea>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 40px; font-size: 16px;">
                    提交申请
                </button>
                <button type="button" class="btn btn-secondary" onclick="window.history.back()" style="margin-left: 20px; padding: 12px 40px;">
                    返回
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// 设置默认时间为明天上午8点
var tomorrow = new Date();
tomorrow.setDate(tomorrow.getDate() + 1);
tomorrow.setHours(8, 0, 0, 0);

var year = tomorrow.getFullYear();
var month = String(tomorrow.getMonth() + 1).padStart(2, '0');
var day = String(tomorrow.getDate()).padStart(2, '0');
var hours = String(tomorrow.getHours()).padStart(2, '0');
var minutes = String(tomorrow.getMinutes()).padStart(2, '0');

document.getElementsByName('planned_time')[0].value = year + '-' + month + '-' + day + 'T' + hours + ':' + minutes;
</script>

<?php require_once '../includes/footer.php'; ?>