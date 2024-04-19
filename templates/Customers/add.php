

<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 */
?>
<section class="vh-100">
    <div class="container-fluid h-custom">
        <div>


            <div class="col-md-8 col-lg-6 col-xl-4 mx-auto">
                <?= $this->Form->create($customer, ['class' => 'form']) ?>
                <fieldset>
                    <h1><legend><?= __('New Customer') ?></legend></h1>
                    <br>

                    <!-- First Name -->
                    <div class="form-outline mb-4">
                        <?= $this->Form->control('first_name', [
                            'label' => ['class' => 'form-label', 'text' => 'First Name'],
                            'class' => 'form-control form-control-lg',
                            'placeholder' => 'Enter first name',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Last Name -->
                    <div class="form-outline mb-4">
                        <?= $this->Form->control('last_name', [
                            'label' => ['class' => 'form-label', 'text' => 'Last Name'],
                            'class' => 'form-control form-control-lg',
                            'placeholder' => 'Enter last name',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Email -->
                    <div class="form-outline mb-4">
                        <?= $this->Form->control('email', [
                            'type' => 'email',
                            'label' => ['class' => 'form-label', 'text' => 'Email Address'],
                            'class' => 'form-control form-control-lg',
                            'placeholder' => 'Enter a valid email address',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Address -->
                    <div class="form-outline mb-4">
                        <?= $this->Form->control('address', [
                            'label' => ['class' => 'form-label', 'text' => 'Address'],
                            'class' => 'form-control form-control-lg',
                            'placeholder' => 'Enter address',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Phone -->
                    <div class="form-outline mb-4">
                        <?= $this->Form->control('phone', [
                            'label' => ['class' => 'form-label', 'text' => 'Phone'],
                            'class' => 'form-control form-control-lg',
                            'placeholder' => 'Enter phone number',
                            'required' => true
                        ]) ?>
                    </div>


                    <!-- Password -->
                    <div class="form-outline mb-3">
                        <?= $this->Form->control('customer_password', [
                            'type' => 'password',
                            'label' => ['class' => 'form-label', 'text' => 'Password'],
                            'class' => 'form-control form-control-lg',
                            'placeholder' => 'Enter password',
                            'required' => true
                        ]) ?>
                    </div>


                    <!-- Password Confirmation -->
                    <div class="form-outline mb-4">
                    <?= $this->Form->control('confirm_password', [
                        'type' => 'password',
                        'label' => 'Confirm Password',
                        'required' => true,
                        'placeholder' => 'Enter password',
                        'class' => 'form-control form-control-lg'
                    ]) ?>
                    </div>



                </fieldset>

                <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Register'), ['class' => 'btn btn-primary btn-lg', 'style' => 'padding-left: 2.5rem; padding-right: 2.5rem;']) ?>
                    <p class="small fw-bold mt-2 pt-1 mb-0">
                        Already have an account? <?= $this->Html->link(__('Login'), ['action' => 'login'], ['class' => 'link-danger']) ?>
                    </p>

                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</section>

