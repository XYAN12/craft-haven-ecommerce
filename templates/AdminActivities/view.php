<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\AdminActivity $adminActivity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Admin Activity'), ['action' => 'edit', $adminActivity->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Admin Activity'), ['action' => 'delete', $adminActivity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $adminActivity->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Admin Activities'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Admin Activity'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="adminActivities view content">
            <h3><?= h($adminActivity->activity_type) ?></h3>
            <table>
                <tr>
                    <th><?= __('Administration') ?></th>
                    <td><?= $adminActivity->hasValue('administration') ? $this->Html->link($adminActivity->administration->first_name, ['controller' => 'Administrations', 'action' => 'view', $adminActivity->administration->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Product') ?></th>
                    <td><?= $adminActivity->hasValue('product') ? $this->Html->link($adminActivity->product->name, ['controller' => 'Products', 'action' => 'view', $adminActivity->product->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Activity Type') ?></th>
                    <td><?= h($adminActivity->activity_type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($adminActivity->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Activity Date') ?></th>
                    <td><?= h($adminActivity->activity_date) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($adminActivity->description)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
