<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductReview $productReview
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Collection\CollectionInterface|string[] $products
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Product Reviews'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productReviews form content">
            <?= $this->Form->create($productReview) ?>
            <fieldset>
                <legend><?= __('Add Product Review') ?></legend>
                <?php
                    echo $this->Form->control('userid');
                    echo $this->Form->control('productid');
                    echo $this->Form->control('rating');
                    echo $this->Form->control('review_text');
                    echo $this->Form->control('review_date');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
