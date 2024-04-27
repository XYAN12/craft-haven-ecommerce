<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Subcategory $subcategory
 * @var string[]|\Cake\Collection\CollectionInterface $categories
 */
?>


<section class="vh-100">
    <div class="container-fluid h-custom">
        <div>
            <div class="col-md-8 col-lg-6 col-xl-4 mx-auto">
            <?= $this->Form->create($subcategory) ?>
                <fieldset>
                    <legend><?= __('Update Subategory') ?></legend>
                    

                    <?= $this->Form->control('category_id', [
                        'options' => $categories,
                        'empty' => 'Select a Subcategory', // or simply `true` for an empty option with no text
                        'label' => ['class' => 'form-label', 'text' => 'Subcategory'],
                        'class' => 'form-control form-control-lg',
                        'required' => true
                    ]) ?>
                    <br>
                    
                    <?= $this->Form->control('name', [
                        'label' => ['class' => 'form-label', 'text' => 'Name'],
                        'class' => 'form-control form-control-lg',
                        'required' => true
                    ]) ?>

                </fieldset>
                <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</section>