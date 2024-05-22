<style>
    .shipping-information .information-item:first-child {
        padding-top: 1.25rem;
    }

    .align-self-center {

        align-self: center !important;
    }

    .shipping-information .sub-heading {
        font-family: pandora text, Arial, sans-serif;
        font-size: .875rem;
        line-height: 1.5;
        margin: .0390625rem 0 .1875rem;
    }

    .shipping-information .sub-text {
        color: #71706c;
        font-size: .75rem;
        margin-bottom: .625rem;
    }

    .left-icon {
        margin-right: 20px;  /* Adjust the space as needed */
    }

    .input-group {
        width: 100%;
        border-radius: 4px;
        overflow: hidden;
        border: 1px solid #ced4da;
    }



    .input-group .form-control {
        border: none;
        box-shadow: none;
        text-align: center;
        font-size: 16px;
        height: 38px;
    }


    .input-group .btn-outline-secondary {
        background-color: #fff;
        border: none;
        color: #495057;
        padding: 0 15px;
        height: 38px;
    }

    .input-group .btn-outline-secondary:hover,
    .input-group .btn-outline-secondary:focus {
        color: #fff;
        background-color: #28a745;
        outline: none;
        box-shadow: none;
    }

    .input-group-prepend, .input-group-append {
        border-radius: 0;
    }

    .input-group-prepend {
        margin-right: -1px;
        height: 38px;
    }

    .input-group-append {
        margin-left: -1px;
        height: 38px;
    }

    .checkOut-btn {
        background-color: #edf6d2;
        border: none;
        color: black;
    }

    .checkOut-btn:hover {
        background-color: #28a745;
    }



</style>

<section class="h-100 gradient-custom">
    <div class="container py-5">
        <div class="row d-flex justify-content-center my-4">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header py-3">
                        <h5 class="mb-0">My Cart - <?= h($totalQuantity) ?> Items</h5>

                    </div>
                    <div class="card-body">
                        <?php if (!empty($cart->cart_items)) : ?>
                            <?php foreach ($cart->cart_items as $cartItem) : ?>
                                <!-- Single item -->
                                <div class="row">
                                    <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                                        <!-- Image -->
                                        <div class="bg-image hover-overlay hover-zoom ripple rounded" data-mdb-ripple-color="light">


                                            <?= $this->Html->link(
                                                $this->Html->image('product-img/' . h($cartItem->product->image1), ['alt' => 'Product Image', 'class' => 'w-100']),
                                                ['controller' => 'Products', 'action' => 'view', $cartItem->product->id],
                                                ['escape' => false]
                                            ) ?>

                                            </td>
                                            <a href="#!">
                                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.2)"></div>
                                            </a>

                                        </div>
                                        <!-- Image -->
                                    </div>

                                    <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                                        <!-- Data -->
                                        <p><strong><?= $this->Html->link(
                                                    h($cartItem->product->name),
                                                    ['controller' => 'Products', 'action' => 'view', $cartItem->product->id],
                                                    ['style' => 'color: black;']
                                                ) ?></strong></p>
                                        <p>Category: <?= h($cartItem->product->subcategory->category->name) ?>, <?= h($cartItem->product->subcategory->name) ?> </p>
                                        <?= $this->Form->postLink(__('Remove'), ['controller' => 'CartItems', 'action' => 'delete', $cartItem->id]) ?>

                                        <!-- Data -->
                                    </div>

                                    <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                                        <!-- Price -->
                                        <p class="text-right">
                                            <strong>$<?= h($cartItem->price) ?></strong>
                                        </p>
                                        <?php if ($cartItem->quantity > 1): ?>
                                            <p class="text-right"  style="font-size: 0.9em; color: gray;">
                                                $<?= h(number_format($cartItem->price / $cartItem->quantity, 2)) ?> Each
                                            </p>
                                        <?php endif; ?>
                                        <!-- Price -->

                                        <!-- Quantity -->
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <?php
                                                $identity = $this->request->getAttribute('identity');
                                                echo $this->Form->create(null, [
                                                    'url' => ['controller' => 'CartItems', 'action' => 'minusQuantity', $cartItem->id, $identity->id]
                                                ]);
                                                echo $this->Form->button('-', [
                                                    'type' => 'submit',
                                                    'class' => 'btn btn-outline-secondary',
                                                    'id' => 'button-minus',
                                                    $cartItem->quantity <= 1 ? 'disabled' : ''
                                                ]);
                                                echo $this->Form->end();
                                                ?>
                                            </div>
                                            <input type="text" class="form-control text-center" value="<?= h($cartItem->quantity) ?>" id="quantity" name="quantity">
                                            <div class="input-group-append">
                                                <?php
                                                $identity = $this->request->getAttribute('identity');
                                                echo $this->Form->create(null, [
                                                    'url' => ['controller' => 'CartItems', 'action' => 'addQuantity', $cartItem->id, $identity->id]
                                                ]);
                                                echo $this->Form->button('+', [
                                                    'type' => 'submit',
                                                    'class' => 'btn btn-outline-secondary',
                                                    'id' => 'button-plus'
                                                ]);
                                                echo $this->Form->end();
                                                ?>
                                            </div>
                                        </div>

                                        <!-- Quantity -->


                                    </div>
                                </div>
                                <!-- Single item -->


                                <hr class="my-4" />
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-info">
                                You have nothing in carts, please <?= $this->Html->link('continue shopping', ['controller' => 'Products', 'action' => 'index'])?>!
                            </div>
                        <?php endif; ?>


                    </div>
                </div>
                <!-- Image -->
              </div>

              <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                <!-- Data -->
                <p><strong><?= $this->Html->link(
                    h($cartItem->product->name),
                    ['controller' => 'Products', 'action' => 'view', $cartItem->product->id],
                    ['style' => 'color: black;']
                ) ?></strong></p>
                <p>Category: <?= h($cartItem->product->subcategory->category->name) ?>, <?= h($cartItem->product->subcategory->name) ?> </p>
                <?= $this->Form->postLink(__('Remove'), ['controller' => 'CartItems', 'action' => 'delete', $cartItem->id]) ?>

                <!-- Data -->
              </div>

              <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <!-- Price -->
                <p class="text-right">
                  <strong>$<?= h($cartItem->price) ?></strong>
                </p>
                <?php if ($cartItem->quantity > 1): ?>
                    <p class="text-right"  style="font-size: 0.9em; color: gray;">
                        $<?= h(number_format($cartItem->price / $cartItem->quantity, 2)) ?> Each
                    </p>
                <?php endif; ?>
                <!-- Price -->

                <!-- Quantity -->
                <div class="input-group mb-3">
    <div class="input-group-prepend">
    <?php
        $identity = $this->request->getAttribute('identity');
        echo $this->Form->create(null, [
            'url' => ['controller' => 'CartItems', 'action' => 'minusQuantity', $cartItem->id, $identity->id]
        ]);
        echo $this->Form->button('-', [
            'type' => 'submit',
            'class' => 'btn btn-outline-secondary',
            'id' => 'button-minus',
            $cartItem->quantity <= 1 ? 'disabled' : ''
        ]);
        echo $this->Form->end();
        ?>
    </div>
    <input type="text" class="form-control text-center" value="<?= h($cartItem->quantity) ?>" id="quantity" name="quantity" readonly style="background-color: white;">
    <div class="input-group-append">
        <?php
        $identity = $this->request->getAttribute('identity');
        echo $this->Form->create(null, [
            'url' => ['controller' => 'CartItems', 'action' => 'addQuantity', $cartItem->id, $identity->id]
        ]);
        echo $this->Form->button('+', [
            'type' => 'submit',
            'class' => 'btn btn-outline-secondary',
            'id' => 'button-plus'
        ]);
        echo $this->Form->end();
        ?>
    </div>
</div>

                <!-- Quantity -->


            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header py-3">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-0">
                                Subtotal
                                <span>$<?= h(number_format($totalPrice, 2)) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                Shipping
                                <span>$<?= h(number_format($shippingFee, 2)) ?></span>
                            </li>
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 mb-3">
                                <div>
                                    <strong>Total amount</strong>
                                    <strong>
                                        <p class="mb-0">(including GST)</p>
                                    </strong>
                                </div>
                                <span><strong>$<?= h(number_format($totalAmount, 2)) ?></strong></span>
                            </li>
                        </ul>

                        <button type="button" onclick="redirectToPaymentPage()" class="btn btn-primary btn-lg btn-block checkOut-btn">
                            Go to checkout
                        </button>
                    </div>
                </div>

                <?= $this->Html->image('icon/payment.jpg', ['alt' => 'Payments Icon', 'class' => 'me-2', 'style' => 'max-width:100%; height:auto;']) ?>
                <br>
                <hr>
                <div class="content-asset">
                    <div class="shipping-information">
                        <div class="information-item d-flex">
                            <div class="left-icon align-self-center"><span><i class="fas fa-shopping-cart"></i></span></div>
                            <div>
                                <div class="sub-heading">Shipping Options</div>
                                <p class="sub-text"><strong>Express</strong>: Free on orders over $200.</p>
                                <p class="sub-text"><strong>Click &amp; Collect</strong>: Free on all orders. Ready for pickup within 2 hours when ordered before 1pm.</p>
                            </div>
                        </div>
                        <hr>
                        <div class="information-item d-flex">
                            <div class="left-icon align-self-center"><span><i class="fas fa-exchange-alt"></i></span></div>
                            <div>
                                <div class="sub-heading">Free and Easy Returns</div>
                                <p class="sub-text">If you are not satisfied with your purchase, you may return unused items in original condition within 30 days.</p>
                            </div>
                        </div>
                        <hr>
                        <div class="information-item d-flex">
                            <div class="left-icon align-self-center"><span> <i class="fas fa-comment-dots"></i></span></div>
                            <div>
                                <div class="sub-heading">Need help?</div>
                                <p class="sub-text">
                                    <?= $this->Html->link('Contact us', ['controller' => 'Contactus', 'action' => 'index']) ?>
                                    if you have any questions or concerns.
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script>
        function redirectToPaymentPage() {
            <?php if (!empty($cart->cart_items)): ?>
            window.location.href = '<?= $this->Url->build(['controller' => 'Payments', 'action' => 'view', $cart->id]) ?>';
            <?php else: ?>
            // 购物车为空时,禁用按钮
            event.preventDefault();
            alert("You don't have anything in carts, please continue shopping!");
            <?php endif; ?>
        }

    </script>
</section>

