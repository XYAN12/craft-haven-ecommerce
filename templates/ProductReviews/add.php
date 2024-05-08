<div class="container">
    <h3 class="mt-3"><?= __('Add New Product Review') ?></h3>
    <?= $this->Form->create($productReview) ?>
    <fieldset>
        <legend><?= __('Product Review') ?></legend>
        <?= $this->Form->control('userid', ['type' => 'hidden', 'value' => $loggedInUserId]) ?>
        <?= $this->Form->control('productid', ['type' => 'hidden', 'value' => $productId]) ?>
        <?= $this->Form->control('rating', ['label' => 'Rating (1-5)']) ?>
        <?= $this->Form->control('review_date', ['type' => 'hidden', 'value' => date('Y-m-d H:i:s')]) ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Form->end() ?>
</div>
