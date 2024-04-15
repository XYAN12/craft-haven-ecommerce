<?php
/**
 * @var \App\View\AppView $this
 */
?>
<section class="vh-100">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">

            <div class="col-md-9 col-lg-6 col-xl-5">
                <?= $this->Html->image('admin_account_image.jpg', ['alt' => 'admin login and register image']) ?>
            </div>

            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                <?= $this->Form->create(null, ['class' => 'form']) ?>
                <fieldset>
                    <h1><legend><?= __('Admin Login') ?></legend></h1>

                    <!-- Email -->
                    <div class="form-outline mb-4">
                        <?= $this->Form->control('email', [
                            'type' => 'email',  // Ensure the input type is 'email' for proper validation
                            'label' => ['class' => 'form-label', 'text' => 'Email Address'],
                            'class' => 'form-control form-control-lg',
                            'placeholder' => 'Enter your email address',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Password Input -->
                    <div class="form-outline mb-3">
                        <?= $this->Form->control('password', [
                            'type' => 'password',
                            'label' => ['class' => 'form-label', 'text' => 'Password'],
                            'class' => 'form-control form-control-lg',
                            'placeholder' => 'Enter password',
                            'required' => true
                        ]) ?>
                    </div>
                </fieldset>

                <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Login'), ['class' => 'btn btn-primary btn-lg', 'style' => 'padding-left: 2.5rem; padding-right: 2.5rem;']) ?>
                    <p class="small fw-bold mt-2 pt-1 mb-0">
                        Don't have an account? <?= $this->Html->link(__('Register'), ['controller' => 'Administrations', 'action' => 'add'], ['class' => 'link-danger']) ?>
                    </p>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</section>
