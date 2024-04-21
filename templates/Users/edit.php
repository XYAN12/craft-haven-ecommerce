<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<section class="vh-100">
    <div class="container-fluid h-custom">
        <div>
            
            <div class="col-md-8 col-lg-6 col-xl-4 mx-auto">
            <?= $this->Form->create($user) ?>
            <fieldset>
                <legend><?= __('Edit User') ?></legend>
                <?= $this->Form->control('first_name', ['class' => 'form-control']) ?>
                <?= $this->Form->control('last_name', ['class' => 'form-control']) ?>
                <?= $this->Form->control('email', ['class' => 'form-control']) ?>
                <?= $this->Form->control('password', ['class' => 'form-control', 'type' => 'password',  'value' => '' ]) ?>
                <?= $this->Form->control('confirm_password', ['class' => 'form-control', 'type' => 'password',  'value' => '' ]) ?>

                <?= $this->Form->control('address', ['class' => 'form-control']) ?>
                <?= $this->Form->control('phone', ['class' => 'form-control']) ?>
            </fieldset>
            <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
