<?php
/**
 * XX支队网上派车管理系统 - 系统设置
 */

$page_title = '系统设置';
require_once '../includes/header.php';

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registration_enabled = isset($_POST['registration_enabled']) ? 1 : 0;
    $system_name = trim($_POST['system_name']);
    
    setSetting('registration_enabled', $registration_enabled);
    setSetting('system_name', $system_name);
    
    $_SESSION['message'] = '系统设置更新成功';
    $_SESSION['message_type'] = 'success';
    redirect('settings.php');
}

// 获取当前设置
$registration_enabled = getSetting('registration_enabled');
$system_name = getSetting('system_name');
?>

<div class="content-box">
    <div class="box-header">
        系统设置
    </div>
    <div class="box-content">
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">系统名称</label>
                <input type="text" name="system_name" class="form-control" 
                       value="<?php echo h($system_name ?: SYSTEM_NAME); ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <input type="checkbox" name="registration_enabled" value="1" 
                           <?php echo $registration_enabled ? 'checked' : ''; ?>>
                    允许用户注册
                </label>
                <small class="form-text text-muted">
                    如果关闭，用户将无法通过注册页面创建新账号
                </small>
            </div>
            
            <div class="form-group">
                <label class="form-label">默认密码</label>
                <input type="text" class="form-control" value="<?php echo DEFAULT_PASSWORD; ?>" readonly>
                <small class="form-text text-muted">
                    新用户注册或管理员重置密码时使用的默认密码
                </small>
            </div>
            
            <div class="form-group">
                <label class="form-label">管理员账号</label>
                <input type="text" class="form-control" value="<?php echo ADMIN_USERNAME; ?>" readonly>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 40px;">
                    保存设置
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>