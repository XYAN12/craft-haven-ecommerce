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
        <p class="lead mb-4"><?= h($product->description) ?></p> <!-- Adjusted spacing here -->
        <div class="d-flex mb-4"> <!-- Adjusted spacing here -->
            <form action="your_form_action_url" method="post"> <!-- Change "your_form_action_url" to your actual form action URL -->
                <!-- Add your HTML form fields here edit.-->
                <div class="mb-3">
                    <label for="inputQuantity" class="form-label">Quantity:</label>
                    <input class="form-control text-center" id="inputQuantity" name="inputQuantity" type="number" value="1" style="max-width: 3rem">
                </div>
                <!-- Add submit button -->
                <button type="submit" class="btn btn-primary">Add to Cart</button>
            </form>
        </div>
    </div>

</div>
