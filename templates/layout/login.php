<!-- src/Template/Users/login.ctp -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->fetch('title') ?></title>
    <link rel="stylesheet" href="<?= $this->Url->css('login') ?>">


</head>
<body>
<!-- 导航栏 -->
<div class="container">
    <a href="/">Home</a>
    <a href="/order">Order</a>
    <a href="/users/register">Register</a>
    <a href="/about_us">About Us</a>
</div>

<!-- 页面内容 -->
<div class="content">
    <?= $this->Flash->render() ?> <!-- 渲染闪存消息 -->
    <?= $this->fetch('content') ?> <!-- 渲染具体页面的内容 -->
</div>

<!-- 包含你的 JavaScript 文件 -->
<?= $this->Html->script(['script']) ?>
</body>
</html>
