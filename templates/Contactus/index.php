<!-- Include Bootstrap CSS for styling -->
<?= $this->Html->css('https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css') ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h2>Contact Us</h2>
            <?= $this->Form->create(null, ['url' => ['controller' => 'Contactus', 'action' => 'add']]) ?>
            <div class="form-group">
                <?= $this->Form->control('email', ['label' => 'Email', 'class' => 'form-control']) ?>
            </div>
            <div class="form-group">
                <?= $this->Form->control('heading', ['label' => 'Subject', 'class' => 'form-control', 'maxlength' => '80']) ?>            </div>
            <div class="form-group">
                <?= $this->Form->control('message', ['label' => 'Message', 'class' => 'form-control', 'rows' => '4']) ?>
            </div>
            <div class="form-group">
                <?= $this->Form->button('Send', ['class' => 'btn btn-primary']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<!-- Include Bootstrap and jQuery -->
<?= $this->Html->script('https://code.jquery.com/jquery-3.3.1.slim.min.js') ?>
<?= $this->Html->script('https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js') ?>
