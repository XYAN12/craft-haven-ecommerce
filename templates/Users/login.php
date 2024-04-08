<!-- 继承 login.php 布局文件 -->
<?= $this->element('..\layout\login') ?>

<!-- 设置页面标题 -->
<?php $this->assign('title', 'Login') ?>

<!-- Login 表单 -->
<div class="form-container">
    <h1>Login</h1>
    <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'login']]) ?>
    <?= $this->Form->control('username') ?>
    <?= $this->Form->control('password', ['type' => 'password']) ?>
    <?= $this->Form->button('Login') ?>
    <?= $this->Form->end() ?>
</div>



