<?php
/**
 * XX支队网上派车管理系统 - 首页
 */

session_start();
require_once 'config.php';
require_once 'includes/functions.php';

// 如果已登录，根据级别跳转到对应页面
if (isLoggedIn()) {
    $user = getCurrentUser();
    if ($user) {
        switch ($user['level']) {
            case 1: // 一级账号
                redirect('admin/dashboard.php');
                break;
            case 2: // 二级账号
                redirect('level2/dashboard.php');
                break;
            case 3: // 三级账号
                redirect('level3/dashboard.php');
                break;
        }
    }
}

// 处理登录表单
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "请输入用户名和密码";
    } else {
        $conn = getDBConnection();
        
        // 检查是否是admin用户
        if ($username === ADMIN_USERNAME) {
            if ($password === ADMIN_PASSWORD) {
                // admin用户验证成功，检查数据库
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND status = 1");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
                $stmt->close();
                
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['level'] = $user['level'];
                    redirect('admin/dashboard.php');
                } else {
                    $error = "用户不存在或被禁用";
                }
            } else {
                $error = "密码错误";
            }
        } else {
            // 普通用户验证
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND status = 1");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
            
            if ($user) {
                // 验证密码
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['level'] = $user['level'];
                    
                    // 根据级别跳转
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
                } else {
                    $error = "密码错误";
                }
            } else {
                $error = "用户不存在或被禁用";
            }
        }
        
        $conn->close();
    }
}

// 检查是否需要安装
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn->connect_error) {
    die("数据库连接失败，请检查config.php配置");
}

// 检查数据库是否存在
$dbCheck = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . DB_NAME . "'");
if (!$dbCheck || $dbCheck->num_rows === 0) {
    echo "<div style='text-align: center; margin-top: 50px;'>";
    echo "<h2>系统尚未安装</h2>";
    echo "<p><a href='install.php' class='btn btn-primary'>点击安装系统</a></p>";
    echo "</div>";
    exit;
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SYSTEM_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #e0e5d7 0%, #c5c9b7 100%);
            min-height: 100vh;
        }
        
        .login-container {
            max-width: 450px;
            margin: 120px auto;
            padding: 50px 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            border: 3px solid var(--army-green);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .login-header .logo {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--army-green), var(--army-dark));
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 40px;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .login-header h2 {
            color: var(--army-green);
            font-size: 26px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .login-header p {
            color: #666;
            font-size: 14px;
        }
        
        .form-control {
            padding: 14px 16px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 6px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--army-green);
            box-shadow: 0 0 0 3px rgba(74, 93, 35, 0.1);
        }
        
        .btn-login {
            width: 100%;
            padding: 16px;
            font-size: 18px;
            font-weight: bold;
            background: linear-gradient(135deg, var(--army-green), var(--army-dark));
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .register-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .register-link a {
            color: var(--army-green);
            text-decoration: none;
            font-weight: bold;
        }
        
        .register-link a:hover {
            text-decoration: underline;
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
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo">军</div>
            <h2><?php echo SYSTEM_NAME; ?></h2>
            <p>请使用您的账号登录系统</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">用户名</label>
                <input type="text" name="username" class="form-control" placeholder="请输入用户名" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">密码</label>
                <input type="password" name="password" class="form-control" placeholder="请输入密码" required>
            </div>
            
            <button type="submit" class="btn-login">登录系统</button>
        </form>
        
        <?php if (REGISTRATION_ENABLED): ?>
        <div class="register-link">
            <p>还没有账号？ <a href="register.php">立即注册</a></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>