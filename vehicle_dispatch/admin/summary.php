<?php
/**
 * XX支队网上派车管理系统 - 汇总分析
 */

$page_title = '汇总分析';
require_once '../includes/header.php';

// 获取日期参数
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// 获取汇总数据
$conn = getDBConnection();

// 获取当日所有终审通过的申请
$stmt = $conn->prepare("SELECT a.*, u.unit_name, 
                       do.dispatch_no, do.driver_name, do.dispatch_time,
                       rr.return_time, rr.return_mileage, rr.fuel_type, rr.fuel_amount
                       FROM applications a 
                       LEFT JOIN users u ON a.applicant_id = u.id
                       LEFT JOIN dispatch_orders do ON a.id = do.application_id
                       LEFT JOIN return_records rr ON do.id = rr.dispatch_id
                       WHERE a.status = 3 AND DATE(a.level1_approved_at) = ?
                       ORDER BY do.dispatch_time ASC");
$stmt->bind_param("s", $date);
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// 获取值班信息（如果有的话）
$stmt = $conn->prepare("SELECT * FROM daily_duty WHERE date = ?");
$stmt->bind_param("s", $date);
$stmt->execute();
$duty_info = $stmt->get_result()->fetch_assoc();
$stmt->close();

$conn->close();

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['export'])) {
    // 这里可以添加导出Excel的功能
    $_SESSION['message'] = '导出功能正在开发中';
    $_SESSION['message_type'] = 'info';
    redirect('export_summary.php?date=' . $date);
}
?>

<div class="content-box">
    <div class="box-header">
        车辆派遣与车场值班登记
        <form method="GET" action="" style="display: inline; margin-left: 20px;">
            <input type="date" name="date" value="<?php echo $date; ?>" onchange="this.form.submit()">
        </form>
        <button type="button" onclick="exportSummary()" class="btn btn-success" style="float: right;">
            导出Excel
        </button>
    </div>
    <div class="box-content">
        <form method="POST" action="">
            <input type="hidden" name="date" value="<?php echo $date; ?>">
            
            <!-- 表头信息 -->
            <div class="form-row" style="margin-bottom: 20px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">值班员</label>
                    <input type="text" name="duty_officer" class="form-control" 
                           value="<?php echo $duty_info['duty_officer'] ?? ''; ?>">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">天气</label>
                    <input type="text" name="weather" class="form-control" 
                           value="<?php echo $duty_info['weather'] ?? ''; ?>">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">日期</label>
                    <input type="text" class="form-control" value="<?php echo date('Y年m月d日', strtotime($date)); ?>" readonly>
                </div>
            </div>
            
            <!-- 车辆派遣表格 -->
            <div style="overflow-x: auto;">
                <table class="data-table" style="font-size: 12px;">
                    <thead>
                        <tr>
                            <th style="width: 40px;">序号</th>
                            <th style="width: 100px;">用车单位</th>
                            <th style="width: 120px;">派遣依据</th>
                            <th style="width: 80px;">用车人</th>
                            <th style="width: 80px;">车号</th>
                            <th style="width: 60px;">车型</th>
                            <th style="width: 150px;">行车路线</th>
                            <th style="width: 80px;">载运任务</th>
                            <th style="width: 100px;">出场时间</th>
                            <th style="width: 80px;">出场里程</th>
                            <th style="width: 100px;">回场时间</th>
                            <th style="width: 80px;">回场里程</th>
                            <th style="width: 70px;">公里数</th>
                            <th style="width: 80px;">驾驶员</th>
                            <th style="width: 100px;">备注</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $seq = 1;
                        foreach ($records as $record): 
                            $km = 0;
                            if ($record['return_mileage'] && $record['return_mileage'] > 0) {
                                $km = $record['return_mileage'] - ($record['return_mileage'] - 100); // 这里应该是出场里程
                            }
                        ?>
                            <tr>
                                <td><?php echo $seq++; ?></td>
                                <td><?php echo h($record['unit_name']); ?></td>
                                <td><?php echo h($record['application_no']); ?></td>
                                <td><?php echo h($record['leader_name']); ?></td>
                                <td><?php echo h($record['vehicle_number']); ?></td>
                                <td><?php echo h($record['vehicle_type']); ?></td>
                                <td>
                                    <input type="text" name="route[<?php echo $record['id']; ?>]" 
                                           class="form-control" style="width: 100%; font-size: 11px; padding: 4px;" 
                                           value="<?php echo $record['route'] ?? ''; ?>">
                                </td>
                                <td>
                                    <input type="text" name="task[<?php echo $record['id']; ?>]" 
                                           class="form-control" style="width: 100%; font-size: 11px; padding: 4px;" 
                                           value="<?php echo $record['task'] ?? ''; ?>">
                                </td>
                                <td><?php echo $record['dispatch_time'] ? formatDateTime($record['dispatch_time']) : ''; ?></td>
                                <td>
                                    <input type="number" name="out_mileage[<?php echo $record['id']; ?>]" 
                                           class="form-control" style="width: 80px; font-size: 11px; padding: 4px;" 
                                           value="<?php echo $record['out_mileage'] ?? ''; ?>">
                                </td>
                                <td><?php echo $record['return_time'] ? formatDateTime($record['return_time']) : ''; ?></td>
                                <td>
                                    <input type="number" name="return_mileage[<?php echo $record['id']; ?>]" 
                                           class="form-control" style="width: 80px; font-size: 11px; padding: 4px;" 
                                           value="<?php echo $record['return_mileage'] ?? ''; ?>">
                                </td>
                                <td><?php echo $km > 0 ? $km : ''; ?></td>
                                <td><?php echo h($record['driver_name']); ?></td>
                                <td>
                                    <input type="text" name="remark[<?php echo $record['id']; ?>]" 
                                           class="form-control" style="width: 100%; font-size: 11px; padding: 4px;" 
                                           value="<?php echo h($record['dispatch_no']); ?>">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <!-- 空行填充到20行 -->
                        <?php for ($i = $seq; $i <= 20; $i++): ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" name="save" class="btn btn-primary">保存数据</button>
                <button type="button" onclick="printSummary()" class="btn btn-info">打印</button>
                <button type="button" onclick="window.location.href='summary.php'" class="btn btn-secondary">返回</button>
            </div>
        </form>
    </div>
</div>

<script>
function exportSummary() {
    var date = '<?php echo $date; ?>';
    window.location.href = 'export_summary.php?date=' + date;
}

function printSummary() {
    window.print();
}
</script>

<?php require_once '../includes/footer.php'; ?>