<link href="https://cdn.jsdelivr.net/npm/nouislider/distribute/nouislider.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/nouislider/distribute/nouislider.min.js"></script>


<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css"> <!-- Assuming you are using Bootstrap -->
    <style>
        .product-card {
            margin-bottom: 30px;
        }
        .product-image {
            height: 200px;
            object-fit: cover;
        }
        .product-details {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 20px;
        }
        .product-name {
            margin-bottom: 10px;
        }
        .product-price {
            font-weight: bold;
            font-size: 18px;
            color: #333;
        }
        .view-options-btn {
            width: 100%;
        }
        .category .form-check-label {
    font-weight: bold;
    font-size: 16px;  /* Adjust size as needed */
}

.subcategories {
    margin-left: 20px;  /* Adjust indentation as needed */
}

.subcategories .form-check-label {
    font-size: 14px;  /* Slightly smaller than category labels, adjust as needed */
}

hr {
   
    border-color: #A9A9A9;  /* Customize color to fit the design */
}

#priceSlider {
    
    margin: 20px auto;
}

#minPriceDisplay, #maxPriceDisplay {
    font-weight: bold;
}




    </style>
</head>
<body>
    <header class="py-3 bg-image-full" style="background-image: url('https://source.unsplash.com/wfh8dDlNFOk/1600x900')">
        <div class="text-center my-5">
            <h1 class="text-white fs-3 fw-bolder">Craft Haven</h1>
            <p class="text-white-50 mb-0">Exquisite Handcrafted Jewelry and Home Decor</p>
        </div>
    </header>

    <br><br>
     <!-- Search and Sort Options -->
 <div class="row mb-4">
    <div class="col d-flex justify-content-end">
        <form action="" method="get" class="form-inline">
            <div class="form-group mr-2">
                <input type="text" name="keyword" class="form-control" placeholder="Search by keyword">
            </div>
            
            <button type="submit" class="btn" style="background-color: #cce581; border-color: #cce581; color: black;">Search</button>
        </form>
    </div>
</div>

    <div class="container-fluid"> 
        <div class="row">
           <!-- Sidebar for category filters -->
            <div class="col-md-3">
                
            <form>
                <h3>Categories</h3>
                    <?php foreach ($categories as $category): ?>
                    
                        <div class="form-check category">
                            <input class="form-check-input" type="checkbox" name="categories[]" value="<?= $category->id ?>">
                            <label class="form-check-label">
                                <?= h($category->name) ?>
                            </label>
                        </div>
                        <div class="subcategories">
                            <?php foreach ($category->subcategories as $subcategory): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="subcategories[]" value="<?= $subcategory->id ?>">
                                    <label class="form-check-label">
                                    <label class="form-check-label">
                    <?= h($subcategory->name) ?> (<?= $subcategory->product_count ?>)
                </label>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                            <hr>
                        </div>
                    <?php endforeach; ?>

                     <!-- Price Sorting Section -->
                     
        <div class="price-sorting">
            <h3>Price</h3>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="sort" id="lowToHigh" value="asc">
                <label class="form-check-label" for="lowToHigh">
                    Low to High
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="sort" id="highToLow" value="desc">
                <label class="form-check-label" for="highToLow">
                    High to Low
                </label>
            </div>
            <hr>

            <!-- price slider -->

            <label class="form-check-label">Select Price Range</label>
            <div id="priceSlider" class="slider"></div>
            <p>Price range: <span id="minPriceDisplay"></span> - <span id="maxPriceDisplay"></span></p>
            <input type="hidden" id="minPrice" name="minPrice">
            <input type="hidden" id="maxPrice" name="maxPrice">

        </div>
                    <button type="submit" class="btn btn-primary mt-3">Apply Filters</button>
                            </form>
            </div>

            <!-- Main content for products -->
            <div class="col-md-9">


                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
                    <?php foreach ($products as $product): ?>
                        <div class="col mb-4">
                            <div class="card product-card h-100">
                                <?= $this->Html->image('product-img/' . h($product->image1), [
                                    'alt' => h($product->name),
                                    'class' => 'card-img-top product-image',
                                ]) ?>
                                <div class="product-details text-center">
                                    <h5 class="fw-bolder product-name"><?= h($product->name) ?></h5>
                                    <span class="product-price">$<?= $this->Number->format($product->price) ?></span>
                                    <a class="btn btn-outline-dark mt-3 view-options-btn" href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $product->id]) ?>">View product</a>
                                    <form action="<?= $this->Url->build(['controller' => 'Carts', 'action' => 'add']) ?>" method="post" class="mt-3">
                                        <input type="hidden" name="product_id" value="<?= $product->id ?>">
                                        <button type="submit" class="btn btn-outline-primary" <?= $product->stock > 0 ? '' : 'disabled' ?>>
                                            <i class="fas fa-cart-plus"></i> Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>


    <script>
    var slider = document.getElementById('priceSlider');
    var minPriceDisplay = document.getElementById('minPriceDisplay');
    var maxPriceDisplay = document.getElementById('maxPriceDisplay');

    noUiSlider.create(slider, {
        start: [<?= $priceRange->min_price ?? 0 ?>, <?= $priceRange->max_price ?? 1000 ?>],
        connect: true,
        range: {
            'min': <?= $priceRange->min_price ?? 0 ?>,
            'max': <?= $priceRange->max_price ?? 1000 ?>
        },
        format: {
          to: function (value) {
            return value.toFixed(0); // not showing decimals
          },
          from: function (value) {
            return Number(value);
          }
        }
    });

    // Update hidden inputs and display texts for form submission
    slider.noUiSlider.on('update', function (values, handle) {
        var value = values[handle];
        if (handle) { // if handle is 1, it's the upper handle
            maxPriceDisplay.innerHTML = '$' + value;
            document.getElementById('maxPrice').value = value;
        } else { // if handle is 0, it's the lower handle
            minPriceDisplay.innerHTML = '$' + value;
            document.getElementById('minPrice').value = value;
        }
    });
</script>






