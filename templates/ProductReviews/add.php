<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductReview $productReview
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Collection\CollectionInterface|string[] $products
 */
?>
<div class="row">
    <div class="column column-80">
        <div class="productReviews form content">
            <?= $this->Form->create($productReview) ?>
            <fieldset>
                <legend><?= __('Add Product Review') ?></legend>
                <?= $this->Form->control('user_id', ['options' => $users, 'empty' => true]) ?>
                <?= $this->Form->control('product_id', ['options' => $products, 'empty' => true]) ?>
                <?= $this->Form->control('rating') ?>
                <?= $this->Form->control('review_date') ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<div class="productReviews index content">
    <?= $this->Html->link(__('New Product Review'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Product Reviews') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
            <tr>
                <th><?= $this->Paginator->sort('review_id') ?></th>
                <th><?= $this->Paginator->sort('user_id') ?></th>
                <th><?= $this->Paginator->sort('product_id') ?></th>
                <th><?= $this->Paginator->sort('rating') ?></th>
                <th><?= $this->Paginator->sort('review_date') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($productReviews as $productReview): ?>
                <tr>
                    <td><?= $this->Number->format($productReview->review_id) ?></td>
                    <td><?= $productReview->has('user') ? $this->Html->link($productReview->user->first_name, ['controller' => 'Users', 'action' => 'view', $productReview->user->id]) : '' ?></td>
                    <td><?= $productReview->has('product') ? $this->Html->link($productReview->product->name, ['controller' => 'Products', 'action' => 'view', $productReview->product->id]) : '' ?></td>
                    <td><?= $productReview->rating === null ? '' : $this->Number->format($productReview->rating) ?></td>
                    <td><?= h($productReview->review_date) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $productReview->review_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $productReview->review_id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $productReview->review_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productReview->review_id)]) ?>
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
