<div class="row gx-4 gx-lg-5 align-items-center">
    <div class="col-md-6">
        <?= $this->Html->image('product-img/' . $product->image1, [
            'alt' => $product->name,
            'class' => 'card-img-top mb-5 mb-md-0'
        ]) ?>
    </div>
    <div class="col-md-6">
        <div class="small mb-1">Product: <?= h($product->sku) ?></div>
        <h1 class="display-5 fw-bolder"><?= h($product->name) ?></h1>
        <div class="fs-5 mb-4"> <!-- Adjusted spacing here -->
            <span class="text-decoration-line-through"><?= h($product->old_price) ?></span>
            <span><?= h($product->price) ?></span>
        </div>
        <p class="lead mb-4"><?= h($product->description) ?></p> <!-- Adjusted spacing here. -->
    </div>
</div>
