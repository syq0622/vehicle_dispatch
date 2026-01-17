<?php
/**
 * XX支队网上派车管理系统 - 用户管理
 */

$page_title = '用户管理';
require_once '../includes/header.php';

// 处理操作
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    
    $conn = getDBConnection();
    
    switch ($action) {
        case 'add':
            // 添加用户
            $username = trim($_POST['username']);
            $unit_name = trim($_POST['unit_name']);
            $level = intval($_POST['level']);
            $parent_id = !empty($_POST['parent_id']) ? intval($_POST['parent_id']) : null;
            $unit_phone = trim($_POST['unit_phone']);
            
            $hashed_password = password_hash(DEFAULT_PASSWORD, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("INSERT INTO users (username, password, unit_name, unit_phone, level, parent_id) 
                                   VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssii", $username, $hashed_password, $unit_name, $unit_phone, $level, $parent_id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '用户添加成功，默认密码：' . DEFAULT_PASSWORD;
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '添加失败，用户名可能已存在';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
            
        case 'edit':
            // 编辑用户
            $user_id = intval($_POST['user_id']);
            $unit_name = trim($_POST['unit_name']);
            $unit_phone = trim($_POST['unit_phone']);
            $status = intval($_POST['status']);
            
            $stmt = $conn->prepare("UPDATE users SET unit_name = ?, unit_phone = ?, status = ? WHERE id = ?");
            $stmt->bind_param("ssii", $unit_name, $unit_phone, $status, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '用户信息更新成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '更新失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
            
        case 'reset_password':
            // 重置密码
            $user_id = intval($_POST['user_id']);
            $hashed_password = password_hash(DEFAULT_PASSWORD, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashed_password, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '密码重置成功，新密码：' . DEFAULT_PASSWORD;
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '密码重置失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
            
        case 'delete':
            // 删除用户
            $user_id = intval($_POST['user_id']);
            
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND id != ?");
            $stmt->bind_param("ii", $user_id, $current_user['id']);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '用户删除成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '删除失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
    }
    
    $conn->close();
    redirect('users.php');
}

// 获取用户列表
$conn = getDBConnection();
$users = $conn->query("SELECT * FROM users WHERE id != {$current_user['id']} ORDER BY level, unit_name");
?>

<div class="content-box">
    <div class="box-header">
        用户管理
        <button type="button" class="btn btn-primary" onclick="showAddModal()" style="float: right;">
            添加用户
        </button>
    </div>
    <div class="box-content">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>用户名</th>
                    <th>单位名称</th>
                    <th>级别</th>
                    <th>电话</th>
                    <th>状态</th>
                    <th>创建时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo h($user['username']); ?></td>
                        <td><?php echo h($user['unit_name']); ?></td>
                        <td>
                            <?php 
                            $level_names = ['', '一级', '二级', '三级'];
                            echo $level_names[$user['level']] ?? '未知';
                            ?>
                        </td>
                        <td><?php echo h($user['unit_phone']); ?></td>
                        <td>
                            <?php if ($user['status'] == 1): ?>
                                <span style="color: green;">启用</span>
                            <?php else: ?>
                                <span style="color: red;">禁用</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo formatDateTime($user['created_at']); ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning" onclick="editUser(<?php echo $user['id']; ?>)">
                                编辑
                            </button>
                            <button type="button" class="btn btn-sm btn-info" onclick="resetPassword(<?php echo $user['id']; ?>)">
                                重置密码
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteUser(<?php echo $user['id']; ?>)">
                                删除
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 添加用户模态框 -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>添加用户</h3>
            <span class="modal-close" onclick="closeModal('addModal')">&times;</span>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label class="form-label">用户名 <span style="color: red;">*</span></label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">单位名称 <span style="color: red;">*</span></label>
                <input type="text" name="unit_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">单位电话</label>
                <input type="text" name="unit_phone" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">账号级别 <span style="color: red;">*</span></label>
                <select name="level" class="form-control" required>
                    <option value="">请选择级别</option>
                    <option value="2">二级账号</option>
                    <option value="3">三级账号</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">默认密码</label>
                <input type="text" class="form-control" value="<?php echo DEFAULT_PASSWORD; ?>" readonly>
            </div>
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">添加用户</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">取消</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddModal() {
    document.getElementById('addModal').style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function editUser(userId) {
    // 这里可以实现编辑用户的逻辑
    alert('编辑功能请根据实际需求扩展');
}

function resetPassword(userId) {
    if (confirm('确定要重置该用户的密码吗？')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '';
        
        var actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'reset_password';
        form.appendChild(actionInput);
        
        var userInput = document.createElement('input');
        userInput.type = 'hidden';
        userInput.name = 'user_id';
        userInput.value = userId;
        form.appendChild(userInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteUser(userId) {
    if (confirm('确定要删除该用户吗？此操作不可恢复！')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '';
        
        var actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'delete';
        form.appendChild(actionInput);
        
        var userInput = document.createElement('input');
        userInput.type = 'hidden';
        userInput.name = 'user_id';
        userInput.value = userId;
        form.appendChild(userInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// 点击模态框外部关闭
window.onclick = function(event) {
    if (event.target.className === 'modal') {
        event.target.style.display = 'none';
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>