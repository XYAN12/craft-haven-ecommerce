<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>

<!-- Include Bootstrap CSS for styling -->
<?= $this->Html->css('https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css') ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

<style>
#features-benefits .card {
    margin-top: 20px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

#features-benefits i {
    color: #007bff; /* Primary color for icons */
    margin-bottom: 20px;
}

#features-benefits .card-title {
    color: #333; /* Dark grey or black for readability */
}

#features-benefits .card-text {
    font-size: 14px;
}

#features-benefits i {
    color: #6c757d; /* Bootstrap's gray color, you can use any gray shade you prefer */
    margin-bottom: 20px;
}

.divider {
    height: 1px; /* The thickness of the divider */
    background-color: #d3d3d3; /* Light gray color */
    width: 100%; /* Ensures it stretches across the container */
    margin: 20px 0; /* Space above and below the divider */
}


</style>



<div class="container mt-5">
    <div class="row">
        <!-- Column for Image Slider -->
        <div class="col-md-6">
            <!-- Image slider for product images -->
            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-interval="5000">
                <ol class="carousel-indicators">
                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <?= $this->Html->image('product-img/' . h($product->image1), ['alt' => 'Product Image', 'class' => 'd-block w-100']) ?>
                    </div>
                    <div class="carousel-item">
                        <?= $this->Html->image('product-img/' . h($product->image2), ['alt' => 'Product Image', 'class' => 'd-block w-100']) ?>
                    </div>
                    <div class="carousel-item">
                        <?= $this->Html->image('product-img/' . h($product->image3), ['alt' => 'Product Image', 'class' => 'd-block w-100']) ?>
                    </div>
                </div>
                <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
        <!-- Column for Product Details (Name, Price, Stock) -->
        <div class="col-md-6">
            <h3><?= h($product->name) ?></h3>
            <br><br>
            <p><strong>Price:</strong> <?= $this->Number->currency($product->price) ?></p>
            <p><strong>Availability:</strong>
                <?= $product->stock > 0 ? '<i class="fas fa-check" style="color: #63E6BE;"></i> In Stock' : '<i class="fas fa-times" style="color: #e23636;"></i> Out of Stock' ?>
            </p>
            <!-- Add to Cart button -->
            <form action="<?= $this->Url->build(['controller' => 'Carts', 'action' => 'add']) ?>" method="post">
                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                <button type="submit" class="btn btn-primary" <?= $product->stock > 0 ? '' : 'disabled' ?>>
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
            </form>
        </div>
    <!-- Separate Row for Product Description -->
    <br>
<div class="divider"></div> <!-- Light gray divider -->

<br>
    <div class="row mt-4">
        <div class="col-12">
            <div class="description">
                <h4><strong>Description:</strong></h4>
                <p><?= $this->Text->autoParagraph(h($product->description)); ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Divider - choose the method you prefer -->
<br>
<div class="divider"></div> <!-- Light gray divider -->

<br>

<section id="features-benefits" class="section" >
    <div class="container">
        <div class="row">
            <!-- Free Shipping Card -->
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-shipping-fast fa-3x"></i> <!-- FontAwesome icon -->
                        <h4 class="card-title">Free Shipping</h4>
                        <p class="card-text">Enjoy free shipping on all orders over $200.</p>
                    </div>
                </div>
            </div>

            <!-- 30-Day Returns Card -->
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-undo-alt fa-3x"></i> <!-- FontAwesome icon -->
                        <h4 class="card-title">30-Day Returns</h4>
                        <p class="card-text">Shop with confidence with our 30-day return policy. Shop risk-free.</p>
                    </div>
                </div>
            </div>

            <!-- Additional Benefit Card -->
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                    <i class="fas fa-shield-alt fa-3x"></i>
                        <h4 class="card-title">Quality Guarantee</h4>
                        <p class="card-text">All our products come with a quality guarantee to ensure your satisfaction.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br><br>
</section>

<hr>




<!-- Include Bootstrap and jQuery -->
<?= $this->Html->script('https://code.jquery.com/jquery-3.3.1.slim.min.js') ?>
<?= $this->Html->script('https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js') ?>
