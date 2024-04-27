<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <!-- Include necessary CSS and JS files -->
    <style>
        .product-card {
            margin-bottom: 30px; /* Adjust vertical spacing between products */
        }
        .product-image {
            height: 200px; /* Set a fixed height for product images */
            object-fit: cover; /* Ensure images maintain aspect ratio */
        }
        .product-details {
            height: 100%; /* Make product details container fill the card height */
            display: flex; /* Use flexbox for vertical centering */
            flex-direction: column; /* Align items vertically */
            justify-content: center; /* Center items vertically */
            padding: 20px; /* Add padding for better spacing */
        }
        .product-name {
            margin-bottom: 10px; /* Add margin below product name */
        }
        .product-price {
            font-weight: bold; /* Make price bold for emphasis */
            font-size: 18px; /* Increase font size for better visibility */
            color: #333; /* Set color for better contrast */
        }
        .view-options-btn {
            width: 100%; /* Make button fill its container */
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="py-3 bg-image-full" style="background-image: url('https://source.unsplash.com/wfh8dDlNFOk/1600x900')">
    <div class="text-center my-5">
        <h1 class="text-white fs-3 fw-bolder">Craft Haven</h1>
        <p class="text-white-50 mb-0">Exquisite Handcrafted Jewelry and Home Decor</p>
    </div>
</header>

<section class="py-5">
    <div class="container">
        <!-- Search and Sort Options -->
        <div class="row mb-4">
            <div class="col">
                <form action="" method="get" class="form-inline">
                    <div class="form-group mr-2">
                        <input type="text" name="keyword" class="form-control" placeholder="Search by keyword">
                    </div>
                    <div class="form-group mr-2">
                        <select name="sort" class="form-control">
                            <option value="">Sort by price</option>
                            <option value="asc">Low to High</option>
                            <option value="desc">High to Low</option>
                        </select>
                    </div>
                    <button type="submit" class="btn" style="background-color: #cce581; border-color: #cce581; color: black;">Search & Sort</button>
                </form>
            </div>
        </div>
        <!-- End of Search and Sort Options. -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
            <?php foreach ($products as $product): ?>
                <div class="col mb-4">
                    <div class="card product-card h-100">
                        <!-- Product image-->
                        <?= $this->Html->image('product-img/' . h($product->image1), [
                            'alt' => h($product->name),
                            'class' => 'card-img-top product-image',

                        ]) ?>
                        <!-- Product details -->
                        <div class="product-details">
                            <div class="text-center">
                                <!-- Product name-->
                                <h5 class="fw-bolder product-name"><?= h($product->name) ?></h5>
                                <!-- Product price.-->
                                <span class="product-price">$<?= $this->Number->format($product->price) ?></span>
                                <!-- View options button-->
                                <a class="btn btn-outline-dark mt-3 view-options-btn" href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $product->id]) ?>">View product</a>
                                <!-- Add to Cart button -->
                                <form action="<?= $this->Url->build(['controller' => 'Carts', 'action' => 'add']) ?>" method="post" class="mt-3">
                                    <input type="hidden" name="product_id" value="<?= $product->id ?>">
                                    <button type="submit" class="btn btn-outline-primary" <?= $product->stock > 0 ? '' : 'disabled' ?>>
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>



</body>
</html>


