<div class="container">
    <h3 class="mt-3"><?= __('Review Product: {0}', $product->name) ?></h3>
    <?= $this->Html->link(__('New Product Review'), ['controller' => 'ProductReviews', 'action' => 'add', $product->id], ['class' => 'btn btn-primary float-right']) ?>
    <h3 class="mt-3"><?= __('Product Reviews') ?></h3>
    <!-- Rest of the code remains the same -->
</div>
        <table class="table table-striped">
            <thead>
            <tr>
                <th><?= $this->Paginator->sort('Review ID') ?></th>
                <th><?= $this->Paginator->sort('User ID') ?></th>
                <th><?= $this->Paginator->sort('Product ID') ?></th>
                <th><?= $this->Paginator->sort('Rating') ?></th>
                <th><?= $this->Paginator->sort('Review Date') ?></th>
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
                        <?= $this->Html->link(__('View'), ['action' => 'view', $review->review_id], ['class' => 'btn btn-info btn-sm']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $review->review_id], ['class' => 'btn btn-primary btn-sm']) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $review->review_id], ['confirm' => __('Are you sure you want to delete # {0}?', $review->review_id), 'class' => 'btn btn-danger btn-sm']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- Paginator -->
    <div class="paginator">
        <?= $this->Paginator->prev(__('Previous'), ['class' => 'btn btn-secondary btn-sm']) ?>
        <?= $this->Paginator->numbers(['class' => 'btn btn-secondary btn-sm']) ?>
        <?= $this->Paginator->next(__('Next'), ['class' => 'btn btn-secondary btn-sm']) ?>
    </div>
</div>
