<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $category
 */
?>


<section class="vh-100">
    <div class="container-fluid h-custom">
        <div>
            <div class="col-md-8 col-lg-6 col-xl-4 mx-auto">
                <?= $this->Form->create($category) ?>
                <fieldset>
                    <legend><?= __('Update Category') ?></legend>
                    <?= $this->Form->control('name', ['label' => 'Name', 'class' => 'form-control']) ?>
                </fieldset>
                <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</section>
