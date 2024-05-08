<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ProductReview> $productReviews
 */
?>
<div class="product-review content">
    <h3><?= __('Review Product: {0}', $product->name) ?></h3>
    <?= $this->Html->link(__('New Product Review'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Product Reviews') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
            <tr>
                <th><?= $this->Paginator->sort('review_id') ?></th>
                <th><?= $this->Paginator->sort('userid') ?></th>
                <th><?= $this->Paginator->sort('productid') ?></th>
                <th><?= $this->Paginator->sort('rating') ?></th>
                <th><?= $this->Paginator->sort('review_date') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($productReviews as $productReview): ?>
                <tr>
                    <td><?= $this->Number->format($productReview->review_id) ?></td>
                    <td><?= $productReview->userid === null ? '' : $this->Number->format($productReview->userid) ?></td>
                    <td><?= $productReview->productid === null ? '' : $this->Number->format($productReview->productid) ?></td>
                    <td><?= $productReview->rating === null ? '' : $this->Number->format($productReview->rating) ?></td>
                    <td><?= h($productReview->review_date) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $productReview->review_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $productReview->review_id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $productReview->review_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productReview->review_id)]) ?>
                        <?= $this->Html->link(__('Review Product'), ['controller' => 'Products', 'action' => 'review', $productReview->productid], ['class' => 'button']) ?>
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
