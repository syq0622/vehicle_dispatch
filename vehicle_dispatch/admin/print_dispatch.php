<?php
/**
 * XX支队网上派车管理系统 - 打印派遣单（附件3格式）
 */

require_once '../config.php';
require_once '../includes/functions.php';

// 获取派遣ID
$dispatch_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($dispatch_id == 0) {
    die('无效的派遣ID');
}

// 获取派遣详情
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT do.*, a.unit_name, a.reason 
                       FROM dispatch_orders do 
                       JOIN applications a ON do.application_id = a.id 
                       WHERE do.id = ?");
$stmt->bind_param("i", $dispatch_id);
$stmt->execute();
$dispatch = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$dispatch) {
    die('派遣记录不存在');
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>车辆派遣命令 - <?php echo $dispatch['dispatch_no']; ?></title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "SimSun", "Microsoft YaHei", serif;
            font-size: 12px;
            line-height: 1.4;
            background: white;
        }
        
        .page {
            width: 210mm;
            height: 148mm; /* A5横向 */
            padding: 10mm;
            margin: 0 auto;
            page-break-after: always;
            border: 1px solid #ccc;
            position: relative;
        }
        
        .page:last-child {
            page-break-after: auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .header h1 {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 4px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .info-item {
            display: flex;
            align-items: center;
        }
        
        .info-item label {
            font-weight: bold;
            margin-right: 5px;
        }
        
        .info-item .value {
            border-bottom: 1px solid #000;
            min-width: 100px;
            padding: 2px 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
        }
        
        table, th, td {
            border: 1px solid #000;
        }
        
        th, td {
            padding: 4px 6px;
            text-align: left;
            vertical-align: top;
        }
        
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        
        .vehicle-cell {
            height: 80px;
        }
        
        .footer {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
        }
        
        .footer-item {
            display: flex;
            align-items: center;
        }
        
        .page-number {
            position: absolute;
            top: 5mm;
            right: 10mm;
            font-size: 11px;
        }
        
        .task-feedback {
            margin-top: 15px;
            border-top: 2px solid #000;
            padding-top: 10px;
        }
        
        .feedback-row {
            display: flex;
            margin-bottom: 8px;
        }
        
        .feedback-label {
            width: 120px;
            font-weight: bold;
        }
        
        .feedback-value {
            flex: 1;
            border-bottom: 1px solid #000;
            min-height: 25px;
        }
        
        .signature {
            text-align: right;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <!-- 第1联：存根 -->
    <div class="page">
        <div class="page-number">共4联 第1联 存根</div>
        <div class="header">
            <h1>车 辆 派 遣 命 令</h1>
        </div>
        
        <div class="info-row">
            <div class="info-item">
                <label>编 号：</label>
                <span class="value"><?php echo h($dispatch['dispatch_no']); ?></span>
            </div>
            <div class="info-item">
                <label>日 期：</label>
                <span class="value"><?php echo date('Y年m月d日', strtotime($dispatch['dispatch_date'])); ?></span>
            </div>
        </div>
        
        <table>
            <tr>
                <th style="width: 15%;">用车单位</th>
                <td style="width: 35%;"><?php echo h($dispatch['unit_name']); ?></td>
                <th style="width: 15%;">运量</th>
                <td style="width: 10%;"></td>
                <th style="width: 10%;">立方</th>
                <th style="width: 15%;">承运单位</th>
                <td></td>
            </tr>
            <tr>
                <th>任务名称</th>
                <td><?php echo h($dispatch['task_name']); ?></td>
                <th></th>
                <th>人</th>
                <th>牵载装备</th>
                <td></td>
                <th>门</th>
            </tr>
            <tr>
                <th>任务里程</th>
                <td></td>
                <th></th>
                <th>吨</th>
                <th></th>
                <td></td>
                <th>台</th>
            </tr>
            <tr>
                <th>报到时间</th>
                <td></td>
                <th>批准人</th>
                <td colspan="2"><?php echo h($dispatch['approver']); ?></td>
                <th>车公里种类</th>
                <td></td>
            </tr>
            <tr>
                <th>报到地点</th>
                <td></td>
                <th>受领任务人</th>
                <td colspan="2"><?php echo h($dispatch['task_receiver']); ?></td>
                <th>联系人</th>
                <td><?php echo h($dispatch['leader_name']); ?></td>
            </tr>
            <tr>
                <th>起止地点</th>
                <td><?php echo h($dispatch['start_end_location']); ?></td>
                <th>用车期限</th>
                <td colspan="2"></td>
                <th>联系电话</th>
                <td></td>
            </tr>
        </table>
        
        <table>
            <tr>
                <th style="width: 30%;">车 辆</th>
                <th style="width: 20%;">车号</th>
                <th style="width: 15%;">车型</th>
                <th style="width: 20%;">驾驶员</th>
                <th style="width: 15%;">趟次</th>
            </tr>
            <tr class="vehicle-cell">
                <td></td>
                <td><?php echo h($dispatch['vehicle_number']); ?></td>
                <td><?php echo h($dispatch['vehicle_type']); ?></td>
                <td><?php echo h($dispatch['driver_name']); ?></td>
                <td></td>
            </tr>
        </table>
        
        <div class="footer">
            <div class="footer-item">
                <label>派车时间：</label>
                <span class="value"><?php echo $dispatch['dispatch_time'] ? date('Y年m月d日 H时i分', strtotime($dispatch['dispatch_time'])) : ''; ?></span>
            </div>
            <div class="footer-item">
                <label>派车人：</label>
                <span class="value"><?php echo h($dispatch['dispatcher']); ?></span>
            </div>
            <div class="footer-item">
                <label>带车干部：</label>
                <span class="value"><?php echo h($dispatch['leader_name']); ?></span>
            </div>
        </div>
        
        <div style="margin-top: 15px;">
            <label>备 注：</label>
            <div style="border: 1px solid #000; min-height: 40px; padding: 5px;"></div>
        </div>
    </div>
    
    <!-- 第2联：随车 -->
    <div class="page">
        <div class="page-number">共4联 第2联 随车</div>
        <div class="header">
            <h1>车 辆 派 遣 命 令</h1>
        </div>
        
        <div class="info-row">
            <div class="info-item">
                <label>编 号：</label>
                <span class="value"><?php echo h($dispatch['dispatch_no']); ?></span>
            </div>
            <div class="info-item">
                <label>日 期：</label>
                <span class="value"><?php echo date('Y年m月d日', strtotime($dispatch['dispatch_date'])); ?></span>
            </div>
        </div>
        
        <table>
            <tr>
                <th style="width: 15%;">用车单位</th>
                <td style="width: 35%;"><?php echo h($dispatch['unit_name']); ?></td>
                <th style="width: 15%;">运量</th>
                <td style="width: 10%;"></td>
                <th style="width: 10%;">立方</th>
                <th style="width: 15%;">承运单位</th>
                <td></td>
            </tr>
            <tr>
                <th>任务名称</th>
                <td><?php echo h($dispatch['task_name']); ?></td>
                <th></th>
                <th>人</th>
                <th>牵载装备</th>
                <td></td>
                <th>门</th>
            </tr>
            <tr>
                <th>任务里程</th>
                <td></td>
                <th></th>
                <th>吨</th>
                <th></th>
                <td></td>
                <th>台</th>
            </tr>
            <tr>
                <th>报到时间</th>
                <td></td>
                <th>批准人</th>
                <td colspan="2"><?php echo h($dispatch['approver']); ?></td>
                <th>车公里种类</th>
                <td></td>
            </tr>
            <tr>
                <th>报到地点</th>
                <td></td>
                <th>受领任务人</th>
                <td colspan="2"><?php echo h($dispatch['task_receiver']); ?></td>
                <th>联系人</th>
                <td><?php echo h($dispatch['leader_name']); ?></td>
            </tr>
            <tr>
                <th>起止地点</th>
                <td><?php echo h($dispatch['start_end_location']); ?></td>
                <th>用车期限</th>
                <td colspan="2"></td>
                <th>联系电话</th>
                <td></td>
            </tr>
        </table>
        
        <table>
            <tr>
                <th style="width: 30%;">车 辆</th>
                <th style="width: 20%;">车号</th>
                <th style="width: 15%;">车型</th>
                <th style="width: 20%;">驾驶员</th>
                <th style="width: 15%;">趟次</th>
            </tr>
            <tr class="vehicle-cell">
                <td></td>
                <td><?php echo h($dispatch['vehicle_number']); ?></td>
                <td><?php echo h($dispatch['vehicle_type']); ?></td>
                <td><?php echo h($dispatch['driver_name']); ?></td>
                <td></td>
            </tr>
        </table>
        
        <div class="footer">
            <div class="footer-item">
                <label>派车时间：</label>
                <span class="value"><?php echo $dispatch['dispatch_time'] ? date('Y年m月d日 H时i分', strtotime($dispatch['dispatch_time'])) : ''; ?></span>
            </div>
            <div class="footer-item">
                <label>派车人：</label>
                <span class="value"><?php echo h($dispatch['dispatcher']); ?></span>
            </div>
            <div class="footer-item">
                <label>带车干部：</label>
                <span class="value"><?php echo h($dispatch['leader_name']); ?></span>
            </div>
        </div>
    </div>
    
    <!-- 第3联：门岗留存 -->
    <div class="page">
        <div class="page-number">共4联 第3联 门岗留存</div>
        <div class="header">
            <h1>车 辆 派 遣 命 令</h1>
        </div>
        
        <div class="info-row">
            <div class="info-item">
                <label>编 号：</label>
                <span class="value"><?php echo h($dispatch['dispatch_no']); ?></span>
            </div>
            <div class="info-item">
                <label>日 期：</label>
                <span class="value"><?php echo date('Y年m月d日', strtotime($dispatch['dispatch_date'])); ?></span>
            </div>
        </div>
        
        <table>
            <tr>
                <th style="width: 15%;">用车单位</th>
                <td style="width: 35%;"><?php echo h($dispatch['unit_name']); ?></td>
                <th style="width: 15%;">运量</th>
                <td style="width: 10%;"></td>
                <th style="width: 10%;">立方</th>
                <th style="width: 15%;">承运单位</th>
                <td></td>
            </tr>
            <tr>
                <th>任务名称</th>
                <td><?php echo h($dispatch['task_name']); ?></td>
                <th></th>
                <th>人</th>
                <th>牵载装备</th>
                <td></td>
                <th>门</th>
            </tr>
            <tr>
                <th>任务里程</th>
                <td></td>
                <th></th>
                <th>吨</th>
                <th></th>
                <td></td>
                <th>台</th>
            </tr>
            <tr>
                <th>报到时间</th>
                <td></td>
                <th>批准人</th>
                <td colspan="2"><?php echo h($dispatch['approver']); ?></td>
                <th>车公里种类</th>
                <td></td>
            </tr>
            <tr>
                <th>报到地点</th>
                <td></td>
                <th>受领任务人</th>
                <td colspan="2"><?php echo h($dispatch['task_receiver']); ?></td>
                <th>联系人</th>
                <td><?php echo h($dispatch['leader_name']); ?></td>
            </tr>
            <tr>
                <th>起止地点</th>
                <td><?php echo h($dispatch['start_end_location']); ?></td>
                <th>用车期限</th>
                <td colspan="2"></td>
                <th>联系电话</th>
                <td></td>
            </tr>
        </table>
        
        <table>
            <tr>
                <th style="width: 30%;">车 辆</th>
                <th style="width: 20%;">车号</th>
                <th style="width: 15%;">车型</th>
                <th style="width: 20%;">驾驶员</th>
                <th style="width: 15%;">趟次</th>
            </tr>
            <tr class="vehicle-cell">
                <td></td>
                <td><?php echo h($dispatch['vehicle_number']); ?></td>
                <td><?php echo h($dispatch['vehicle_type']); ?></td>
                <td><?php echo h($dispatch['driver_name']); ?></td>
                <td></td>
            </tr>
        </table>
        
        <div class="footer">
            <div class="footer-item">
                <label>派车时间：</label>
                <span class="value"><?php echo $dispatch['dispatch_time'] ? date('Y年m月d日 H时i分', strtotime($dispatch['dispatch_time'])) : ''; ?></span>
            </div>
            <div class="footer-item">
                <label>派车人：</label>
                <span class="value"><?php echo h($dispatch['dispatcher']); ?></span>
            </div>
            <div class="footer-item">
                <label>带车干部：</label>
                <span class="value"><?php echo h($dispatch['leader_name']); ?></span>
            </div>
        </div>
    </div>
    
    <!-- 第4联：任务回执 -->
    <div class="page">
        <div class="page-number">共4联 第4联 任务回执</div>
        <div class="header">
            <h1>任 务 回 执 单</h1>
        </div>
        
        <div class="info-row">
            <div class="info-item">
                <label>编 号：</label>
                <span class="value"><?php echo h($dispatch['dispatch_no']); ?></span>
            </div>
            <div class="info-item">
                <label>日 期：</label>
                <span class="value"><?php echo date('Y年m月d日', strtotime($dispatch['dispatch_date'])); ?></span>
            </div>
        </div>
        
        <table>
            <tr>
                <th style="width: 15%;">用车单位</th>
                <td style="width: 35%;"><?php echo h($dispatch['unit_name']); ?></td>
                <th style="width: 15%;">运量</th>
                <td style="width: 10%;"></td>
                <th style="width: 10%;">立方</th>
                <th style="width: 15%;">承运单位</th>
                <td></td>
            </tr>
            <tr>
                <th>任务名称</th>
                <td><?php echo h($dispatch['task_name']); ?></td>
                <th></th>
                <th>人</th>
                <th>牵载装备</th>
                <td></td>
                <th>门</th>
            </tr>
            <tr>
                <th>单程里程</th>
                <td></td>
                <th></th>
                <th>吨</th>
                <th></th>
                <td></td>
                <th>台</th>
            </tr>
            <tr>
                <th>报到时间</th>
                <td></td>
                <th>批准人</th>
                <td colspan="2"><?php echo h($dispatch['approver']); ?></td>
                <th>车公里种类</th>
                <td></td>
            </tr>
            <tr>
                <th>报到地点</th>
                <td></td>
                <th>受领任务人</th>
                <td colspan="2"><?php echo h($dispatch['task_receiver']); ?></td>
                <th>联系人</th>
                <td><?php echo h($dispatch['leader_name']); ?></td>
            </tr>
            <tr>
                <th>起止地点</th>
                <td><?php echo h($dispatch['start_end_location']); ?></td>
                <th>用车期限</th>
                <td colspan="2"></td>
                <th>联系电话</th>
                <td></td>
            </tr>
        </table>
        
        <div class="task-feedback">
            <div class="feedback-row">
                <div class="feedback-label">承运单位</div>
                <div class="feedback-value"></div>
            </div>
            <div class="feedback-row">
                <div class="feedback-label">出发时间：</div>
                <div class="feedback-value"></div>
            </div>
            <div class="feedback-row">
                <div class="feedback-label">承运单位说明：</div>
                <div class="feedback-value" style="min-height: 40px;"></div>
            </div>
            <div class="feedback-row">
                <div class="feedback-label">负责人签字：</div>
                <div class="feedback-value"></div>
            </div>
            <div class="feedback-row">
                <div class="feedback-label">用车单位</div>
                <div class="feedback-value"></div>
            </div>
            <div class="feedback-row">
                <div class="feedback-label">到达时间：</div>
                <div class="feedback-value"></div>
            </div>
            <div class="feedback-row">
                <div class="feedback-label">总体评价：</div>
                <div class="feedback-value">
                    □非常好  □好  □一般  □差
                </div>
            </div>
            <div class="feedback-row">
                <div class="feedback-label">意见（建议）：</div>
                <div class="feedback-value" style="min-height: 40px;"></div>
            </div>
            <div class="feedback-row">
                <div class="feedback-label">负责人签字：</div>
                <div class="feedback-value"></div>
            </div>
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin: 20px;">
        <button onclick="window.print()" style="padding: 10px 30px; font-size: 16px;">打印派遣单</button>
        <button onclick="window.close()" style="padding: 10px 30px; font-size: 16px; margin-left: 20px;">关闭</button>
    </div>
</body>
</html>