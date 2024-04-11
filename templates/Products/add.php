<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */

$this->assign('title', 'Add Product');
?>

<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="products form content">
            <?= $this->Form->create($product, ['type' => 'file']) ?>
            <fieldset>
                <legend><?= __('Add Product') ?></legend>
                <?php
                    echo $this->Form->control('name', ['label' => 'Product Name']);
                    echo $this->Form->control('description');
                    echo $this->Form->control('price', ['label' => 'Price']);
                    echo $this->Form->control('stock_quantity', ['label' => 'Stock Quantity']);
                    
                    // Fields for three images
                    for ($i = 0; $i < 3; $i++) {
                        echo $this->Form->control("product_images.$i.image_path", ['type' => 'file']);
                    }
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
