<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Administration> $administrations
 */
?>
<div class="administrations index content">
    <?= $this->Html->link(__('New Administration'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Administrations') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('first_name') ?></th>
                    <th><?= $this->Paginator->sort('last_name') ?></th>
                    <th><?= $this->Paginator->sort('admin_password') ?></th>
                    <th><?= $this->Paginator->sort('email') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($administrations as $administration): ?>
                <tr>
                    <td><?= $this->Number->format($administration->id) ?></td>
                    <td><?= h($administration->first_name) ?></td>
                    <td><?= h($administration->last_name) ?></td>
                    <td><?= h($administration->admin_password) ?></td>
                    <td><?= h($administration->email) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $administration->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $administration->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $administration->id], ['confirm' => __('Are you sure you want to delete # {0}?', $administration->id)]) ?>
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
