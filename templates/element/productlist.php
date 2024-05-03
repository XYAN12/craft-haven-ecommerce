<?php 
$identity = $this->request->getAttribute('identity');
foreach ($products as $product): 
?>
    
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
            <?php
            if ($identity){
                if ($product->stock > 0) {
                    echo $this->Html->link(
                        'Add to Cart',
                        ['controller' => 'CartItems', 'action' => 'add', $identity->id, $product->id, 1],
                        ['class' => 'btn btn-outline-primary add-to-cart-btn', 'role' => 'button', 'escape' => false]
                    );
                } else {
                    echo $this->Html->tag('button', 'Add to Cart', [
                        'class' => 'btn btn-outline-primary add-to-cart-btn',
                        'role' => 'button',
                        'disabled' => 'disabled',
                        'type' => 'button' 
                    ]);
                }
            }else{
                // not login yet
                // go to login page
                if ($product->stock > 0) {
                    echo $this->Html->link(
                        'Add to Cart',
                        ['controller' => 'Users', 'action' => 'login'],
                        ['class' => 'btn btn-outline-primary add-to-cart-btn', 'role' => 'button', 'escape' => false]
                    );
                } else {
                    echo $this->Html->tag('button', 'Add to Cart', [
                        'class' => 'btn btn-outline-primary add-to-cart-btn',
                        'role' => 'button',
                        'disabled' => 'disabled',
                        'type' => 'button' 
                    ]);
                }
            }
            ?>
      
         <span class="product-price align-price">$<?= $this->Number->format($product->price) ?></span>
        </div>
    </div>
        </div>
 <?php endforeach; ?>