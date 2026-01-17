<?php
/**
 * XX支队网上派车管理系统 - 用户注册页面
 */

session_start();
require_once 'config.php';
require_once 'includes/functions.php';

// 如果已登录，跳转到对应页面
if (isLoggedIn()) {
    $user = getCurrentUser();
    if ($user) {
        switch ($user['level']) {
            case 1:
                redirect('admin/dashboard.php');
                break;
            case 2:
                redirect('level2/dashboard.php');
                break;
            case 3:
                redirect('level3/dashboard.php');
                break;
        }
    }
}

// 检查注册开关
if (!REGISTRATION_ENABLED) {
    die("注册功能已关闭，请联系管理员");
}

// 处理注册表单
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $unit_name = trim($_POST['unit_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $unit_phone = trim($_POST['unit_phone']);
    $level = intval($_POST['level']);
    $parent_id = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
    
    // 验证输入
    if (empty($username) || empty($unit_name) || empty($password)) {
        $error = "请填写所有必填项";
    } elseif ($password !== $confirm_password) {
        $error = "两次输入的密码不一致";
    } elseif (strlen($password) < 6) {
        $error = "密码长度不能少于6位";
    } elseif (!in_array($level, [2, 3])) {
        $error = "无效的账号级别";
    } elseif ($level == 3 && empty($parent_id)) {
        $error = "三级账号必须选择所属二级单位";
    } else {
        $conn = getDBConnection();
        
        // 检查用户名是否已存在
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = "用户名已存在，请更换其他用户名";
        } else {
            // 创建新用户
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO users (username, password, unit_name, unit_phone, level, parent_id) 
                                   VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssii", $username, $hashed_password, $unit_name, $unit_phone, $level, $parent_id);
            
            if ($stmt->execute()) {
                $success = "注册成功！请等待管理员审核。默认密码为：123456";
                // 清空表单
                $username = $unit_name = $unit_phone = '';
            } else {
                $error = "注册失败，请稍后重试";
            }
        }
        
        $stmt->close();
        $conn->close();
    }
}

// 获取可选的二级单位（用于三级账号注册）
$conn = getDBConnection();
$result = $conn->query("SELECT id, unit_name FROM users WHERE level = 2 AND status = 1 ORDER BY unit_name");
$level2_units = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户注册 - <?php echo SYSTEM_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #e0e5d7 0%, #c5c9b7 100%);
            min-height: 100vh;
        }
        
        .register-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            border: 3px solid var(--army-green);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header h2 {
            color: var(--army-green);
            font-size: 26px;
            margin-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: var(--army-text);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--army-green);
            box-shadow: 0 0 0 3px rgba(74, 93, 35, 0.1);
            outline: none;
        }
        
        .btn-register {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            font-weight: bold;
            background: linear-gradient(135deg, var(--army-green), var(--army-dark));
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .login-link a {
            color: var(--army-green);
            text-decoration: none;
            font-weight: bold;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .required {
            color: #dc3545;
        }
        
        .alert {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 6px;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
    </style>
    <script>
        function toggleParentSelect() {
            var level = document.getElementById('level').value;
            var parentDiv = document.getElementById('parent-select-div');
            if (level == 3) {
                parentDiv.style.display = 'block';
            } else {
                parentDiv.style.display = 'none';
            }
        }
    </script>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h2>用户注册</h2>
            <p>请填写以下信息完成注册</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" onsubmit="return validateForm()">
            <div class="form-group">
                <label class="form-label">登录名 <span class="required">*</span></label>
                <input type="text" name="username" class="form-control" placeholder="请输入登录名" 
                       value="<?php echo isset($username) ? h($username) : ''; ?>" required>
                <small class="form-text text-muted">登录名将用于系统登录，建议使用单位简称拼音</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">单位名称 <span class="required">*</span></label>
                <input type="text" name="unit_name" class="form-control" placeholder="请输入单位全称" 
                       value="<?php echo isset($unit_name) ? h($unit_name) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">单位电话</label>
                <input type="text" name="unit_phone" class="form-control" placeholder="请输入单位联系电话" 
                       value="<?php echo isset($unit_phone) ? h($unit_phone) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">账号级别 <span class="required">*</span></label>
                <select name="level" id="level" class="form-control" onchange="toggleParentSelect()" required>
                    <option value="">请选择账号级别</option>
                    <option value="2" <?php echo (isset($level) && $level == 2) ? 'selected' : ''; ?>>二级账号（大队/部门）</option>
                    <option value="3" <?php echo (isset($level) && $level == 3) ? 'selected' : ''; ?>>三级账号（基层单位）</option>
                </select>
                <small class="form-text text-muted">
                    二级账号：可审批下属单位申请；三级账号：可提交用车申请
                </small>
            </div>
            
            <div class="form-group" id="parent-select-div" style="display: none;">
                <label class="form-label">所属上级单位 <span class="required">*</span></label>
                <select name="parent_id" class="form-control">
                    <option value="">请选择所属上级单位</option>
                    <?php foreach ($level2_units as $unit): ?>
                        <option value="<?php echo $unit['id']; ?>" 
                                <?php echo (isset($parent_id) && $parent_id == $unit['id']) ? 'selected' : ''; ?>>
                            <?php echo h($unit['unit_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">密码 <span class="required">*</span></label>
                <input type="password" name="password" id="password" class="form-control" placeholder="请输入密码" required>
                <small class="form-text text-muted">密码长度至少6位，建议使用字母+数字组合</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">确认密码 <span class="required">*</span></label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="请再次输入密码" required>
            </div>
            
            <button type="submit" class="btn-register">立即注册</button>
        </form>
        
        <div class="login-link">
            <p>已有账号？ <a href="index.php">立即登录</a></p>
        </div>
    </div>
    
    <script>
        function validateForm() {
            var level = document.getElementById('level').value;
            var parentId = document.getElementsByName('parent_id')[0].value;
            
            if (level == 3 && !parentId) {
                alert('三级账号必须选择所属上级单位！');
                return false;
            }
            
            var password = document.getElementById('password').value;
            var confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                alert('两次输入的密码不一致！');
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>