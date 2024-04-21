<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>





<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Create an Account</h1>
                                    </div>
                                    <?= $this->Form->create(null, ['class' => 'user']) ?>
                                        




                                    <div class="form-group">
    <?= $this->Form->control('first_name', [
        'type' => 'text', 
        'label' => false,
        'class' => 'form-control form-control-user',
        'id' => 'first_name',
        'placeholder' => 'Enter First Name',
        'aria-describedby' => 'firstNameHelp',
        'required' => true
    ]) ?>
</div>

<div class="form-group">
    <?= $this->Form->control('last_name', [
        'type' => 'text',
        'label' => false,
        'class' => 'form-control form-control-user',
        'id' => 'last_name',
        'placeholder' => 'Enter Last Name',
        'aria-describedby' => 'lastNameHelp',
        'required' => true
    ]) ?>
</div>

<div class="form-group">
    <?= $this->Form->control('email', [
        'type' => 'email',
        'label' => false,
        'class' => 'form-control form-control-user',
        'id' => 'email',
        'placeholder' => 'Enter Email Address',
        'aria-describedby' => 'emailHelp',
        'required' => true
    ]) ?>
</div>

<div class="form-group">
    <?= $this->Form->control('address', [
        'type' => 'text',
        'label' => false,
        'class' => 'form-control form-control-user',
        'id' => 'address',
        'placeholder' => 'Enter Address',
        'aria-describedby' => 'addressHelp',
        'required' => true
    ]) ?>
</div>

<div class="form-group">
    <?= $this->Form->control('phone', [
        'type' => 'tel',
        'label' => false,
        'class' => 'form-control form-control-user',
        'id' => 'phone',
        'placeholder' => 'Enter Phone Number',
        'aria-describedby' => 'phoneHelp',
        'required' => true
    ]) ?>
</div>

<div class="form-group">
    <?= $this->Form->control('password', [
        'type' => 'password',
        'label' => false,
        'class' => 'form-control form-control-user',
        'id' => 'password',
        'placeholder' => 'Enter Password',
        'aria-describedby' => 'passwordHelp',
        'required' => true
    ]) ?>
</div>

<div class="form-group">
    <?= $this->Form->control('confirm_password', [
        'type' => 'password',
        'label' => false,
        'class' => 'form-control form-control-user',
        'id' => 'confirm_password',
        'placeholder' => 'Confirm Password',
        'aria-describedby' => 'confirmPasswordHelp',
        'required' => true
    ]) ?>
</div>










                                        
                                        <?= $this->Form->button(__('Sign Up'), ['class' => 'btn btn-primary btn-user btn-block']) ?>

                                        <?= $this->Form->end() ?>
                                        
                                    
                                    <hr>
                                    
                                    <div class="text-center">
                                        
                                        <?= $this->Html->link('Already have an account? Login!', ['controller' => 'Users', 'action' => 'login'], ['class' => 'small']) ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>