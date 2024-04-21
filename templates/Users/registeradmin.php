
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>


<section class="vh-100">
    <div class="container-fluid h-custom">
        <div>
            <div class="col-md-8 col-lg-6 col-xl-4 mx-auto">
                <?= $this->Form->create($user, ['class' => 'form']) ?>
                <fieldset>
                    <legend><?= __('Sign Up') ?></legend>
                    <?= $this->Form->control('first_name', ['label' => 'First Name', 'class' => 'form-control']) ?>
                    <?= $this->Form->control('last_name', ['label' => 'Last Name', 'class' => 'form-control']) ?>
                    <?= $this->Form->control('email', ['label' => 'Email', 'class' => 'form-control']) ?>
                    <?= $this->Form->control('address', ['label' => 'Address', 'class' => 'form-control']) ?>
                    <?= $this->Form->control('phone', ['label' => 'Phone Number', 'class' => 'form-control']) ?>
                    <?= $this->Form->control('password', ['label' => 'Password', 'class' => 'form-control', 'type' => 'password']) ?>
                    <?= $this->Form->control('confirm_password', [
                        'label' => 'Confirm Password',
                        'class' => 'form-control',
                        'type' => 'password'
                    ]) ?>
                </fieldset>
                <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Sign Up'), ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</section>
