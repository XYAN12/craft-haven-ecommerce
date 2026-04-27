# Craft Haven 电商项目

这是一个基于 CakePHP 的手工艺品电商演示项目。

英文文档请查看 `README.md`。

## 目录

- [技术栈](#技术栈)
- [环境要求](#环境要求)
- [快速启动（全平台通用）](#快速启动全平台通用)
- [各系统启动说明](#各系统启动说明)
- [常用命令](#常用命令)
- [项目截图](#项目截图)
- [AI 图片声明](#ai-图片声明)

## 技术栈

- 后端：PHP 8.1+、CakePHP 5
- 认证与授权：`cakephp/authentication`、`cakephp/authorization`
- 数据库：MariaDB（默认），测试环境可用 SQLite
- 邮件：PHPMailer
- 前端：CakePHP 模板（PHP）、HTML/CSS/JavaScript、Bootstrap
- 依赖管理：Composer

## 环境要求

- PHP >= 8.1
- Composer 2.x
- MariaDB 10.6+（兼容 MySQL 协议）
- Git

## 快速启动（全平台通用）

1. 克隆仓库：

```bash
git clone <your-repo-url>
cd team051-app_fit3047
```

2. 安装依赖：

```bash
composer install
```

3. 创建本地配置文件：

```bash
cp config/app_local.example.php config/app_local.php
```

4. 修改 `config/app_local.php` 中的数据库配置：
- `Datasources.default.host`
- `Datasources.default.username`
- `Datasources.default.password`
- `Datasources.default.database`

5. 执行数据库迁移：

```bash
bin/cake migrations migrate
```

6. 启动开发服务器：

```bash
bin/cake server -H 0.0.0.0 -p 8765
```

7. 浏览器访问：

`http://localhost:8765`

## 各系统启动说明

### macOS / Linux

直接在终端运行上面的命令即可。

### Windows（PowerShell）

如果 `bin/cake` 不能直接执行，请使用 PHP 调用：

```powershell
php .\bin\cake.php migrations migrate
php .\bin\cake.php server -H 0.0.0.0 -p 8765
```

如果你使用 Git Bash，也可以直接使用 Unix 风格命令。

## 常用命令

```bash
composer test
composer cs-check
composer stan
```

## 项目截图

### 首页

![首页](docs/screenshs/homepage.png)

### 登录页

![登录页](docs/screenshs/login_page.png)

### 商品列表页

![商品列表页](docs/screenshs/all_products.png)

## AI 图片声明

本项目中的图片均为 AI 生成图片或演示占位图，仅用于演示目的。  
不用于商业用途、品牌用途或生产环境分发。

