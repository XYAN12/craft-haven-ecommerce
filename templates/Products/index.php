<link href="https://cdn.jsdelivr.net/npm/nouislider/distribute/nouislider.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/nouislider/distribute/nouislider.min.js"></script>


<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css"> <!-- Assuming you are using Bootstrap -->
    <style>
           .category .form-check-label {
    font-weight: bold;
    font-size: 16px;  /* Adjust size as needed */
}

.subcategories {
    margin-left: 40px;  /* Adjust indentation as needed */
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

       .product-card {
    margin-bottom: 30px;
    transition: box-shadow 0.3s ease-in-out;
    cursor: pointer;
}

.product-card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.product-image {
    height: 200px;
    object-fit: cover;
    transition: opacity 0.3s ease-in-out;
}

.product-card {
    margin-bottom: 30px;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out, z-index 0.3s;
    cursor: pointer;
    position: relative; 
    z-index: 0; /* Default stacking order */
    overflow: hidden;
}

.product-card:hover {
    transform: scale(1.10); 
    z-index: 1; 
    box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
}

.product-card:hover .add-to-cart-btn {
    display: block; 
}

.product-details {
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between; 
    padding: 20px;
}

.product-image {
    transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
    height: 200px; 
    width: 100%; 
    object-fit: cover; 
}

.product-name, .product-price {
    display: block;
    margin: 0 auto;
}

.product-price {
    font-weight: bold;
    font-size: 18px;
    color: #333;
}



.add-to-cart-btn {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    width: 90%;
    display: none;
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



.align-price {
    min-height: 40px; /* Ensuring prices align horizontally */
}

.product-image {
    height: 200px;
    object-fit: cover;
    transition: opacity 0.3s ease-in-out;
}

.primary-image {
    position: relative;
}

.hover-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 200px;
    object-fit: cover;
    opacity: 0;  // Initially hidden
}

.product-card:hover .hover-image {
    opacity: 1;  // Show on hover
}

.product-card:hover .primary-image {
    opacity: 0;  // Hide on hover
}



/* Styling for disabled button */
.add-to-cart-btn:disabled {
    color: #fff !important;
  background-color: #666C80 !important;
  border: 1px solid rgba(0,0,0,0.2) !important;
}

.product-card:hover .add-to-cart-btn {
    opacity: 1; 
    
}

.add-to-cart-btn:hover {
    background-color: #28a745;  
}







    </style>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
    <header class="py-3 bg-image-full" style="background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80')">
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
                
            <form action="/team051-app_fit3047/products/index">
                <h3>Categories</h3>
                    <?php foreach ($categories as $category): ?>
                    
                        <div class="form-check category">
                            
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
            
            <!-- display no record -->
            <?php 
                if ($products->isEmpty()) {
                    echo '<div class="col mb-4">';
                    echo '<h2>No Products Found</h2>';
                    echo '<p>It seems we can\'t find what you\'re looking for. Perhaps searching can help or browse our categories!</p>';
                    echo '</div>';
                } 
            ?>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">
                   <!--  my content here ------------------>
                   <?= $this->element('productlist', ['products' => $products]) ?>
                </div>
            </div>
        </div>
    </div>


    <script>
    var slider = document.getElementById('priceSlider');
    var minPriceDisplay = document.getElementById('minPriceDisplay');
    var maxPriceDisplay = document.getElementById('maxPriceDisplay');

    noUiSlider.create(slider, {
        start: [<?= $priceRange->min_price ?? 0 ?>, <?= $priceRange->max_price ?? 2000 ?>],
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

    document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.querySelector('.product-image:nth-child(2)').style.opacity = 1;
    });
    card.addEventListener('mouseleave', function() {
        this.querySelector('.product-image:nth-child(2)').style.opacity = 0;
    });
});

</script>


<script>
/*$(document).ready(function() {
    $('form').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: this.action,
            type: this.method,
            data: $(this).serialize(),
            success: function(response) {
                // Assuming response contains the HTML of updated products
                $('.row-cols-1').html(response);
            }
        });
    });
});*/
</script>









