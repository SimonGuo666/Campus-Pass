# Campus-Pass：校园通行管理系统（练手项目）

## 🚀 项目简介

Campus-Pass 是一个用于解决校园通行管理问题的智能通行证系统。本项目旨在提升学校的安全管理效率，简化师生和访客的出入流程。这是一个练手项目，但其功能足以应对日常校园通行管理需求。

## ✨ 核心功能亮点

*   **多角色智能认证**: 系统支持学生、教师、管理员和安保人员等不同角色的注册与登录，提供定制化的身份识别和访问权限。
*   **通行证生成**: 管理员或教师可为学生生成电子通行证。
*   **实时通行证管理**: 提供通行证的查看、更新和撤销功能，确保校园安全。
*   **安保验证**: 安保人员可通过系统快速验证通行证的有效性，提高通行效率。
*   **个性化仪表盘**: 为不同角色提供定制化的仪表盘，展示相关信息和操作。

## 🛠️ 技术基石

*   **后端**: PHP
*   **数据库**: MySQL
*   **前端**: HTML, CSS, JavaScript

## 📂 项目结构一览

```
.
├── api/                  # 核心后端API接口，提供数据交互服务
├── assets/               # 静态资源库 (CSS样式、JavaScript脚本)，美化界面，增强交互
├── config.php            # 全局配置文件，集中管理数据库连接及其他关键系统设置
├── database.sql          # 数据库结构定义文件，一键部署数据库
├── index.html            # 项目入口页面，欢迎用户
├── register.html         # 用户注册界面，开启校园通行之旅
├── security_dashboard.php # 安保人员专属仪表盘，高效执行通行验证
├── superadmin.html       # 超级管理员控制中心，全面掌控系统
├── teacher_dashboard.php # 教师专属仪表盘，便捷管理学生通行证
└── README.md             # 项目说明文档，您了解和使用本项目的指南
```

## 🚀 快速部署指南

### 1. 数据库设置

1.  **创建数据库**: 在您的 MySQL 服务器中创建一个新的数据库，例如 `campus_pass_db`。
2.  **导入数据库结构**: 将 `database.sql` 文件导入到您刚创建的数据库中，完成基础结构搭建。
3.  **配置数据库连接**: 编辑 `config.php` 文件，更新数据库连接信息，确保系统能正确连接到您的数据库：

    ```php
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'your_database_name'); // 请替换为您的数据库名称
    define('DB_USER', 'your_database_user'); // 请替换为您的数据库用户名
    define('DB_PASS', 'your_database_password'); // 请替换为您的数据库密码
    define('DB_CHARSET', 'utf8');
    ```

### 2. 超级管理员密码设置

为了系统安全，请务必编辑 `config.php` 文件，设置您专属的超级管理员密码：

```php
// 超级管理员密码，请替换为您的实际密码，强烈建议使用强密码！
define('SUPERADMIN_PASSWORD', 'your_superadmin_password');
```

### 3. Web 服务器配置

将整个项目文件部署到您的 Web 服务器（如 Apache, Nginx）的根目录或指定子目录中。请确保您的服务器已正确安装并配置 PHP 环境。

### 4. 启动与访问

在浏览器中输入您的服务器地址，例如 `http://localhost/Campus-Pass/index.html`，即可体验 Campus-Pass 的功能。

### 5. Live Demo

您可以访问以下链接体验 Campus-Pass 的在线演示：
[https://campus-pass.simonguo.me](https://campus-pass.simonguo.me)

**超级管理员入口**: [https://campus-pass.simonguo.me/superadmin.html](https://campus-pass.simonguo.me/superadmin.html)
**密码**: `SimonGuo666`

## 💡 使用流程

1.  **新用户注册**: 首次使用请通过 `register.html` 页面完成注册，选择您的角色。
2.  **安全登录**: 使用您注册的账户登录系统，进入专属工作台。
3.  **角色功能探索**:
    *   **教师/管理员**: 登录后可访问 `teacher_dashboard.php` 或 `superadmin.html`，管理通行证。
    *   **安保人员**: 登录后可访问 `security_dashboard.php`，进行通行证验证。

## 🤝 贡献与支持

本项目是一个练手项目。如果您对代码有任何建议或发现 Bug，欢迎通过提交 Issue 或 Pull Request 的方式与我交流。

## 📜 许可证

本项目依据 MIT 许可证发布。
