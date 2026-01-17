<?php
/**
 * XX支队网上派车管理系统 - 车辆管理
 */

$page_title = '车辆管理';
require_once '../includes/header.php';

// 处理操作
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $conn = getDBConnection();
    
    switch ($action) {
        case 'add':
            $vehicle_number = trim($_POST['vehicle_number']);
            $vehicle_type = $_POST['vehicle_type'];
            $vehicle_model = trim($_POST['vehicle_model']);
            $current_mileage = intval($_POST['current_mileage']);
            
            $stmt = $conn->prepare("INSERT INTO vehicles (vehicle_number, vehicle_type, vehicle_model, current_mileage) 
                                   VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $vehicle_number, $vehicle_type, $vehicle_model, $current_mileage);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '车辆添加成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '添加失败，车牌号可能已存在';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
            
        case 'edit':
            $id = intval($_POST['id']);
            $vehicle_number = trim($_POST['vehicle_number']);
            $vehicle_type = $_POST['vehicle_type'];
            $vehicle_model = trim($_POST['vehicle_model']);
            $current_mileage = intval($_POST['current_mileage']);
            $status = intval($_POST['status']);
            
            $stmt = $conn->prepare("UPDATE vehicles SET vehicle_number = ?, vehicle_type = ?, 
                                   vehicle_model = ?, current_mileage = ?, status = ? WHERE id = ?");
            $stmt->bind_param("sssiii", $vehicle_number, $vehicle_type, $vehicle_model, 
                            $current_mileage, $status, $id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '车辆信息更新成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '更新失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
            
        case 'delete':
            $id = intval($_POST['id']);
            $stmt = $conn->prepare("DELETE FROM vehicles WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = '车辆删除成功';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = '删除失败';
                $_SESSION['message_type'] = 'error';
            }
            $stmt->close();
            break;
    }
    
    $conn->close();
    redirect('vehicles.php');
}

// 获取车辆列表
$conn = getDBConnection();
$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY vehicle_number");
?>

<div class="content-box">
    <div class="box-header">
        车辆管理
        <button type="button" class="btn btn-primary" onclick="showAddModal()" style="float: right;">
            添加车辆
        </button>
    </div>
    <div class="box-content">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>车牌号</th>
                    <th>车型</th>
                    <th>车辆型号</th>
                    <th>当前里程(KM)</th>
                    <th>状态</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($vehicle = $vehicles->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $vehicle['id']; ?></td>
                        <td><?php echo h($vehicle['vehicle_number']); ?></td>
                        <td><?php echo h($vehicle['vehicle_type']); ?></td>
                        <td><?php echo h($vehicle['vehicle_model']); ?></td>
                        <td><?php echo number_format($vehicle['current_mileage']); ?></td>
                        <td>
                            <?php if ($vehicle['status'] == 1): ?>
                                <span style="color: green;">可用</span>
                            <?php else: ?>
                                <span style="color: red;">不可用</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning" onclick="editVehicle(<?php echo htmlspecialchars(json_encode($vehicle)); ?>)">
                                编辑
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteVehicle(<?php echo $vehicle['id']; ?>)">
                                删除
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 添加/编辑车辆模态框 -->
<div id="vehicleModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">添加车辆</h3>
            <span class="modal-close" onclick="closeModal('vehicleModal')">&times;</span>
        </div>
        <form method="POST" action="" id="vehicleForm">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="vehicleId">
            
            <div class="form-group">
                <label class="form-label">车牌号 <span style="color: red;">*</span></label>
                <input type="text" name="vehicle_number" id="vehicleNumber" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">车型 <span style="color: red;">*</span></label>
                <select name="vehicle_type" id="vehicleType" class="form-control" required>
                    <option value="">请选择车型</option>
                    <option value="大车">大车</option>
                    <option value="小车">小车</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">车辆型号</label>
                <input type="text" name="vehicle_model" id="vehicleModel" class="form-control" placeholder="如：东风、解放等">
            </div>
            
            <div class="form-group">
                <label class="form-label">当前里程数(KM)</label>
                <input type="number" name="current_mileage" id="currentMileage" class="form-control" value="0">
            </div>
            
            <div class="form-group" id="statusGroup" style="display: none;">
                <label class="form-label">状态</label>
                <select name="status" id="vehicleStatus" class="form-control">
                    <option value="1">可用</option>
                    <option value="0">不可用</option>
                </select>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">保存</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('vehicleModal')">取消</button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddModal() {
    document.getElementById('modalTitle').textContent = '添加车辆';
    document.getElementById('formAction').value = 'add';
    document.getElementById('vehicleForm').reset();
    document.getElementById('statusGroup').style.display = 'none';
    document.getElementById('vehicleModal').style.display = 'block';
}

function editVehicle(vehicle) {
    document.getElementById('modalTitle').textContent = '编辑车辆';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('vehicleId').value = vehicle.id;
    document.getElementById('vehicleNumber').value = vehicle.vehicle_number;
    document.getElementById('vehicleType').value = vehicle.vehicle_type;
    document.getElementById('vehicleModel').value = vehicle.vehicle_model || '';
    document.getElementById('currentMileage').value = vehicle.current_mileage;
    document.getElementById('vehicleStatus').value = vehicle.status;
    document.getElementById('statusGroup').style.display = 'block';
    document.getElementById('vehicleModal').style.display = 'block';
}

function deleteVehicle(id) {
    if (confirm('确定要删除该车辆吗？此操作不可恢复！')) {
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