# 王者荣耀查战力 - 后台管理系统

一个功能完善的王者荣耀战力查询小程序后台管理系统，支持多页面配置、订单管理、系统设置等功能。

## 📋 目录

- [环境要求](#环境要求)
- [安装步骤](#安装步骤)
- [配置说明](#配置说明)
- [功能模块](#功能模块)
- [使用教程](#使用教程)
- [常见问题](#常见问题)

## 🔧 环境要求

### 服务器环境
- **PHP**: >= 7.4
- **MySQL**: >= 5.7 或 MariaDB >= 10.2
- **Web服务器**: Apache 或 Nginx
- **扩展**: PDO, PDO_MySQL, mbstring, json

### 推荐配置
- PHP 8.0+
- MySQL 8.0+
- Apache 2.4+ (支持 .htaccess) 或 Nginx 1.18+

## 📦 安装步骤

### 1. 下载项目

```bash
git clone https://github.com/YaKun-xu/wz-admin-air.git
cd wz-admin-air
```

### 2. 配置数据库

编辑 `server/db_config.php` 文件，修改数据库连接信息：

```php
<?php
return [
    'host' => 'localhost',        // 数据库主机
    'database' => 'wangzhe_config', // 数据库名称
    'username' => 'root',          // 数据库用户名
    'password' => 'root',           // 数据库密码
    'charset' => 'utf8mb4'
];
```

### 3. 创建数据库

在 MySQL 中创建数据库：

```sql
CREATE DATABASE wangzhe_config CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. 导入数据库结构

按顺序执行 SQL 文件：

```bash
# 1. 导入管理员用户表
mysql -u root -p wangzhe_config < sql/admin_users.sql

# 2. 导入配置表
mysql -u root -p wangzhe_config < sql/configs.sql

# 3. 导入网站配置表
mysql -u root -p wangzhe_config < sql/website_configs.sql

# 4. 导入小程序配置表
mysql -u root -p wangzhe_config < sql/miniprogram_config.sql
```

或者在 phpMyAdmin 中依次导入这些 SQL 文件。

### 5. 设置文件权限

```bash
# 确保以下目录可写（如果需要）
chmod -R 755 admin/
chmod -R 755 server/
```

### 6. 配置 Web 服务器

#### Apache 配置

确保启用 `mod_rewrite`，项目根目录的 `.htaccess` 会自动处理路由。

#### Nginx 配置

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/wz-admin-air;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### 7. 访问系统

- **前台首页**: `http://your-domain.com/`
- **后台管理**: `http://your-domain.com/admin/login.php`

### 8. 默认登录信息

首次安装后，使用以下默认账号登录：

- **用户名**: `admin`
- **密码**: `admin123` (请登录后立即修改)

> ⚠️ **安全提示**: 首次登录后请立即修改默认密码！

## ⚙️ 配置说明

### 数据库配置

编辑 `server/db_config.php`：

```php
return [
    'host' => 'localhost',
    'database' => 'wangzhe_config',
    'username' => 'your_username',
    'password' => 'your_password',
    'charset' => 'utf8mb4'
];
```

### 网站信息配置

登录后台后，进入 **系统配置 > 网站信息配置**，可以设置：

- 网站名称
- 网站描述
- 联系方式（邮箱、电话）
- ICP备案号
- 公安备案号
- 版权信息
- 微信二维码等

## 🎯 功能模块

### 1. 首页配置 (`admin/index_config.php`)

配置小程序首页的各项设置：
- 客服模式切换
- 跳转链接配置
- 广告开关
- 其他首页相关配置

### 2. 战力查询配置 (`admin/zhanli_config.php`)

配置战力查询页面的设置：
- 查询功能开关
- 显示选项配置
- 相关链接设置

### 3. 个人中心配置 (`admin/my_config.php`)

配置个人中心页面：
- 客服模式（图片模式/小程序客服/企业微信）
- 个人信息显示
- 功能开关

### 4. 订单配置 (`admin/order_config.php`)

管理订单相关配置：
- 订单显示设置
- 支付配置
- 视频教程链接

### 5. 关于我们配置 (`admin/about_config.php`)

配置"关于我们"页面内容

### 6. 设置页面配置 (`admin/settings_config.php`)

配置设置页面各项功能

### 7. 重命名配置 (`admin/rename_config.php`)

配置重命名功能相关设置

### 8. 通用配置 (`admin/tongyong_config.php`)

管理通用配置项

### 9. 网站信息配置 (`admin/config.php`)

系统级别的网站信息配置：
- 网站基本信息
- 联系方式
- 备案信息
- 其他网站设置

## 📖 使用教程

### 登录系统

1. 访问 `http://your-domain.com/admin/login.php`
2. 输入用户名和密码
3. 点击"登录"按钮

### 配置首页

1. 登录后台，点击左侧菜单 **"首页配置"**
2. 根据需要修改各项配置：
   - **客服模式**: 选择客服显示方式
   - **跳转链接**: 设置首页跳转的链接
   - **广告开关**: 控制广告显示
3. 点击 **"保存配置"** 按钮

### 配置网站信息

1. 点击左侧菜单 **"系统配置" > "网站信息配置"**
2. 填写网站基本信息：
   - 网站名称
   - 网站描述
   - 联系邮箱
   - 联系电话
   - ICP备案号
   - 公安备案号
   - 版权信息
3. 上传微信二维码（可选）
4. 点击 **"保存配置"** 按钮

### 修改管理员密码

1. 登录后台
2. 点击右上角用户头像或 **"个人中心"**
3. 在个人中心页面修改密码
4. 输入旧密码和新密码
5. 点击 **"保存"** 按钮

### 配置各页面

每个页面配置的操作流程类似：

1. 在左侧菜单选择对应的配置页面
2. 查看当前配置项
3. 修改需要更改的配置
4. 点击 **"保存配置"** 按钮
5. 系统会显示保存成功提示

### 查看配置

所有配置项都按照 `id` 排序显示，方便查找和管理。

## 🔍 常见问题

### 1. 无法连接数据库

**问题**: 提示数据库连接失败

**解决方案**:
- 检查 `server/db_config.php` 中的数据库配置是否正确
- 确认数据库服务是否启动
- 检查数据库用户名和密码是否正确
- 确认数据库是否存在

### 2. 登录后跳转失败

**问题**: 登录后页面空白或报错

**解决方案**:
- 检查 PHP 错误日志
- 确认 session 目录可写
- 检查 `admin/index.php` 文件是否存在
- 确认文件权限设置正确

### 3. 配置保存失败

**问题**: 点击保存配置后没有反应或报错

**解决方案**:
- 检查数据库表是否存在
- 确认数据库用户有写入权限
- 查看浏览器控制台是否有 JavaScript 错误
- 检查 PHP 错误日志

### 4. 图片上传失败

**问题**: 上传图片时提示失败

**解决方案**:
- 检查 `upload` 目录是否存在且可写
- 确认 PHP `upload_max_filesize` 和 `post_max_size` 设置
- 检查文件格式是否支持

### 5. 页面显示乱码

**问题**: 页面显示中文乱码

**解决方案**:
- 确认数据库字符集为 `utf8mb4`
- 检查 PHP 文件编码为 UTF-8
- 确认 Web 服务器字符集设置

### 6. 忘记管理员密码

**解决方案**:

方法一：通过数据库重置

```sql
UPDATE admin_users 
SET password = MD5('新密码') 
WHERE login_name = 'admin';
```

方法二：使用修复工具

访问 `admin/fix_database.php`（如果存在）进行密码重置。

## 🔐 安全建议

1. **修改默认密码**: 首次登录后立即修改默认管理员密码
2. **定期备份**: 定期备份数据库和重要文件
3. **更新系统**: 及时更新 PHP 和 MySQL 到最新稳定版本
4. **文件权限**: 设置合适的文件权限，避免敏感文件被直接访问
5. **HTTPS**: 生产环境建议使用 HTTPS 加密传输
6. **防火墙**: 配置服务器防火墙，限制不必要的端口访问

## 📝 更新日志

### v1.0.0
- 初始版本发布
- 支持多页面配置管理
- 网站信息配置功能
- 管理员登录系统

## 🤝 技术支持

如有问题或建议，请通过以下方式联系：

- **GitHub Issues**: [提交问题](https://github.com/YaKun-xu/wz-admin-air/issues)
- **邮箱**: 48852595@qq.com

## 📄 许可证

本项目采用 MIT 许可证。

---

**祝您使用愉快！** 🎉
