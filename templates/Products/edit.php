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
                <?= $this->Form->create($product, ['class' => 'form']) ?>
                <fieldset>
                    <legend><?= __('Update Product') ?></legend>
                    <?= $this->Form->control('name', ['class' => 'form-control']) ?>
                    <?= $this->Form->control('description', ['class' => 'form-control']) ?>
                    <?= $this->Form->control('price', ['class' => 'form-control']) ?>
                    <?= $this->Form->control('stock', ['class' => 'form-control']) ?>
                    <?= $this->Form->control('subcategory', ['class' => 'form-control']) ?>
                    <?= $this->Form->control('subcategory_id', [
                        'options' => $subcategories,
                        'empty' => 'Select a Subcategory', // or simply `true` for an empty option with no text
                        'label' => ['class' => 'form-label', 'text' => 'Subcategory'],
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

