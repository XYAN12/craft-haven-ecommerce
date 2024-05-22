<div class="container">
    <h3 class="mt-3"><strong><?= __( $product->name) ?></strong></h3>
    <div class="d-flex justify-content-end">
        <?= $this->Html->link(__('Add Review'), ['controller' => 'ProductReviews', 'action' => 'add', $product->id], ['class' => 'btn btn-primary me-2']) ?>
        <?= $this->Html->link(__('Back'), ['controller' => 'Products', 'action' => 'view', $product->id], ['class' => 'btn btn-primary', 'role' => 'button']) ?>
    </div>
   
    <p><strong>Average Rating of Product:</strong> <?= number_format($averageRating, 1) ?>/5</p>
    <table class="table table-striped">
        <thead>
        <tr>
            <th><?= $this->Paginator->sort('Rating') ?></th>
            <th><?= $this->Paginator->sort('Review') ?></th>
            <th><?= $this->Paginator->sort('Review Date') ?></th>
            <th class="actions"><?= __('Actions') ?></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($productReviews as $review): ?>
            <tr>
                <td><?= h($review->rating) ?> stars</td>

                <td><?= h($review->review_text) ?></td>
                <td><?= h($review->review_date) ?></td>
                <td class="actions">
                    <?php if ($loggedInUserId === $review->userid): ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $review->review_id], ['confirm' => __('Are you sure you want to delete # {0}?', $review->review_id), 'class' => 'btn btn-danger btn-sm']) ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <!--
    <div class="paginator text-center"> 
        <?= $this->Paginator->prev(__('Previous'), ['class' => 'btn btn-secondary btn-sm', 'disabled' => !$this->Paginator->hasPrev()]) ?>
        <?= $this->Paginator->numbers(['class' => 'btn btn-secondary btn-sm']) ?>
        <?= $this->Paginator->next(__('Next'), ['class' => 'btn btn-secondary btn-sm', 'disabled' => !$this->Paginator->hasNext()]) ?>
    </div>
    -->
</div>
