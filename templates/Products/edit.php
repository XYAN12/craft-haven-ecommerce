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
                <?= $this->Form->create($product, ['class' => 'form','type' => 'file','enctype' => 'multipart/form-data']) ?>
                <fieldset>
                    <legend><?= __('Update Product') ?></legend>
                    <?= $this->Form->control('name', ['class' => 'form-control']) ?><br>
                    <?= $this->Form->control('description', ['class' => 'form-control']) ?><br>
                    <?= $this->Form->control('price', ['class' => 'form-control']) ?><br>
                    <?= $this->Form->control('stock', ['class' => 'form-control']) ?><br>
                     <!-- Product Subcategory -->
                     <?= $this->Form->control('subcategory_id', [
                        'options' => $subcategories,
                        'empty' => 'Select a Subcategory', // or simply `true` for an empty option with no text
                        'label' => ['class' => 'form-label', 'text' => 'Subcategory'],
                        'class' => 'form-control form-control-lg',
                        'required' => true
                    ]) ?><br>

                    <!-- image 1-->
                    <p>Current Image 1:</p>
                    <?= $this->Html->image('product-img/' . h($product->image1), ['alt' => 'Product Image', 'width' => '100', 'height' => '100']) ?>

                    <p>Update Image 1 by uploading new image file here</p>
                    <?= $this->Form->control('image1', ['type' => 'file', 'class' => 'form-control', 'label' => 'Image 1']) ?>
                    <br>

                    <!-- image 2 -->

                    <p>Current Image 2:</p>
                    <?= $this->Html->image('product-img/' . h($product->image2), ['alt' => 'Product Image', 'width' => '100', 'height' => '100']) ?>
                    <p>Update Image 2 by uploading new image file here</p>
                    <?= $this->Form->control('image2', ['type' => 'file', 'class' => 'form-control', 'label' => 'Image 2']) ?>
                    <br>

                    <!-- image 3-->

                    <p>Current Image 3:</p>
                    <?= $this->Html->image('product-img/' . h($product->image3), ['alt' => 'Product Image', 'width' => '100', 'height' => '100']) ?>
                    <p>Update Image 3 by uploading new image file here</p>
                    <?= $this->Form->control('image3', ['type' => 'file', 'class' => 'form-control', 'label' => 'Image 3']) ?>


                </fieldset>
                <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
                    <br><br><br><br><br><br>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</section>

