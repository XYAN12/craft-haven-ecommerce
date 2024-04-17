<?= $this->Html->css('https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css') ?>

<?= $this->Html->css('https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css') ?>
<?= $this->Html->css('https://cdn.datatables.net/2.0.3/css/dataTables.bootstrap4.css') ?>

<?= $this->Html->script('https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js') ?>

<?= $this->Html->script('https://code.jquery.com/jquery-3.7.1.js') ?>
<?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js') ?>
<?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js') ?>
<?= $this->Html->script('https://cdn.datatables.net/2.0.3/js/dataTables.js') ?>
<?= $this->Html->script('https://cdn.datatables.net/2.0.3/js/dataTables.bootstrap4.js') ?>

<?php

$this->loadHelper('Html');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Haven Craft Admin Panel</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <?= $this->Html->css('admin') ?>
    
</head>

<body>
    <div class="wrapper">
        <aside id="sidebar">
            <div class="d-flex">
                <button class="toggle-btn" type="button">
                    <i class="lni lni-grid-alt"></i>
                </button>
                <div class="sidebar-logo">
                    <?= $this->Html->link('Craft Haven', ['controller' => 'Products', 'action' => 'home'], ['class' => 'sidebar-link', 'style' => 'font-size: 22px;']) ?>
                </div>
            </div>
            <ul class="sidebar-nav">

            <!--
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-user"></i>
                        <span>dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-agenda"></i>
                        <span>Products</span>
                    </a>
                </li>

-->
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#auth" aria-expanded="false" aria-controls="auth">
                        <i class="lni lni-agenda"></i>
                        <span>Products</span>
                    </a>
                    <ul id="auth" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                            <?= $this->Html->link('View All Products', ['controller' => 'Products', 'action' => 'alldata'], ['class' => 'sidebar-link']) ?>
                        </li>
                    <li class="sidebar-item">
                            <?= $this->Html->link('Add New Product', ['controller' => 'Products', 'action' => 'add'], ['class' => 'sidebar-link']) ?>
                        </li>
                        
                        <li class="sidebar-item">
                        <?= $this->Html->link('Update Products', ['controller' => 'Products', 'action' => 'updates'], ['class' => 'sidebar-link']) ?>
                        </li>
                        <li class="sidebar-item">
                        <?= $this->Html->link('Delete Product', ['controller' => 'Products', 'action' => 'deletepage'], ['class' => 'sidebar-link']) ?>
                        </li>
                    </ul>
                </li>


                <li class="sidebar-item">
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#orders" aria-expanded="false" aria-controls="orders">
                        <i class="lni lni-layout"></i>
                        <span>Orders</span>
                    </a>
                    <ul id="orders" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                        <?= $this->Html->link('View All Orders', ['controller' => 'Orders', 'action' => 'alldata'], ['class' => 'sidebar-link']) ?>


                        </li>
                        <li class="sidebar-item">
                        <?= $this->Html->link('Update Orders', ['controller' => 'Orders', 'action' => 'updates'], ['class' => 'sidebar-link']) ?>
                        </li>
                        <li class="sidebar-item">
                        <?= $this->Html->link('Delete Order', ['controller' => 'Orders', 'action' => 'deletepage'], ['class' => 'sidebar-link']) ?>
                        </li>
                    </ul>
                </li>


                <li class="sidebar-item">
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#customers" aria-expanded="false" aria-controls="customers">
                        <i class="lni lni-user"></i>
                        <span>Customers</span>
                    </a>
                    <ul id="customers" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                        <?= $this->Html->link('View All Customers', ['controller' => 'Customers', 'action' => 'alldata'], ['class' => 'sidebar-link']) ?>
                        </li>
                        <li class="sidebar-item">
                        <?= $this->Html->link('Update Customers', ['controller' => 'Customers', 'action' => 'updates'], ['class' => 'sidebar-link']) ?>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#Admin" aria-expanded="false" aria-controls="Admin">
                        <i class="lni lni-cog"></i>
                        <span>Admin Settings</span>
                    </a>
                    <ul id="Admin" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                        <?= $this->Html->link('View All Admins', ['controller' => 'Administrations', 'action' => 'index'], ['class' => 'sidebar-link']) ?>
                        </li>
                        <li class="sidebar-item">
                        <?= $this->Html->link('Add New Admin', ['controller' => 'Administrations', 'action' => 'add'], ['class' => 'sidebar-link']) ?>
                        </li>
                        <li class="sidebar-item">
                        <?= $this->Html->link('Update Admins', ['controller' => 'Administrations', 'action' => 'updates'], ['class' => 'sidebar-link']) ?>
                        </li>
                        <li class="sidebar-item">
                        <?= $this->Html->link('Delete Admins', ['controller' => 'Administrations', 'action' => 'deletepage'], ['class' => 'sidebar-link']) ?>
                        </li>
                    </ul>
                </li>


<!--
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-popup"></i>
                        <span>Notification</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-cog"></i>
                        <span>Setting</span>
                    </a>
                </li>

-->
            </ul>
            <div class="sidebar-footer">
                <a class="sidebar-link">
                    <?= $this->Html->link(
                        '<i class="lni lni-exit"></i><span>Logout</span>',
                        ['controller' => 'Administrations', 'action' => 'login'],
                        ['escape' => false, 'class' => 'sidebar-link']
                    ) ?>
                </a>
            </div>
        </aside>
        <div class="main p-3">
            <div class="container pt-5">
                <?= $this->fetch('content') ?>  <!-- This is where the content of your views will be rendered -->
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>
    <!-- Inline JavaScript -->
    <script>
        const hamBurger = document.querySelector(".toggle-btn");

        hamBurger.addEventListener("click", function () {
            document.querySelector("#sidebar").classList.toggle("expand");
        });
    </script>

    <script>new DataTable('#example');</script>
</body>

</html>