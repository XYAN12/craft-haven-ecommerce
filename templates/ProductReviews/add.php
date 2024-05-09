<div class="container">
    <h3 class="mt-3"><?= __('Add New Product Review') ?></h3>
    <?= $this->Form->create($productReview) ?>
    <fieldset>
        <legend><?= __('Product Review') ?></legend>
        <?= $this->Form->control('userid', ['type' => 'hidden', 'value' => $loggedInUserId]) ?>
        <?= $this->Form->control('productid', ['type' => 'hidden', 'value' => $productId]) ?>
        <div class="form-group">
            <?= $this->Form->label('Rating', null, ['class' => 'control-label']) ?>
            <?= $this->Form->select(
                'rating',
                [0 => '0 Stars', 1 => '1 Star', 2 => '2 Stars', 3 => '3 Stars', 4 => '4 Stars', 5 => '5 Stars'],
                ['class' => 'form-control']
            ) ?>
        </div>
        <div class="form-group">
            <?= $this->Form->label('Review Text', null, ['class' => 'control-label']) ?>
            <?= $this->Form->textarea('review_text', ['class' => 'form-control', 'rows' => '3']) ?>
        </div>
        <?= $this->Form->control('review_date', ['type' => 'hidden', 'value' => date('Y-m-d H:i:s')]) ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link(__('Cancel'), 
    ['controller' => 'ProductReviews', 'action' => 'review', $productId],
    ['class' => 'btn btn-danger', 'role' => 'button']
) ?>
    <?= $this->Form->end() ?>


</div>



