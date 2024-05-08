<div class="container">
    <h3 class="mt-3"><?= __('Edit Product Review') ?></h3>
    <div class="row">
        <div class="col-md-6">
            <?= $this->Form->create($productReview) ?>
            <fieldset>
                <div class="form-group">
                    <?= $this->Form->control('userid', ['class' => 'form-control', 'readonly' => true]) ?>
                </div>
                <div class="form-group">
                    <?= $this->Form->control('productid', ['class' => 'form-control', 'readonly' => true]) ?>
                </div>
                <div class="form-group">
                    <?= $this->Form->control('rating', ['class' => 'form-control']) ?>
                </div>
                <div class="form-group">
                    <?= $this->Form->control('review_text', ['class' => 'form-control']) ?>
                </div>
                <div class="form-group">
                    <?= $this->Form->control('review_date', ['class' => 'form-control', 'readonly' => true]) ?>
                </div>
            </fieldset>
            <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
