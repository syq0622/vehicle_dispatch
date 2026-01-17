# XX支队网上派车管理系统 - 部署指南

## 目录

1. [系统要求](#系统要求)
2. [XAMPP环境部署](#xampp环境部署)
3. [宝塔环境部署](#宝塔环境部署)
4. [系统安装](#系统安装)
5. [配置说明](#配置说明)
6. [常见问题](#常见问题)
7. [注意事项](#注意事项)

## 系统要求

### 最低配置
- **操作系统**：Windows 7/10/11 或 Linux (CentOS 7+/Ubuntu 18+)
- **Web服务器**：Apache 2.4+ 或 Nginx 1.18+
- **PHP版本**：7.4+
- **数据库**：MySQL 5.7+ 或 MariaDB 10.3+
- **内存**：2GB RAM
- **磁盘空间**：500MB

### 推荐配置
- **操作系统**：Windows 10/11 或 Linux (CentOS 8+/Ubuntu 20+)
- **Web服务器**：Apache 2.4+ 或 Nginx 1.20+
- **PHP版本**：8.0+
- **数据库**：MySQL 8.0+ 或 MariaDB 10.5+
- **内存**：4GB RAM
- **磁盘空间**：1GB

## XAMPP环境部署

### 1. 安装XAMPP

1. 访问 https://www.apachefriends.org/ 下载XAMPP
2. 运行安装程序，选择以下组件：
   - Apache
   - MySQL
   - PHP
   - phpMyAdmin
3. 完成安装后启动XAMPP Control Panel

### 2. 部署项目文件

1. 找到XAMPP安装目录（通常是 `C:\xampp`）
2. 进入 `htdocs` 目录
3. 创建新文件夹 `vehicle_dispatch`
4. 将本项目所有文件复制到 `vehicle_dispatch` 文件夹中

### 3. 启动服务

1. 打开XAMPP Control Panel
2. 点击Apache的 `Start` 按钮
3. 点击MySQL的 `Start` 按钮
4. 等待两个服务都显示为绿色

### 4. 访问系统

1. 打开浏览器
2. 访问 `http://localhost/vehicle_dispatch/`
3. 系统会自动跳转到安装页面

## 宝塔环境部署

### 1. 安装宝塔面板

如果尚未安装宝塔面板：

```bash
# CentOS
yum install -y wget && wget -O install.sh http://download.bt.cn/install/install_6.0.sh && sh install.sh

# Ubuntu/Debian
wget -O install.sh http://download.bt.cn/install/install-ubuntu_6.0.sh && sudo bash install.sh

# Fedora
wget -O install.sh http://download.bt.cn/install/install_6.0.sh && bash install.sh
```

### 2. 安装必要软件

在宝塔面板中安装：
- Nginx 或 Apache
- MySQL 8.0
- PHP 8.0
- phpMyAdmin

### 3. 创建网站

1. 登录宝塔面板
2. 点击左侧菜单"网站"
3. 点击"添加站点"
4. 填写信息：
   - 域名：localhost 或您的域名
   - 根目录：/www/wwwroot/vehicle_dispatch
   - 数据库：MySQL
   - 数据库名：vehicle_dispatch
   - 数据库用户名：vehicle_dispatch
   - 数据库密码：生成随机密码
5. 点击"提交"

### 4. 上传项目文件

1. 进入网站根目录
2. 删除默认的index.html
3. 上传本项目所有文件
4. 设置文件权限：
   - 所有文件：644
   - 目录：755
   - uploads 和 exports 目录：777

### 5. 配置数据库

1. 点击左侧菜单"数据库"
2. 找到刚创建的数据库
3. 点击"管理"进入phpMyAdmin
4. 记下数据库用户名和密码

### 6. 修改配置文件

1. 编辑 `config.php`
2. 修改以下配置：
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'vehicle_dispatch');  // 您的数据库用户名
   define('DB_PASS', '您的数据库密码');    // 您的数据库密码
   define('DB_NAME', 'vehicle_dispatch');
   ```

## 系统安装

### 1. 环境检测

访问 `http://localhost/vehicle_dispatch/test.php` 检测环境

### 2. 安装数据库

访问 `http://localhost/vehicle_dispatch/install.php`

系统会自动：
- 创建数据库
- 创建数据表
- 创建管理员账号

### 3. 默认账号

- **管理员用户名**：admin
- **管理员密码**：mz123456.
- **普通用户默认密码**：123456

### 4. 登录系统

访问 `http://localhost/vehicle_dispatch/` 使用管理员账号登录

## 配置说明

### 配置文件 (config.php)

```php
// 数据库配置
define('DB_HOST', 'localhost');     // 数据库主机
define('DB_USER', 'root');          // 数据库用户名
define('DB_PASS', '');              // 数据库密码
define('DB_NAME', 'vehicle_dispatch'); // 数据库名

// 系统配置
define('SYSTEM_NAME', 'XX支队网上派车管理系统');
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'mz123456.');
define('DEFAULT_PASSWORD', '123456');
```

### 修改系统名称

1. 登录管理员账号
2. 进入"系统设置"
3. 修改系统名称
4. 保存设置

### 开关用户注册

1. 登录管理员账号
2. 进入"系统设置"
3. 勾选或取消"允许用户注册"
4. 保存设置

## 常见问题

### 1. 数据库连接失败

**问题**：提示"数据库连接失败"

**解决**：
1. 检查MySQL服务是否启动
2. 检查config.php中的数据库配置是否正确
3. 检查数据库用户是否有权限访问

### 2. 页面显示空白

**问题**：打开页面显示空白

**解决**：
1. 检查PHP错误日志
2. 确保PHP版本符合要求
3. 检查文件编码是否为UTF-8

### 3. 无法上传文件

**问题**：上传PDF或其他文件失败

**解决**：
1. 检查uploads目录权限是否为777
2. 检查PHP上传限制：upload_max_filesize
3. 检查Web服务器上传限制

### 4. 打印格式不正确

**问题**：打印派遣单格式错乱

**解决**：
1. 使用Chrome或Firefox浏览器
2. 设置打印纸张为A5横向
3. 调整打印边距

### 5. 中文显示乱码

**问题**：页面中文显示为问号

**解决**：
1. 确保数据库字符集为utf8mb4
2. 确保PHP文件编码为UTF-8
3. 确保HTML头部有<meta charset="UTF-8">

### 6. 会话过期

**问题**：登录后很快自动退出

**解决**：
1. 检查PHP会话配置
2. 修改php.ini中的session.gc_maxlifetime
3. 在config.php中设置合适的会话超时时间

## 注意事项

### 1. 安全建议

- 修改默认管理员密码
- 定期更换数据库密码
- 限制数据库用户权限
- 定期备份数据库
- 关闭调试模式（生产环境）

### 2. 数据备份

定期备份以下数据：
- MySQL数据库
- uploads目录中的文件
- config.php配置文件

### 3. 性能优化

- 启用OPcache（PHP 8.0+）
- 使用Redis或Memcached缓存
- 优化MySQL配置
- 使用CDN加速静态资源

### 4. 日志查看

遇到问题时可查看以下日志：
- Apache错误日志：/var/log/apache2/error.log
- Nginx错误日志：/var/log/nginx/error.log
- PHP错误日志：/var/log/php/error.log
- MySQL错误日志：/var/log/mysql/error.log

### 5. 系统维护

- 定期清理临时文件
- 定期检查磁盘空间
- 定期更新系统和软件
- 定期检查安全漏洞

## 技术支持

如有问题，请联系：
- 系统管理员
- IT技术支持部门

## 更新日志

### v1.0.0 (2024-01-08)
- 初始版本发布
- 实现完整的车辆派遣管理功能
- 支持三级账号体系
- 支持A4/A5打印格式
- 支持Excel导出

---

**祝使用愉快！**