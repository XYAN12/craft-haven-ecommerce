<?= $this->Html->css('https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css') ?>

<?php
$this->loadHelper('Html');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>Craft Haven</title>
    <?= $this->Html->css('navigation') ?>
    <style>
        html,
        body {
            height: 100%;
            /* Ensures the minimum height is the full height of the viewport */
            margin: 0;
            /* Removes default margin */
        }

        body {
            display: flex;
            flex-direction: column;
            /* Stacks the content vertically */
            overflow: auto;
            /* Adds scrollbars if content overflows */
        }

        .main {
            flex: 1;
            /* Allows the main content area to grow and shrink as needed */
            margin-bottom: 250px;
            /* Adjust based on the footer's height */

        }

        footer {
            flex-shrink: 0;
            /* Prevents the footer from shrinking */
        }
    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">Craft Haven</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item">
                <?= $this->Html->link('Home', ['controller' => 'Products', 'action' => 'home'], ['class' => 'nav-link']) ?>
            </li>

            <li class="nav-item">
                <?= $this->Html->link('About Us', ['controller' => 'Products', 'action' => 'aboutus'], ['class' => 'nav-link']) ?>
            </li>

            <li class="nav-item">
                <?= $this->Html->link('All Products', ['controller' => 'Products', 'action' => 'index'], ['class' => 'nav-link']) ?>
            </li>

            <li class="nav-item">
                <?= $this->Html->link('Login', ['controller' => 'Customers', 'action' => 'login'], ['class' => 'nav-link']) ?>
            </li>
        </ul>

        <!-- Button for the cart -->
        <button class="btn btn-outline-dark ml-auto" type="submit">
            <i class="bi-cart-fill me-1"></i>
            <?= $this->Html->link('Cart', ['controller' => 'Carts', 'action' => 'index'], ['class' => 'text-decoration-none text-dark']) ?>
            <span class="badge bg-dark text-white ms-1 rounded-pill">0</span>
        </button>

    </div>
</nav>

<div class="main p-3">
    <div class="container pt-5">
        <?= $this->fetch('content') ?>
        <!-- This is where the content of your views will be rendered. -->
    </div>
</div>

<footer class="bg-body-tertiary text-center text-lg-start">
    <!-- Copyright -->
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
        © 2024 Copyright: Craft Haven
    </div>
    <!-- Copyright -->
</footer>

</body>

</html>

