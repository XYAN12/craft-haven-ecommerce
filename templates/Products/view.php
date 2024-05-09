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
#features-benefits .row {
    display: flex;
    flex-wrap: wrap;
}

#features-benefits .card {
    display: flex;
    flex-direction: column;
    justify-content: space-between; /* Ensures that elements inside the card are spaced out evenly */
    height: 100%; /* Makes sure all cards are the same height */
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

.input-group {
  position: relative;
  display: flex;
  flex-wrap: wrap;
  align-items: stretch;
  width: 50%;
}

.add-to-cart-btn:hover {
    background-color: #28a745;
}

.add-to-cart-btn:disabled {
    color: #fff !important;
  background-color: #666C80 !important;
  border: 1px solid rgba(0,0,0,0.2) !important;
}

.add-to-cart-btn {

    width: 50%;

    background-color: #edf6d2;
    border: none;
    color: black;
    padding: 10px 20px;
    text-align: center;
    text-decoration: none;
    font-size: 16px;
    cursor: pointer;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    transition: background-color 0.3s ease;
}
.add-to-cart-btn {
    opacity: 1;

}

.input-group {
    width: 30%;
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
}

.input-group-append {
    margin-left: -1px;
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


            <!-- Add a check to display average rating and number of reviews if rating is greater than 0 -->
            <?php if ($reviewStats['average_rating'] > 0) : ?>
                <p><strong>Rating:</strong> <?= number_format($reviewStats['average_rating'], 1) ?>/5
                    (<strong>Reviews:</strong> <?= $reviewStats['total_reviews'] ?>)</p>
            <?php endif; ?>

            <br>

            <br>


            <?php
            // Check if the user is logged in
            $identity = $this->request->getAttribute('identity');
            if (!$identity) {
                // Display a message indicating that the user must be logged in
                echo '<div class="alert alert-warning mt-3" role="alert">';
                echo 'You must be logged in to review this product.';
                echo '</div>';
            } else {
                // User is logged in, display the review button
                echo $this->Html->link(__('Review Product'), ['controller' => 'ProductReviews', 'action' => 'review', $product->id], ['class' => 'btn btn-primary', 'role' => 'button']);
            }
            ?>

<p></p>
            <!-- select quantity -->

            <p>Quantity</p>
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <button class="btn btn-outline-secondary" type="button" id="button-minus">-</button>
                </div>
                <input type="text" class="form-control text-center" value="1" id="quantity" name="quantity">
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary" type="button" id="button-plus">+</button>
                </div>
            </div>


            <!-- add to cart button -->
            <?php
            $identity = $this->request->getAttribute('identity');
            if ($identity){
                if ($product->stock > 0) {
                    echo $this->Html->link(
                        '<i class="fas fa-shopping-cart"></i>     Add to Cart',
                        ['controller' => 'CartItems', 'action' => 'add', $identity->id, $product->id],
                        ['class' => 'btn btn-outline-primary add-to-cart-btn', 'role' => 'button', 'escape' => false, 'id' => 'add-to-cart-link']
                    );
                } else {
                    echo $this->Html->tag('button', '<i class="fas fa-shopping-cart"></i> Add to Cart', [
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
                        '<i class="fas fa-shopping-cart"></i> Add to Cart',
                        ['controller' => 'Users', 'action' => 'login'],
                        ['class' => 'btn btn-outline-primary add-to-cart-btn', 'role' => 'button', 'escape' => false]
                    );
                } else {
                    echo $this->Html->tag('button', '<i class="fas fa-shopping-cart"></i> Add to Cart', [
                        'class' => 'btn btn-outline-primary add-to-cart-btn',
                        'role' => 'button',
                        'disabled' => 'disabled',
                        'type' => 'button'
                    ]);

                }

            }

            ?>

<div class="payment-img">
    <br>
    <?= $this->Html->image('icon/payment.jpg', ['alt' => 'Payment Icon', 'class' => 'me-2', 'style' => 'max-width:100%; height:auto;']) ?>
</div>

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


