<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Administration $administration
 */
?>
<section class="vh-100">
    <div class="container-fluid h-custom">
        <div>
            
            <div class="col-md-8 col-lg-6 col-xl-4 mx-auto">
                <?= $this->Form->create($administration, ['class' => 'form']) ?>
            <fieldset>
                <legend><?= __('Update Administration') ?></legend>
                <?php
                    echo $this->Form->control('first_name', ['class' => 'form-control']);
                    echo $this->Form->control('last_name', ['class' => 'form-control']);
                    echo $this->Form->control('admin_password', ['class' => 'form-control']);
                    echo $this->Form->control('email', ['class' => 'form-control']);
                ?>
            </fieldset>
            <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
