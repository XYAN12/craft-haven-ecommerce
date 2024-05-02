<?php foreach ($products as $product): ?>
                        <div class="col mb-4">




                       
    <div class="card product-card h-100" onclick="location.href='<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $product->id]) ?>'">
        <?= $this->Html->image('product-img/' . h($product->image1), [
            'alt' => $product->name,
            'class' => 'card-img-top product-image primary-image'
        ]) ?>
        <?= $this->Html->image('product-img/' . h($product->image2), [
            'alt' => $product->name,
            'class' => 'card-img-top product-image hover-image'
        ]) ?>
        <div class="product-details">
            <h5 class="fw-bolder product-name"><?= h($product->name) ?></h5>
            <button class="btn btn-outline-primary add-to-cart-btn" <?= $product->stock > 0 ? '' : 'disabled' ?>>Add to Cart</button>
            <span class="product-price align-price">$<?= $this->Number->format($product->price) ?></span>
        </div>
    </div>
        </div>





                    <?php endforeach; ?>