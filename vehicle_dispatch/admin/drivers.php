<?php
/**
 * XX支队网上派车管理系统 - 驾驶员管理
 */

$page_title = '驾驶员管理';
require_once '../includes/header.php';

// 处理操作
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $conn = getDBConnection();
    
    switch ($action) {
        case 'add':
            $name = trim($_POST['name']);
            $phone = trim($_POST['phone']);
            $license_type = trim($_POST['license_type']);
            
            $stmt = $conn->prepare("INSERT INTO drivers (name, phone, license_type) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $phone, $license_type);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '驾驶员添加成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '添加失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
            
        case 'edit':
            $id = intval($_POST['id']);
            $name = trim($_POST['name']);
            $phone = trim($_POST['phone']);
            $license_type = trim($_POST['license_type']);
            $status = intval($_POST['status']);
            
            $stmt = $conn->prepare("UPDATE drivers SET name = ?, phone = ?, license_type = ?, status = ? WHERE id = ?");
            $stmt->bind_param("sssii", $name, $phone, $license_type, $status, $id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '驾驶员信息更新成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '更新失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
            
        case 'delete':
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("DELETE FROM drivers WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '驾驶员删除成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '删除失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
    }
    
    $conn->close();
    redirect('drivers.php');
}

// 获取驾驶员列表
$conn = getDBConnection();
$drivers = $conn->query("SELECT * FROM drivers ORDER BY name");
?>

<div class="content-box">
    <div class="box-header">
        驾驶员管理
        <button type="button" class="btn btn-primary" onclick="showAddModal()" style="float: right;">
            添加驾驶员
        </button>
    </div>
    <div class="box-content">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>姓名</th>
                    <th>联系电话</th>
                    <th>驾照类型</th>
                    <th>状态</th>
                    <th>创建时间</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($driver = $drivers->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $driver['id']; ?></td>
                        <td><?php echo h($driver['name']); ?></td>
                        <td><?php echo h($driver['phone']); ?></td>
                        <td><?php echo h($driver['license_type']); ?></td>
                        <td>
                            <?php if ($driver['status'] == 1): ?>
                                <span style="color: green;">在职</span>
                            <?php else: ?>
                                <span style="color: red;">离职</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo formatDateTime($driver['created_at']); ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning" onclick="editDriver(<?php echo htmlspecialchars(json_encode($driver)); ?>)">
                                编辑
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteDriver(<?php echo $driver['id']; ?>)">
                                删除
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 添加/编辑驾驶员模态框 -->
<div id="driverModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">添加驾驶员</h3>
            <span class="modal-close" onclick="closeModal('driverModal')">&times;</span>
        </div>
        <form method="POST" action="" id="driverForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="driverId">
            
            <div class="form-group">
                <label class="form-label">姓名 <span style="color: red;">*</span></label>
                <input type="text" name="name" id="driverName" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">联系电话</label>
                <input type="text" name="phone" id="driverPhone" class="form-control">
            </div>
            
            <div class="form-group">
                <label class="form-label">驾照类型</label>
                <select name="license_type" id="licenseType" class="form-control">
                    <option value="">请选择驾照类型</option>
                    <option value="A1">A1</option>
                    <option value="A2">A2</option>
                    <option value="B1">B1</option>
                    <option value="B2">B2</option>
                    <option value="C1">C1</option>
                    <option value="C2">C2</option>
                </select>
            </div>
            
            <div class="form-group" id="statusGroup" style="display: none;">
                <label class="form-label">状态</label>
                <select name="status" id="driverStatus" class="form-control">
                    <option value="1">在职</option>
                    <option value="0">离职</option>
                </select>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">保存</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('driverModal')">取消</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddModal() {
    document.getElementById('modalTitle').textContent = '添加驾驶员';
    document.getElementById('formAction').value = 'add';
    document.getElementById('driverForm').reset();
    document.getElementById('statusGroup').style.display = 'none';
    document.getElementById('driverModal').style.display = 'block';
}

function editDriver(driver) {
    document.getElementById('modalTitle').textContent = '编辑驾驶员';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('driverId').value = driver.id;
    document.getElementById('driverName').value = driver.name;
    document.getElementById('driverPhone').value = driver.phone || '';
    document.getElementById('licenseType').value = driver.license_type || '';
    document.getElementById('driverStatus').value = driver.status;
    document.getElementById('statusGroup').style.display = 'block';
    document.getElementById('driverModal').style.display = 'block';
}

function deleteDriver(id) {
    if (confirm('确定要删除该驾驶员吗？此操作不可恢复！')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '';
        
        var actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'delete';
        form.appendChild(actionInput);
        
        var idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = id;
        form.appendChild(idInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// 点击模态框外部关闭
window.onclick = function(event) {
    if (event.target.className === 'modal') {
        event.target.style.display = 'none';
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>