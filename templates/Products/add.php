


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
                <?= $this->Form->create($product, ['class' => 'form', 'type' => 'file']) ?>
                <fieldset>
                    <h1><legend><?= __('Add New Product') ?></legend></h1>

                    <!-- Product Name -->
                    <?= $this->Form->control('name', [
                        'label' => ['class' => 'form-label', 'text' => 'Product Name'],
                        'class' => 'form-control form-control-lg',
                        'required' => true
                    ]) ?>
<br>
                    <!-- Product Description. -->
                    <?= $this->Form->control('description', [
                        'label' => ['class' => 'form-label', 'text' => 'Product Description'],
                        'class' => 'form-control form-control-sm', // Adjusted class for smaller size
                        'style' => 'resize: vertical;', // Allow vertical resizing
                        'required' => true
                    ]) ?>

<br>
                    <!-- Product Price -->
                    <?= $this->Form->control('price', [
                        'label' => ['class' => 'form-label', 'text' => 'Price'],
                        'class' => 'form-control form-control-lg',
                        'required' => true,
                        'type' => 'number',
                        'step' => '0.01'  // Allows decimal values
                    ]) ?>
<br>
                    <!-- Product Stock -->
                    <?= $this->Form->control('stock', [
                        'label' => ['class' => 'form-label', 'text' => 'Stock Quantity'],
                        'class' => 'form-control form-control-lg',
                        'required' => true
                    ]) ?>

<br>
                    <!-- Product Subcategory -->
                    <?= $this->Form->control('subcategory_id', [
                        'options' => $subcategories,
                        'empty' => 'Select a Subcategory', // or simply `true` for an empty option with no text
                        'label' => ['class' => 'form-label', 'text' => 'Subcategory'],
                        'class' => 'form-control form-control-lg',
                        'required' => true
                    ]) ?>
<br>
                    <!-- Image Uploads -->
                    <?= $this->Form->control('image1', ['type' => 'file', 'class' => 'form-control', 'label' => 'Image 1']) ?>
                    <br>
                    <!-- Image Uploads -->
                    <?= $this->Form->control('image2', ['type' => 'file', 'class' => 'form-control', 'label' => 'Image 2']) ?>
                    <br>
                    <!-- Image Uploads -->
                    <?= $this->Form->control('image3', ['type' => 'file', 'class' => 'form-control', 'label' => 'Image 3']) ?>


                </fieldset>

                <div class="text-center text-lg-start mt-4 pt-2">
                    <?= $this->Form->button(__('Add Product'), ['class' => 'btn btn-primary btn-lg', 'style' => 'padding-left: 2.5rem; padding-right: 2.5rem;']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>

</section>



