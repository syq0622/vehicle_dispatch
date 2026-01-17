<?php
/**
 * XX支队网上派车管理系统 - 车辆回场销单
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

// 获取派遣ID
$dispatch_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($dispatch_id == 0) {
    $_SESSION['message'] = '无效的派遣ID';
    $_SESSION['message_type'] = 'error';
    redirect('dispatch.php');
}

// 获取派遣详情
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT do.*, a.reason, a.leader_name 
                       FROM dispatch_orders do 
                       JOIN applications a ON do.application_id = a.id 
                       WHERE do.id = ? AND do.status = 1");
$stmt->bind_param("i", $dispatch_id);
$stmt->execute();
$dispatch = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$dispatch) {
    $_SESSION['message'] = '派遣记录不存在或状态不正确';
    $_SESSION['message_type'] = 'error';
    $conn->close();
    redirect('dispatch.php');
}

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $return_time = $_POST['return_time'];
    $return_mileage = intval($_POST['return_mileage']);
    $fuel_type = $_POST['fuel_type'];
    $fuel_amount = $_POST['fuel_amount'] ? floatval($_POST['fuel_amount']) : null;
    $leader_comment = trim($_POST['leader_comment']);
    
    if (empty($return_time) || empty($return_mileage)) {
        $_SESSION['message'] = '请填写回场时间和回场里程';
        $_SESSION['message_type'] = 'error';
    } else {
        // 插入回场记录
        $stmt = $conn->prepare("INSERT INTO return_records 
                               (dispatch_id, return_time, return_mileage, fuel_type, fuel_amount, leader_comment) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isisds", $dispatch_id, $return_time, $return_mileage, 
                         $fuel_type, $fuel_amount, $leader_comment);
        
        if ($stmt->execute()) {
            // 更新派遣状态为已回场
            $stmt2 = $conn->prepare("UPDATE dispatch_orders SET status = 2 WHERE id = ?");
            $stmt2->bind_param("i", $dispatch_id);
            $stmt2->execute();
            $stmt2->close();
            
            // 更新车辆当前里程
            if (!empty($fuel_type) && $fuel_type != 'none') {
                $stmt3 = $conn->prepare("UPDATE vehicles SET current_mileage = ? WHERE vehicle_number = ?");
                $stmt3->bind_param("is", $return_mileage, $dispatch['vehicle_number']);
                $stmt3->execute();
                $stmt3->close();
            }
            
            $_SESSION['message'] = '车辆回场登记成功！';
            $_SESSION['message_type'] = 'success';
            $stmt->close();
            $conn->close();
            redirect('dispatch.php');
        } else {
            $_SESSION['message'] = '登记失败，请稍后重试';
            $_SESSION['message_type'] = 'error';
        }
        $stmt->close();
    }
}

$conn->close();

$page_title = '车辆回场销单';
require_once '../includes/header.php';
?>

<div class="content-box">
    <div class="box-header">
        车辆回场销单
    </div>
    <div class="box-content">
        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">派遣单号</label>
                    <input type="text" class="form-control" value="<?php echo h($dispatch['dispatch_no']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">用车单位</label>
                    <input type="text" class="form-control" value="<?php echo h($dispatch['unit_name']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">车牌号</label>
                    <input type="text" class="form-control" value="<?php echo h($dispatch['vehicle_number']); ?>" readonly>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">驾驶员</label>
                    <input type="text" class="form-control" value="<?php echo h($dispatch['driver_name']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">带车干部</label>
                    <input type="text" class="form-control" value="<?php echo h($dispatch['leader_name']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">任务名称</label>
                    <input type="text" class="form-control" value="<?php echo mb_substr(h($dispatch['task_name']), 0, 30) . '...'; ?>" readonly>
                </div>
            </div>
            
            <hr style="margin: 30px 0;">
            
            <h4 style="margin-bottom: 20px; color: var(--army-green);">回场信息</h4>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">回场时间 <span style="color: red;">*</span></label>
                    <input type="datetime-local" name="return_time" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">回场里程(KM) <span style="color: red;">*</span></label>
                    <input type="number" name="return_mileage" class="form-control" placeholder="请输入回场里程" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">加油类别</label>
                    <select name="fuel_type" class="form-control">
                        <option value="none">未加油</option>
                        <option value="0号柴油">0号柴油</option>
                        <option value="92号汽油">92号汽油</option>
                        <option value="95号汽油">95号汽油</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">加油升数</label>
                    <input type="number" name="fuel_amount" class="form-control" placeholder="请输入加油升数" step="0.01">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">带车干部意见建议</label>
                <textarea name="leader_comment" class="form-control" rows="4" placeholder="请输入带车干部的意见建议"></textarea>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn btn-success" style="padding: 12px 40px; font-size: 16px;">
                    确认回场销单
                </button>
                <a href="dispatch.php" class="btn btn-secondary" style="margin-left: 20px; padding: 12px 40px;">
                    返回
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// 设置默认回场时间为当前时间
var now = new Date();
var year = now.getFullYear();
var month = String(now.getMonth() + 1).padStart(2, '0');
var day = String(now.getDate()).padStart(2, '0');
var hours = String(now.getHours()).padStart(2, '0');
var minutes = String(now.getMinutes()).padStart(2, '0');

document.getElementsByName('return_time')[0].value = year + '-' + month + '-' + day + 'T' + hours + ':' + minutes;
</script>

<?php require_once '../includes/footer.php'; ?>