<style>
    /* General styles for each section for better separation */
    .section {
        padding: 40px 0; /* Increased padding for more space between sections */
        margin: 20px 0; /* Adds some margin for better separation */
    }

    /* Specific background color for the About Us section */
    #about {
        background-color: #edf6d2;
        color: #333; /* Ensures text is readable on the light background */
    }

    /* Ensure images in features are centered and look good */
    #features img {
        display: block;
        margin: 0 auto; /* Centers the image in its column */
        padding-bottom: 15px; /* Adds space below the image */
        width: 80%; /* Adjust the width as needed */
    }

    /* Custom button styling for the 'Learn More' button */
    .btn-outline-custom {
        background-color: transparent; /* Transparent background */
        border: 2px solid black; /* Black border */
        color: black; /* Black text color */
    }

    .btn-outline-custom:hover {
        background-color: black; /* Black background on hover */
        color: white; /* White text color on hover */
    }

    #features .col-md-4 {
        text-align: center; /* Centers the content of each product column */
    }
    #features h4 {
    color: black; /* Set text color to black */
    font-size: 18px; /* Adjust size if necessary */
    margin-top: 10px; /* Adds spacing between the image and the title */
}
#features h4 a {
    color: black; /* Override the default link color */
    text-decoration: none; /* Optional: removes underline from links */
}

#features h4 a:hover {
    color: grey; /* Optional: change color on hover for user feedback */
    text-decoration: underline; /* Optional: add underline on hover */
}
#features h2 {
    color: black; /* Sets the color of the 'Recent Products' heading to black */
    text-align: center; /* Optional: centers the heading if needed */
}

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


</style>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">


<div class="container">
<!-- Wide Image Slider -->
<div id="mainSlider" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
        <?= $this->Html->image('slider/5.jpg', [
            'class' => 'd-block w-100',
            'alt' => 'Slide 1'
        ]) ?>
           </div>
           <div class="carousel-item">
        <?= $this->Html->image('slider/1.jpg', [
            'class' => 'd-block w-100',
            'alt' => 'Slide 1'
        ]) ?>        </div>
        <div class="carousel-item">
        <?= $this->Html->image('slider/2.jpg', [
            'class' => 'd-block w-100',
            'alt' => 'Slide 1'
        ]) ?>        </div>
        <div class="carousel-item">
        <?= $this->Html->image('slider/3.jpg', [
            'class' => 'd-block w-100',
            'alt' => 'Slide 1'
        ]) ?>        </div>
        <div class="carousel-item">
        <?= $this->Html->image('slider/4.jpg', [
            'class' => 'd-block w-100',
            'alt' => 'Slide 1'
        ]) ?>        </div>
        
    </div>
    <a class="carousel-control-prev" href="#mainSlider" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#mainSlider" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
</div>
<br><br>


<!-- About Us Section with Custom Styled Button -->
<section id="about" class="section" style="background-color: #edf6d2;">
    <div class="container">
        <h2>About Us</h2>
        <p>Craft Haven is your gateway to the exquisite world of handcrafted jewelry and home decor, passionately created in Brooksdale and now available online.</p>
        <?= $this->Html->link(
            'Learn More',
            ['controller' => 'Products', 'action' => 'aboutus'],
            ['class' => 'btn btn-outline-custom', 'escape' => false]
        ) ?>
    </div>
</section>

<!-- Featured Products or Services with Center-Aligned Titles -->
<section id="features" class="section" >
    <div class="container">
        <h2>New Products</h2>
        <br>
        <div class="row">
            <?php foreach ($products as $product): ?>
            <div class="col-md-4 text-center">
                <?= $this->Html->image('product-img/' . h($product->image1), ['alt' => $product->name, 'class' => 'img-fluid']) ?>
                <h4>
                    <?= $this->Html->link(h($product->name), ['controller' => 'Products', 'action' => 'view', $product->id]) ?>
                </h4>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="features-benefits" class="section" >
    <div class="container">
    <h2 class="text-center text-black">Our Commitment to You</h2>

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
</section>
            </div>

<hr>





<!-- Include Bootstrap and jQuery -->
<?= $this->Html->script('https://code.jquery.com/jquery-3.3.1.slim.min.js') ?>
<?= $this->Html->script('https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js') ?>
