<?php
/**
 * XX支队网上派车管理系统 - 创建派遣命令
 */

require_once '../config.php';
require_once '../includes/functions.php';

// 检查登录
if (!isLoggedIn()) {
    redirect('../index.php');
}

$user = getCurrentUser();
if (!$user || $user['level'] != 1) {
    redirect('../logout.php');
}

// 获取申请ID
$application_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($application_id == 0) {
    $_SESSION['message'] = '无效的申请ID';
    $_SESSION['message_type'] = 'error';
    redirect('dispatch.php');
}

// 获取申请详情
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT a.*, u.unit_name 
                       FROM applications a 
                       JOIN users u ON a.applicant_id = u.id 
                       WHERE a.id = ? AND a.status = 3");
$stmt->bind_param("i", $application_id);
$stmt->execute();
$application = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$application) {
    $_SESSION['message'] = '申请不存在或状态不正确';
    $_SESSION['message_type'] = 'error';
    $conn->close();
    redirect('dispatch.php');
}

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_number = trim($_POST['vehicle_number']);
    $driver_name = trim($_POST['driver_name']);
    $approver = trim($_POST['approver']);
    $dispatcher = trim($_POST['dispatcher']);
    $start_end_location = trim($_POST['start_end_location']);
    
    if (empty($vehicle_number) || empty($driver_name) || empty($approver) || empty($dispatcher)) {
        $_SESSION['message'] = '请填写所有必填项';
        $_SESSION['message_type'] = 'error';
    } else {
        // 生成派遣单号
        $dispatch_no = generateDispatchNo();
        
        // 创建派遣命令
        $stmt = $conn->prepare("INSERT INTO dispatch_orders 
                               (dispatch_no, application_id, dispatch_date, unit_name, task_name, 
                                start_end_location, approver, task_receiver, dispatcher, 
                                vehicle_number, vehicle_type, driver_name, leader_name, dispatch_time) 
                               VALUES (?, ?, CURDATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sissssssssss", $dispatch_no, $application_id, $application['unit_name'], 
                         $application['reason'], $start_end_location, $approver, $driver_name, 
                         $dispatcher, $vehicle_number, $application['vehicle_type'], 
                         $driver_name, $application['leader_name']);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = '派遣命令创建成功！派遣单号：' . $dispatch_no;
            $_SESSION['message_type'] = 'success';
            $stmt->close();
            $conn->close();
            redirect('dispatch.php');
        } else {
            $_SESSION['message'] = '创建失败，请稍后重试';
            $_SESSION['message_type'] = 'error';
        }
        $stmt->close();
    }
}

$conn->close();

$page_title = '创建派遣命令';
require_once '../includes/header.php';

// 获取车辆列表和驾驶员列表
$vehicles = getVehicleList();
$drivers = getDriverList();
?>

<div class="content-box">
    <div class="box-header">
        创建车辆派遣命令
    </div>
    <div class="box-content">
        <form method="POST" action="">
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
                    <label class="form-label">车型</label>
                    <input type="text" class="form-control" value="<?php echo h($application['vehicle_type']); ?>" readonly>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">带车干部</label>
                    <input type="text" class="form-control" value="<?php echo h($application['leader_name']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">计划出车时间</label>
                    <input type="text" class="form-control" value="<?php echo formatDateTime($application['planned_time']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">事由</label>
                    <input type="text" class="form-control" value="<?php echo mb_substr(h($application['reason']), 0, 30) . '...'; ?>" readonly>
                </div>
            </div>
            
            <hr style="margin: 30px 0;">
            
            <h4 style="margin-bottom: 20px; color: var(--army-green);">派遣信息</h4>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">车牌号 <span style="color: red;">*</span></label>
                    <select name="vehicle_number" class="form-control" required>
                        <option value="">请选择车牌号</option>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <option value="<?php echo h($vehicle['vehicle_number']); ?>">
                                <?php echo h($vehicle['vehicle_number']); ?> (<?php echo h($vehicle['vehicle_type']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">驾驶员 <span style="color: red;">*</span></label>
                    <select name="driver_name" class="form-control" required>
                        <option value="">请选择驾驶员</option>
                        <?php foreach ($drivers as $driver): ?>
                            <option value="<?php echo h($driver['name']); ?>">
                                <?php echo h($driver['name']); ?> (<?php echo h($driver['license_type']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">起止地点 <span style="color: red;">*</span></label>
                    <input type="text" name="start_end_location" class="form-control" placeholder="如：支队→训练场" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">批准人 <span style="color: red;">*</span></label>
                    <input type="text" name="approver" class="form-control" placeholder="请输入批准人姓名" required>
                </div>
                <div class="form-group">
                    <label class="form-label">派车人 <span style="color: red;">*</span></label>
                    <input type="text" name="dispatcher" class="form-control" placeholder="请输入派车人姓名" required>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 40px; font-size: 16px;">
                    创建派遣命令
                </button>
                <a href="dispatch.php" class="btn btn-secondary" style="margin-left: 20px; padding: 12px 40px;">
                    返回
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>