<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductReview $productReview
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Product Review'), ['action' => 'edit', $productReview->review_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Product Review'), ['action' => 'delete', $productReview->review_id], ['confirm' => __('Are you sure you want to delete # {0}?', $productReview->review_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Product Reviews'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Product Review'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productReviews view content">
            <h3><?= h($productReview->review_id) ?></h3>
            <table>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $productReview->hasValue('user') ? $this->Html->link($productReview->user->first_name, ['controller' => 'Users', 'action' => 'view', $productReview->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Product') ?></th>
                    <td><?= $productReview->hasValue('product') ? $this->Html->link($productReview->product->name, ['controller' => 'Products', 'action' => 'view', $productReview->product->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Review Id') ?></th>
                    <td><?= $this->Number->format($productReview->review_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Rating') ?></th>
                    <td><?= $productReview->rating === null ? '' : $this->Number->format($productReview->rating) ?></td>
                </tr>
                <tr>
                    <th><?= __('Review Date') ?></th>
                    <td><?= h($productReview->review_date) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
