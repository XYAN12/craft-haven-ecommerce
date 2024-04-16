<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>

<?= $this->Html->css('aboutus') ?>

<link href="//netdna.bootstrapcdn.com/bootstrap/3.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//netdna.bootstrapcdn.com/bootstrap/3.0.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<!-- Include the above in your HEAD tag ---------->

<link href="//maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
<link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet'>

<div class="image-aboutus-banner" style="margin-top:70px">
   <div class="container">
    <div class="row">
        <div class="col-md-12">
         <h1 class="lg-text">About Us</h1>
         <p class="image-aboutus-para">Craft Haven is your gateway to the exquisite world of handcrafted jewelry and home décor, passionately created in Brooksdale and now available online.</p>
       </div>
    </div>
</div>
</div>

<div class="aboutus-secktion paddingTB60">
    <div class="container">
        <div class="row">
                	<div class="col-md-6">
                    	<h1 class="strong">Who we are and<br>what we do</h1>
                        <p class="lead">Handcrafted jewelry and home décor at <br>the world's premier destination. </p>
                    </div>
                    <div class="col-md-6">
                    	<p>
                            Founded by Sarah Thompson, Craft Haven has become a beloved staple in the Brooksdale community, celebrated for 
                            our unique, handmade creations that bring a touch of artistry to everyday life. Each piece we offer tells a story, crafted with 
                            care and imbued with tradition. 
                        </p>

                        <p>
                        As we transition to the digital realm, our goal remains steadfast: to connect more deeply with you by making
                             our products more accessible and enriching your shopping experience. Discover the passion and craftsmanship behind each of our pieces, and bring 
                             home not just a product, but a piece of our heart and heritage. Join us in keeping the spirit of traditional crafting alive and flourishing.

</p>
                    </div>
</div>
    </div>
</div>

		<div class="site-heading text-center">
						<h3>Our Team</h3>
                        <div class="border"></div>
						<p>
                            Meet the dedicated and skilled artisans of Craft Haven—our team is composed of passionate creators <br>
                            and craftspeople who pour their heart and soul into every piece of jewelry and home décor item, <br>
                            ensuring that each creation not only embodies the spirit of traditional craftsmanship <br>
                            but also brings a unique touch of beauty to your everyday life. </p>
                            <br><br>
						
					</div>


        <div class="site-heading text-center">
						<h3>Our Products</h3>
                        <div class="border"></div>
                        <div class="site-heading text-center">
    
    <div class="product-container">
        <div class="product">
        <?= $this->Html->image('jewellery.jpg', ['alt' => 'Exquisite Jewelry']); ?>

            <h5>Handcrafted Jewelry</h5>
        </div>
        <div class="product">
        <?= $this->Html->image('decor.jpg', ['alt' => 'Exquisite Jewelry']); ?>

            <h5>Home Décor</h5>
        </div>
    </div>
</div>



</div>

	
	    
	
	    
</div>

<div class="mt-5"></div>

