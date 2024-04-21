<?= $this->Html->css('sb-admin-2.css') ?>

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
                                        <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
                                    </div>
                                    <?= $this->Form->create(null, ['class' => 'user']) ?>
                                        <div class="form-group">
                                            
                                                <?= $this->Form->control('email', [
                                                    'type' => 'email',  // Explicitly set the type to 'email'
                                                    'label' => false,  // Do not generate a label element
                                                    'class' => 'form-control form-control-user',  // Add custom classes
                                                    'id' => 'exampleInputEmail',
                                                    'placeholder' => 'Enter Email Address...',
                                                    'aria-describedby' => 'emailHelp',
                                                    'required' => true  // HTML5 required attribute
                                                ]) ?>
                                        </div>
                                        <div class="form-group">
                                                <?= $this->Form->control('password', [
                                                    'type' => 'password',  // Explicitly set the type to 'email'
                                                    'label' => false,  // Do not generate a label element
                                                    'class' => 'form-control form-control-user',  // Add custom classes
                                                    'id' => 'password',
                                                    'placeholder' => 'Enter Password',
                                                    'aria-describedby' => 'passwordHelp',
                                                    'required' => true  // HTML5 required attribute
                                                ]) ?>
                                        </div>
                                        
                                      

                                        <?= $this->Form->button(__('Login'), ['class' => 'btn btn-primary btn-user btn-block']) ?>

                                        <?= $this->Form->end() ?>
                                        
                                    
                                    <hr>
                                    
                                    <div class="text-center">
                                        
                                        <?= $this->Html->link('Create an Account!', ['controller' => 'Users', 'action' => 'add'], ['class' => 'small']) ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>