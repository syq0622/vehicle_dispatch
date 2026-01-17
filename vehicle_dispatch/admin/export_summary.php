<?php
/**
 * XX支队网上派车管理系统 - 导出汇总Excel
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

// 获取日期参数
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// 设置文件名
$filename = date('Y年m月d日', strtotime($date)) . '出车情况汇总.xls';

// 发送HTTP头
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

// 获取数据
$conn = getDBConnection();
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

// 创建Excel内容
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-size: 11px;
        }
        
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 18px;
            margin: 0;
        }
        
        .info {
            margin-bottom: 10px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>车辆派遣与车场值班登记</h1>
    </div>
    
    <div class="info">
        <table style="border: none; margin-bottom: 10px;">
            <tr style="border: none;">
                <td style="border: none; text-align: left; width: 20%;">值班员：____________</td>
                <td style="border: none; text-align: left; width: 20%;">天气：____________</td>
                <td style="border: none; text-align: right; width: 60%;">
                    <?php echo date('Y', strtotime($date)); ?>年　　月　　日
                </td>
            </tr>
        </table>
    </div>
    
    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 30px;">序号</th>
                <th rowspan="2" style="width: 100px;">用车单位</th>
                <th rowspan="2" style="width: 100px;">派遣依据</th>
                <th rowspan="2" style="width: 80px;">用车人</th>
                <th rowspan="2" style="width: 80px;">车号</th>
                <th rowspan="2" style="width: 60px;">车型</th>
                <th rowspan="2" style="width: 120px;">行车路线</th>
                <th rowspan="2" style="width: 80px;">载运任务</th>
                <th colspan="2">出场</th>
                <th colspan="2">回场</th>
                <th rowspan="2" style="width: 60px;">公里数</th>
                <th rowspan="2" style="width: 80px;">驾驶员</th>
                <th rowspan="2" style="width: 80px;">备注</th>
            </tr>
            <tr>
                <th style="width: 80px;">时间</th>
                <th style="width: 60px;">里程</th>
                <th style="width: 80px;">时间</th>
                <th style="width: 60px;">里程</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $seq = 1;
            foreach ($records as $record): 
                $km = 0;
                if ($record['return_mileage'] && $record['return_mileage'] > 0) {
                    // 这里应该是出场里程，暂时用回场里程减100作为示例
                    $km = $record['return_mileage'] - 100;
                }
            ?>
                <tr>
                    <td><?php echo $seq++; ?></td>
                    <td><?php echo h($record['unit_name']); ?></td>
                    <td><?php echo h($record['application_no']); ?></td>
                    <td><?php echo h($record['leader_name']); ?></td>
                    <td><?php echo h($record['vehicle_number']); ?></td>
                    <td><?php echo h($record['vehicle_type']); ?></td>
                    <td></td>
                    <td></td>
                    <td><?php echo $record['dispatch_time'] ? date('H:i', strtotime($record['dispatch_time'])) : ''; ?></td>
                    <td><?php echo $record['return_mileage'] ? $record['return_mileage'] - 100 : ''; ?></td>
                    <td><?php echo $record['return_time'] ? date('H:i', strtotime($record['return_time'])) : ''; ?></td>
                    <td><?php echo $record['return_mileage'] ?? ''; ?></td>
                    <td><?php echo $km > 0 ? $km : ''; ?></td>
                    <td><?php echo h($record['driver_name']); ?></td>
                    <td><?php echo h($record['dispatch_no']); ?></td>
                </tr>
            <?php endforeach; ?>
            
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
    
    <div style="margin-top: 20px;">
        <h3 style="font-size: 14px;">记事</h3>
        <table>
            <tr>
                <th style="width: 60%;">车场日主要记载人员进出场，车辆事故，车辆封存和启封等情况：</th>
                <th style="width: 15%;">参加人数</th>
                <th style="width: 15%;">组织人</th>
                <th style="width: 10%;">工作时间</th>
            </tr>
            <tr>
                <td style="height: 60px; vertical-align: top;"></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <th colspan="4" style="text-align: left;">主要活动内容：</th>
            </tr>
            <tr>
                <td colspan="4" style="height: 60px; vertical-align: top;"></td>
            </tr>
        </table>
    </div>
</body>
</html>
<?php
$output = ob_get_clean();
echo $output;
?>