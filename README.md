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

---

# Campus-Pass: Campus Access Management System (Practice Project)

## 🚀 Project Introduction

Campus-Pass is an intelligent pass system designed to solve campus access management problems. This project aims to improve the efficiency of school safety management and simplify the entry and exit procedures for faculty, staff, students, and visitors. This is a practice project, but its functionality is sufficient to meet daily campus access management needs.

## ✨ Core Features

*   **Multi-role Intelligent Authentication**: The system supports registration and login for different roles such as students, teachers, administrators, and security personnel, providing customized identity recognition and access permissions.
*   **Pass Generation**: Administrators or teachers can generate electronic passes for students.
*   **Real-time Pass Management**: Provides functions for viewing, updating, and revoking passes to ensure campus safety.
*   **Security Verification**: Security personnel can quickly verify the validity of passes through the system, improving access efficiency.
*   **Personalized Dashboard**: Provides customized dashboards for different roles, displaying relevant information and operations.

## 🛠️ Technology Stack

*   **Backend**: PHP
*   **Database**: MySQL
*   **Frontend**: HTML, CSS, JavaScript

## 📂 Project Structure Overview

```
.
├── api/                  # Core backend API interfaces, providing data interaction services
├── assets/               # Static resource library (CSS styles, JavaScript scripts), beautifying the interface and enhancing interaction
├── config.php            # Global configuration file, centrally managing database connections and other key system settings
├── database.sql          # Database structure definition file, one-click database deployment
├── index.html            # Project entry page, welcoming users
├── register.html         # User registration interface, starting the campus access journey
├── security_dashboard.php # Security personnel exclusive dashboard, efficiently performing access verification
├── superadmin.html       # Super administrator control center, comprehensive system control
├── teacher_dashboard.php # Teacher exclusive dashboard, conveniently managing student passes
└── README.md             # Project documentation, your guide to understanding and using this project
```

## 🚀 Quick Deployment Guide

### 1. Database Setup

1.  **Create Database**: Create a new database in your MySQL server, for example, `campus_pass_db`.
2.  **Import Database Structure**: Import the `database.sql` file into the database you just created to complete the basic structure setup.
3.  **Configure Database Connection**: Edit the `config.php` file to update the database connection information, ensuring the system can correctly connect to your database:

    ```php
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'your_database_name'); // Please replace with your database name
    define('DB_USER', 'your_database_user'); // Please replace with your database username
    define('DB_PASS', 'your_database_password'); // Please replace with your database password
    define('DB_CHARSET', 'utf8');
    ```

### 2. Super Administrator Password Setting

For system security, please be sure to edit the `config.php` file and set your exclusive super administrator password:

```php
// Super administrator password, please replace with your actual password, strong passwords are highly recommended!
define('SUPERADMIN_PASSWORD', 'your_superadmin_password');
```

### 3. Web Server Configuration

Deploy the entire project files to the root directory or a specified subdirectory of your web server (e.g., Apache, Nginx). Please ensure that your server has PHP environment correctly installed and configured.

### 4. Launch and Access

Enter your server address in the browser, for example, `http://localhost/Campus-Pass/index.html`, to experience the functions of Campus-Pass.

### 5. Live Demo

You can visit the following link to experience the online demo of Campus-Pass:
[https://campus-pass.simonguo.me](https://campus-pass.simonguo.me)

**Super Administrator Entry**: [https://campus-pass.simonguo.me/superadmin.html](https://campus-pass.simonguo.me/superadmin.html)
**Password**: `SimonGuo666`

## 💡 Usage Flow

1.  **New User Registration**: For first-time use, please complete registration through the `register.html` page and select your role.
2.  **Secure Login**: Log in to the system with your registered account to enter your exclusive workbench.
3.  **Role Function Exploration**:
    *   **Teacher/Administrator**: After logging in, you can access `teacher_dashboard.php` or `superadmin.html` to manage passes.
    *   **Security Personnel**: After logging in, you can access `security_dashboard.php` to perform pass verification.

## 🤝 Contribution and Support

This project is a practice project. If you have any suggestions for the code or find bugs, you are welcome to communicate with me by submitting an Issue or Pull Request.

## 📜 License

This project is released under the MIT License.
