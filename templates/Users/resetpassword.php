<h1>Reset Password</h1>
<?= $this->Form->create(null, ['url' => ['action' => 'resetPassword', $resetToken]]) ?>
<?= $this->Form->hidden('token', ['value' => $resetToken]) ?>
<?= $this->Form->control('new_password', ['label' => 'New Password']) ?>
<?= $this->Form->control('confirm_password', ['label' => 'Confirm Password']) ?>
<?= $this->Form->button('Submit') ?>
<?= $this->Form->end() ?>
