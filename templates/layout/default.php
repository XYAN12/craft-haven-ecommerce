<?= $this->Html->css('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', ['integrity' => 'sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH', 'crossorigin' => 'anonymous']) ?>
<style>
.my-class {
    /* Sets the width of the div to 80% of its parent's width */
    margin: 0 auto;
    /* Centers the div horizontally within its parent */
    /* Optional: sets a maximum width to ensure the div does not become too wide on larger screens */
    max-width: 1200px;
    /* Adjust this value based on your design preferences */
}

</style>



<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'Craft Haven';
?>
<!DOCTYPE html>
<html>

<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= $this->Html->css('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', ['integrity' => 'sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH', 'crossorigin' => 'anonymous']) ?>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>

    <!--
    <?= $this->Html->meta('icon') ?>
-->

    <?= $this->Html->meta(['link' => '/img/icon/icon.jpg', 'type' => 'image/jpeg', 'rel' => 'icon']) ?>


    <?= $this->Html->css('navbar') ?>
    <?= $this->Html->css('sb-admin-2.css') ?>









    <?= $this->fetch('script') ?>




    <!--
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>

    

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/2.0.5/css/dataTables.bootstrap4.css" rel="stylesheet" />

-->

</head>

<body>

    <header>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <?= $this->Html->image('icon/logo.jpg', ['alt' => 'Craft Haven Icon', 'class' => 'me-2', 'style' => 'height:60px;']) ?>



                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                    aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Craft Haven</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-center flex-grow-1 pe-3">
                            <li class="nav-item">
                                <?= $this->Html->link(
            'Home',
            ['controller' => 'Products', 'action' => 'home', 'home'],
            [
                'class' => 'nav-link mx-lg-2' . ($this->request->getParam('controller') === 'Products' && $this->request->getParam('action') === 'home' ? ' active' : ''),
                'aria-current' => ($this->request->getParam('controller') === 'Products' && $this->request->getParam('action') === 'index' ? 'page' : null)
            ]
        ) ?>
                            </li>
                            <li class="nav-item">
                                <?= $this->Html->link(
            'All Products',
            ['controller' => 'Products', 'action' => 'index', 'index'],
            [
                'class' => 'nav-link mx-lg-2' . ($this->request->getParam('controller') === 'Products' && $this->request->getParam('action') === 'index' ? ' active' : '')
            ]
        ) ?>
                            </li>
                            <li class="nav-item">
                                <?= $this->Html->link(
            'About Us',
            ['controller' => 'Products', 'action' => 'aboutus', 'about'],
            [
                'class' => 'nav-link mx-lg-2' . ($this->request->getParam('controller') === 'Products' && $this->request->getParam('action') === 'aboutus' ? ' active' : '')
            ]
        ) ?>
                            </li>
                            <li class="nav-item">
                                <?= $this->Html->link(
            'Contact Us',
            ['controller' => 'Products', 'action' => 'contactus', 'about'],
            [
                'class' => 'nav-link mx-lg-2' . ($this->request->getParam('controller') === 'Products' && $this->request->getParam('action') === 'contactus' ? ' active' : '')
            ]
        ) ?>
                            </li>
                        </ul>


                    </div>
                </div>



                <ul class="navbar-nav">
                    <?php
                $identity = $this->request->getAttribute('identity');
                if ($identity && $identity->role != 'admin') {
                    echo '<ul class="navbar-nav ms-auto">';
                    echo '<div class="d-flex align-items-center">';
                    // user is customer
                    echo '<li class="nav-item dropdown">';
                echo $this->Html->link(
                    h($identity->first_name) . ' ' . h($identity->last_name) . ' <i class="bi bi-chevron-down"></i>', // HTML icon
                    '#',
                    [
                        'id' => 'dropdownMenuLink', // Adding an ID for the link
                        'class' => 'nav-link dropdown-toggle',
                        'data-bs-toggle' => 'dropdown',
                        'aria-expanded' => 'false',
                        'escape' => false  // Allow HTML inside link text
                    ]
                );
                echo '<ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">'; // Connect the dropdown menu with the toggle link using aria-labelledby
                echo '<li>' . $this->Html->link('Update Profile', ['controller' => 'Users', 'action' => 'editprofile', $identity->id], ['class' => 'dropdown-item']) . '</li>';
                echo '<li>' . $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'dropdown-item']) . '</li>';
                echo '</ul>';
                echo '</li>';

                // cart button
                // cart button
                echo '<li class="nav-item" style="margin-left: 10px;">';
                echo $this->Html->link(
                '<button class="btn btn-outline-dark" type="button">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge bg-dark text-white ms-1 rounded-pill">' . $totalQuantity . '</span>
                </button>',
                ['controller' => 'Carts', 'action' => 'view', $identity->id],
                ['escape' => false, 'class' => 'btn-link'] // Add any additional classes you need for styling
                );
                echo '</li>';
                echo '</div>';
                echo '</ul>';
                } else if($identity && $identity->role == 'admin'){
                    // user is admin
                    echo '<li class="nav-item dropdown">';
                    echo $this->Html->link(
                        h($identity->first_name) . ' ' . h($identity->last_name) . ' <i class="bi bi-chevron-down"></i>', // HTML icon
                        '#',
                        [
                            'id' => 'dropdownMenuLink', // Adding an ID for the link
                            'class' => 'nav-link dropdown-toggle',
                            'data-bs-toggle' => 'dropdown',
                            'aria-expanded' => 'false',
                            'escape' => false  // Allow HTML inside link text
                        ]
                    );
                    echo '<ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">'; // Connect the dropdown menu with the toggle link using aria-labelledby
                    echo '<li>' . $this->Html->link('Admin Dashboard', ['controller' => 'Products', 'action' => 'alldata'], ['class' => 'dropdown-item']) . '</li>';
                    echo '<li>' . $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'dropdown-item']) . '</li>';
                    echo '</ul>';
                    echo '</li>';
                    
                }
                else {
                    echo '<ul class="navbar-nav ms-auto">';
                    echo '<div class="d-flex align-items-center">';
                    // Login button remains as is
                    echo '<li class="nav-item">';
                    echo $this->Html->link(
                        'Login',
                        ['controller' => 'Users', 'action' => 'login'],
                        ['class' => 'login-button']
                    );
                    echo '</li>';

                    // // cart button
                    // echo '<li class="nav-item" style="margin-left: 10px;">';
                    // echo $this->Html->link(
                    // '<button class="btn btn-outline-dark" type="button">
                    //     <i class="fas fa-shopping-cart"></i>
                    //     <span class="badge bg-dark text-white ms-1 rounded-pill">0</span>
                    // </button>',
                    // ['controller' => 'Carts', 'action' => 'index'],
                    // ['escape' => false, 'class' => 'btn-link'] // Add any additional classes you need for styling
                    // );
                    // echo '</li>';
                    // echo '</div>';
                    // echo '</ul>';

                }
            ?>




                </ul>

                <button class="navbar-toggler pe-0" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

            </div>
        </nav>
        <!-- End Navbar -->




    </header>


    <main class="main">
        <div class="my-class">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>

    </div>


    <!-- Footer -->

    <!--
     <footer class="sticky-footer bg-green">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Craft Haven 2024</span>
                    </div>
                </div>
            </footer>

-->
    <!-- End of Footer -->



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous">
    </script>
    <!-- Inline JavaScript -->
    <script>
    const hamBurger = document.querySelector(".toggle-btn");

    hamBurger.addEventListener("click", function() {
        document.querySelector("#sidebar").classList.toggle("expand");
    });
    </script>

    <script>
    new DataTable('#example');
    </script>

    </div>

    <!-- Footer -->
    <footer class="sticky-footer bg-green">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>Copyright &copy; Craft Haven 2024</span>
            </div>
        </div>
    </footer>
    <!-- End of Footer -->

</body>




<?= $this->Html->script('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', [
    'integrity' => 'sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz',
    'crossorigin' => 'anonymous',
    'block' => true // This ensures script is placed in a block that can be output in the scripts block at the end of the layout
]) ?>

<?= $this->fetch('script') ?>
<!-- Ensure this line is at the end of your body tag -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    var dropdown = document.getElementById('dropdownMenuLink');
    dropdown.addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the default anchor click behavior
        var bsDropdown = new bootstrap.Dropdown(this); // Initialize the Bootstrap dropdown
        bsDropdown.toggle(); // Toggle the dropdown
    });
});
</script>

<script>
function updateCartQuantity() {
    fetch('/path/to/cart_quantity_endpoint/' + userId)
        .then(response => response.json())
        .then(data => {
            document.querySelector('.cart-quantity').textContent = data.totalQuantity;
        });
}
</script>



</body>

</html>