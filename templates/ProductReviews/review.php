<div class="product-review content">
    <h3><?= __('Review Product: {0}', $product->name) ?></h3>
    <?= $this->Html->link(__('New Product Review'), ['controller' => 'ProductReviews', 'action' => 'review', $product->id], ['class' => 'button float-right']) ?>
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
            <?php foreach ($productReviews as $review): ?>
                <tr>
                    <td><?= h($review->review_id) ?></td>
                    <td><?= h($review->userid) ?></td>
                    <td><?= h($review->productid) ?></td>
                    <td><?= h($review->rating) ?></td>
                    <td><?= h($review->review_date) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $review->review_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $review->review_id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $review->review_id], ['confirm' => __('Are you sure you want to delete # {0}?', $review->review_id)]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- Paginator -->
    <div class="paginator">
        <?= $this->Paginator->prev(__('Previous')) ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next(__('Next')) ?>
    </div>
</div>
