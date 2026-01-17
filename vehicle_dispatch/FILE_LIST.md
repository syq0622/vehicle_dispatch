# XX支队网上派车管理系统 - 文件清单

## 项目文件列表

### 根目录文件

| 文件名 | 说明 | 类型 |
|--------|------|------|
| `.htaccess` | Apache配置文件 | 配置 |
| `config.php` | 数据库和系统配置 | PHP |
| `index.php` | 登录页面 | PHP |
| `install.php` | 系统安装脚本 | PHP |
| `register.php` | 用户注册页面 | PHP |
| `logout.php` | 用户注销 | PHP |
| `test.php` | 环境检测工具 | PHP |
| `update_database.php` | 数据库更新脚本 | PHP |
| `README.md` | 项目说明文档 | 文档 |
| `DEPLOYMENT_GUIDE.md` | 部署指南 | 文档 |
| `PROJECT_SUMMARY.md` | 项目总结 | 文档 |
| `QUICK_START.md` | 快速开始指南 | 文档 |
| `FILE_LIST.md` | 文件清单 | 文档 |

### 管理员目录 (admin/)

| 文件名 | 说明 | 类型 |
|--------|------|------|
| `dashboard.php` | 管理员控制面板 | PHP |
| `applications.php` | 申请审批管理 | PHP |
| `application_detail.php` | 申请详情页面 | PHP |
| `approve.php` | 审批处理脚本 | PHP |
| `dispatch.php` | 车辆派遣管理 | PHP |
| `create_dispatch.php` | 创建派遣命令 | PHP |
| `print_dispatch.php` | 打印派遣单 | PHP |
| `return.php` | 回场销单 | PHP |
| `summary.php` | 汇总分析 | PHP |
| `export_summary.php` | Excel导出 | PHP |
| `users.php` | 用户管理 | PHP |
| `vehicles.php` | 车辆管理 | PHP |
| `drivers.php` | 驾驶员管理 | PHP |
| `settings.php` | 系统设置 | PHP |

### 二级账号目录 (level2/)

| 文件名 | 说明 | 类型 |
|--------|------|------|
| `dashboard.php` | 二级账号控制面板 | PHP |

### 三级账号目录 (level3/)

| 文件名 | 说明 | 类型 |
|--------|------|------|
| `dashboard.php` | 三级账号控制面板 | PHP |
| `apply.php` | 申请用车 | PHP |
| `applications.php` | 我的申请 | PHP |

### 样式目录 (css/)

| 文件名 | 说明 | 类型 |
|--------|------|------|
| `style.css` | 主样式表 | CSS |

### 包含文件目录 (includes/)

| 文件名 | 说明 | 类型 |
|--------|------|------|
| `header.php` | 页面头部 | PHP |
| `footer.php` | 页面底部 | PHP |
| `functions.php` | 公共函数库 | PHP |

### 空目录（需要创建）

| 目录名 | 说明 | 用途 |
|--------|------|------|
| `uploads/` | 上传文件目录 | 存储上传的PDF文件 |
| `exports/` | 导出文件目录 | 存储导出的Excel文件 |
| `js/` | JavaScript目录 | 存放JS文件（预留） |

## 文件统计

### 按类型统计

| 类型 | 数量 | 说明 |
|------|------|------|
| PHP文件 | 30 | 主要功能文件 |
| CSS文件 | 1 | 样式文件 |
| 配置文件 | 1 | Apache配置 |
| 文档文件 | 5 | 项目文档 |
| 总计 | 37 | 核心文件 |

### 按功能统计

| 功能模块 | 文件数量 | 主要文件 |
|----------|----------|----------|
| 用户认证 | 4 | index.php, register.php, logout.php |
| 用户管理 | 2 | admin/users.php, admin/settings.php |
| 用车申请 | 4 | level3/apply.php, level3/applications.php |
| 审批流程 | 4 | admin/applications.php, admin/approve.php |
| 车辆派遣 | 5 | admin/dispatch.php, admin/create_dispatch.php |
| 回场销单 | 2 | admin/return.php |
| 汇总分析 | 3 | admin/summary.php, admin/export_summary.php |
| 基础数据 | 4 | admin/vehicles.php, admin/drivers.php |
| 安装配置 | 3 | install.php, config.php, test.php |
| 界面框架 | 3 | includes/header.php, includes/footer.php, includes/functions.php |

## 数据库表结构

### 用户表 (users)
- id (主键)
- username (用户名)
- password (密码)
- unit_name (单位名称)
- unit_phone (单位电话)
- level (账号级别)
- parent_id (上级ID)
- status (状态)
- created_at (创建时间)
- updated_at (更新时间)

### 车辆表 (vehicles)
- id (主键)
- vehicle_number (车牌号)
- vehicle_type (车型)
- vehicle_model (车辆型号)
- status (状态)
- current_mileage (当前里程)
- created_at (创建时间)
- updated_at (更新时间)

### 驾驶员表 (drivers)
- id (主键)
- name (姓名)
- phone (电话)
- license_type (驾照类型)
- status (状态)
- created_at (创建时间)
- updated_at (更新时间)

### 申请表 (applications)
- id (主键)
- application_no (申请单号)
- applicant_id (申请人ID)
- unit_name (单位名称)
- vehicle_type (车型)
- vehicle_number (车号)
- driver_name (驾驶员)
- leader_name (带车干部)
- reason (事由)
- planned_time (计划时间)
- status (状态)
- level2_approved_by (二级审批人)
- level2_approved_at (二级审批时间)
- level2_remark (二级审批备注)
- level1_approved_by (一级审批人)
- level1_approved_at (一级审批时间)
- level1_remark (一级审批备注)
- pdf_path (PDF路径)
- created_at (创建时间)
- updated_at (更新时间)

### 派遣表 (dispatch_orders)
- id (主键)
- dispatch_no (派遣单号)
- application_id (申请ID)
- dispatch_date (派遣日期)
- unit_name (单位名称)
- task_name (任务名称)
- start_end_location (起止地点)
- approver (批准人)
- task_receiver (受领任务人)
- dispatcher (派车人)
- vehicle_number (车号)
- vehicle_type (车型)
- driver_name (驾驶员)
- leader_name (带车干部)
- dispatch_time (派车时间)
- status (状态)
- created_at (创建时间)
- updated_at (更新时间)

### 回场记录表 (return_records)
- id (主键)
- dispatch_id (派遣ID)
- return_time (回场时间)
- return_mileage (回场里程)
- fuel_type (加油类别)
- fuel_amount (加油升数)
- leader_comment (带车干部意见)
- status (状态)
- created_at (创建时间)

### 系统配置表 (settings)
- id (主键)
- setting_key (配置键)
- setting_value (配置值)
- description (描述)
- updated_at (更新时间)

### 值班记录表 (daily_duty)
- id (主键)
- duty_date (值班日期)
- duty_officer (值班员)
- weather (天气)
- notes (备注)
- created_at (创建时间)
- updated_at (更新时间)

## 核心功能流程

### 1. 登录流程
```
访问首页 → 输入用户名密码 → 验证身份 → 跳转到对应控制面板
```

### 2. 申请流程
```
三级账号提交申请 → 生成申请单号 → 二级账号预审 → 一级账号终审 → 状态更新
```

### 3. 派遣流程
```
终审通过 → 创建派遣命令 → 分配车辆和驾驶员 → 生成派遣单号 → 打印派遣单
```

### 4. 回场流程
```
车辆返回 → 填写回场信息 → 记录里程和加油 → 带车干部评价 → 完成销单
```

### 5. 汇总流程
```
选择日期 → 查询当日出车记录 → 填写值班信息 → 导出Excel → 打印汇总表
```

## 部署检查清单

### 环境准备
- [ ] Web服务器（Apache/Nginx）
- [ ] PHP 7.4+
- [ ] MySQL 8.0+
- [ ] 足够的磁盘空间

### 文件部署
- [ ] 所有PHP文件已上传
- [ ] CSS文件已上传
- [ ] uploads目录已创建（权限777）
- [ ] exports目录已创建（权限777）

### 配置修改
- [ ] config.php中的数据库配置正确
- [ ] 数据库用户有适当权限
- [ ] Web服务器配置正确

### 系统安装
- [ ] 访问install.php完成安装
- [ ] 数据库表创建成功
- [ ] 管理员账号创建成功

### 功能测试
- [ ] 可以正常登录
- [ ] 可以提交申请
- [ ] 可以审批申请
- [ ] 可以创建派遣
- [ ] 可以回场销单
- [ ] 可以导出汇总

## 技术栈

### 后端
- PHP 8.0+
- MySQL 8.0+
- Apache/Nginx

### 前端
- HTML5
- CSS3
- JavaScript (ES6+)
- Bootstrap

### 数据库
- MySQLi扩展
- 预处理语句
- 事务支持

## 版本信息

- **版本**：v1.0.0
- **发布日期**：2024年1月8日
- **开发语言**：PHP
- **数据库**：MySQL
- **许可证**：专有软件

## 注意事项

1. **安全**：修改默认管理员密码
2. **备份**：定期备份数据库和上传文件
3. **权限**：确保敏感目录不可Web访问
4. **日志**：定期检查错误日志
5. **更新**：及时更新系统和组件

## 联系支持

如有问题，请联系：
- 系统管理员
- 技术支持部门
- 开发团队

---

**文件清单版本**：v1.0.0
**更新日期**：2024年1月8日