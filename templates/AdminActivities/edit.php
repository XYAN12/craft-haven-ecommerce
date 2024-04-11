<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AdminActivity $adminActivity
 * @var string[]|\Cake\Collection\CollectionInterface $administrations
 * @var string[]|\Cake\Collection\CollectionInterface $products
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $adminActivity->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $adminActivity->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Admin Activities'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="adminActivities form content">
            <?= $this->Form->create($adminActivity) ?>
            <fieldset>
                <legend><?= __('Edit Admin Activity') ?></legend>
                <?php
                    echo $this->Form->control('admin_id', ['options' => $administrations]);
                    echo $this->Form->control('product_id', ['options' => $products]);
                    echo $this->Form->control('activity_type');
                    echo $this->Form->control('activity_date');
                    echo $this->Form->control('description');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
