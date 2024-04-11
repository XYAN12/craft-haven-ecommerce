<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\AdminActivity> $adminActivities
 */
?>
<div class="adminActivities index content">
    <?= $this->Html->link(__('New Admin Activity'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Admin Activities') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('admin_id') ?></th>
                    <th><?= $this->Paginator->sort('product_id') ?></th>
                    <th><?= $this->Paginator->sort('activity_type') ?></th>
                    <th><?= $this->Paginator->sort('activity_date') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($adminActivities as $adminActivity): ?>
                <tr>
                    <td><?= $this->Number->format($adminActivity->id) ?></td>
                    <td><?= $adminActivity->hasValue('administration') ? $this->Html->link($adminActivity->administration->first_name, ['controller' => 'Administrations', 'action' => 'view', $adminActivity->administration->id]) : '' ?></td>
                    <td><?= $adminActivity->hasValue('product') ? $this->Html->link($adminActivity->product->name, ['controller' => 'Products', 'action' => 'view', $adminActivity->product->id]) : '' ?></td>
                    <td><?= h($adminActivity->activity_type) ?></td>
                    <td><?= h($adminActivity->activity_date) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $adminActivity->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $adminActivity->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $adminActivity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $adminActivity->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
