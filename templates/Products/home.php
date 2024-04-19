<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>The Big Picture - Start Bootstrap Template</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/decor.jpg">

    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet">
</head>
<body>


<!-- Page Content-->
<section style="margin-top: -90px; margin-bottom: 50px;"> <!-- Added margin-bottom here -->
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center"> <!-- Center aligning the content. -->
            <div class="col-lg-6">
                <h1 class="mt-5 text-center">Welcome to Craft Haven</h1> <!-- Center aligning the title -->
                <p class="text-center">Discover the allure of artisanal craftsmanship and timeless elegance with Craft Haven. Nestled within our virtual emporium, you'll find a curated collection of exquisite jewelry pieces and home decor meticulously crafted to captivate and inspire.</p> <!-- Center aligning the paragraph -->
            </div>
        </div>
    </div>
    <div class="product-container">
        <div class="product">
            <?= $this->Html->image('shinyjewelry.jpg', ['alt' => 'Exquisite Jewelry', 'style' => 'max-width: 100%; height: auto;']); ?>
        </div>
    </div>
</section>
<!-- Bootstrap core JS-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Core theme JS-->
<script src="js/scripts.js"></script>


<footer class="py-5 bg-dark">
    <div class="container"><p class="m-0 text-center text-white">Copyright &copy; Craft Haven 2024</p></div>
</footer>
</body>
</html>


