<!-- src/Template/Users/register.ctp -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        /* 全局样式 */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
        }

        /* 导航样式 */
        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            padding: 0 20px;
            background-color: #f9f9f9;
            z-index: 1000; /* 确保导航在顶部显示 */
        }

        .container a {
            margin-top: 30px;
            text-decoration: none;
            color: #333333;
            margin-right: 20px;
            transition: all 0.3s ease;
        }

        .container a:hover {
            color: #007bff;
        }

        /* 注册表单样式 */
        .form-container {
            margin-top:600px; /* 让表单出现在导航下方 */
            padding: 20px;
            background-color: #ffffff;
            width: 80%;
            max-width: 500px; /* 控制表单最大宽度 */
            margin-left: auto;
            margin-right: auto;
            border-radius: 5px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .form-container h1 {
            margin-bottom: 20px;
        }

        /* 调整样式结束 */

    </style>
</head>
<body>
<!-- 导航 -->
<div class="container">
    <a href="/">Home</a>
    <a href="/order">Order</a>
    <a href="/users/login">Login</a>
    <a href="/about_us">About Us</a>
</div>

<!-- 注册表单 -->
<div class="form-container">
    <h1>Register</h1>
    <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'register']]) ?>
    <?= $this->Form->control('username') ?>
    <?= $this->Form->control('email') ?>
    <?= $this->Form->control('password', ['type' => 'password']) ?>
    <?= $this->Form->button('Register') ?>
    <?= $this->Form->end() ?>
</div>
</body>
</html>
