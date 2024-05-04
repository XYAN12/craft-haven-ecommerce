<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Cart $cart
 */
?>

        <h4><?= __('My Cart') ?></h4>
        <?php if (!empty($cart->cart_items)) : ?>
        <div class="table-responsive">
            <table>
                <tr>
                    <th>product image</th>
                    <th><?= __('Product Name') ?></th>
                    
                    <th><?= __('Quantity') ?></th>
                    <th><?= __('Price') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($cart->cart_items as $cartItem) : ?>
                <tr>
                    <td>                       
                         <?= $this->Html->image('product-img/' . h($cartItem->product->image1), ['alt' => 'Product Image','width' => '100', 'height' => '100']) ?>
                </td>

                    <std><?= h($cartItem->product->name) ?></td> 

                    <td>
                    <div class="input-group-prepend">
                    <button class="btn btn-outline-secondary" type="button" id="button-minus">-</button>
                </div>
                <input type="text" class="form-control text-center" value=<?= h($cartItem->quantity) ?> id="quantity" name="quantity">
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary" type="button" id="button-plus">+</button>
                </div>


                </td>


                    
                    <td><?= h($cartItem->price) ?></td>
                    <td class="actions">
                        
                        <?= $this->Form->postLink(__('Remove'), ['controller' => 'CartItems', 'action' => 'delete', $cartItem->id]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <?php endif; ?>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    var baseLink = $('#add-to-cart-link').attr('href'); // Store the original link without quantity

    // Function to update the link with the current quantity
    function updateLink() {
        var quantity = $('#quantity').val(); // Get the current value of the quantity input
        $('#add-to-cart-link').attr('href', baseLink + '/' + quantity); // Append the current quantity to the base URL
    }

    // Event listeners for the plus and minus buttons
    $('#button-plus, #button-minus').click(function() {
        var currentQuantity = parseInt($('#quantity').val()); // Get the current quantity as an integer
        if ($(this).is('#button-plus')) {
            $('#quantity').val(currentQuantity + 1); // Increment the quantity
        } else {
            if (currentQuantity > 1) {
                $('#quantity').val(currentQuantity - 1); // Decrement the quantity if more than 1
            }
        }
        updateLink(); // Update the link whenever the quantity changes
    });

    // Update the link initially on page load
    updateLink();
});
</script>

