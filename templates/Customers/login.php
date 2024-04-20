<?php
/**
 * @var \App\View\AppView $this
 */
?>


<section class="vh-100">
    <div class="container-fluid h-custom">
        <div>
            <div class="col-md-8 col-lg-6 col-xl-4 mx-auto">
                <?= $this->Form->create(null, ['class' => 'form']) ?>
                <fieldset>
                    <h1><legend><?= __('Customer Login') ?></legend></h1>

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
                        <?= $this->Html->link(__('Forgot Password?'), ['action' => 'forgetpassword'], ['class' => 'link-danger']) ?> <br>
                        Don't have an account? <?= $this->Html->link(__('Register'), ['controller' => 'Customers', 'action' => 'add'], ['class' => 'link-danger']) ?>
                    </p>
                    <p class="small fw-bold mt-2 pt-1 mb-0">
                        Admins please login here: <?= $this->Html->link(__('Admin Login'), ['controller' => 'Administrations', 'action' => 'login'], ['class' => 'link-danger']) ?>
                    </p>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
    <footer class="py-5 bg-dark">
        <div class="container"><p class="m-0 text-center text-white">Copyright &copy; Craft Haven 2024</p></div>
    </footer>
</section>
