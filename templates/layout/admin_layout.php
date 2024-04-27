<?= $this->Html->script('https://code.jquery.com/jquery-3.7.1.js') ?>
<?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js') ?>
<?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js') ?>
<?= $this->Html->script('https://cdn.datatables.net/2.0.3/js/dataTables.js') ?>
<?= $this->Html->script('https://cdn.datatables.net/2.0.3/js/dataTables.bootstrap4.js') ?>


<!DOCTYPE html>
<html lang="en">

<head>

    <?= $this->Html->charset() ?>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>
        Craft Haven Admin Panel
    </title>
    <?= $this->Html->meta(['link' => '/img/icon/icon.jpg', 'type' => 'image/jpeg', 'rel' => 'icon']) ?>


    <!-- Custom fonts for this template-->
    <?= $this->Html->css('/vendor/fontawesome-free/css/all.min.css') ?>
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    
  
    <?= $this->Html->css('sb-admin-2.min.css') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <?= $this->Html->css('dataTables.bootstrap4.min.css') ?>


</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <?= $this->Html->link(
                '<div class="sidebar-brand-icon">
                <img src="' . $this->Url->image('icon/icon.jpg') . '" alt="Craft Haven Logo" style="width: 30px; height: 30px;">
                </div>
                <div class="sidebar-brand-text mx-3">Craft Haven</div>', // Replace this with your logo or brand mark if you have one
                ['controller' => 'Products', 'action' => 'home'],
                ['escape' => false, 'class' => 'sidebar-brand d-flex align-items-center justify-content-center']
            ) ?>
            
            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->

            <!--
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-fw fa-tachometer-alt']) . ' ' .
                    $this->Html->tag('span', 'Dashboard'),
                    ['controller' => 'Users', 'action' => 'dashboard'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>
                -->

            <!-- Divider -->
            <hr class="sidebar-divider">

            

            <!-- Heading -->
            <div class="sidebar-heading">
            Manage Products
            </div>

            <!-- Nav Item - view all products -->
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-fw fa-table']) . ' ' .
                    $this->Html->tag('span', 'View All Products'),
                    ['controller' => 'Products', 'action' => 'alldata'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>

            
                <!-- Nav Item - view all products -->
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-pencil-alt']) . ' ' .
                    $this->Html->tag('span', 'Add New Products'),
                    ['controller' => 'Products', 'action' => 'add'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>

             <!-- Divider -->
             <hr class="sidebar-divider d-none d-md-block">

            <!-- Heading -->
            <div class="sidebar-heading">
            Manage Categories
            </div>

            <!-- Nav Item - view all categories -->
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-fw fa-table']) . ' ' .
                    $this->Html->tag('span', 'View All Categories'),
                    ['controller' => 'Categories', 'action' => 'index'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>

            <!-- Nav Item - add newcategories -->
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-pencil-alt']) . ' ' .
                    $this->Html->tag('span', 'Add New Category'),
                    ['controller' => 'Categories', 'action' => 'add'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>

            <!-- Nav Item - view all categories -->
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-fw fa-table']) . ' ' .
                    $this->Html->tag('span', 'View All Subcategories'),
                    ['controller' => 'Subcategories', 'action' => 'index'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>

            <!-- Nav Item - add new Subcategories -->
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-pencil-alt']) . ' ' .
                    $this->Html->tag('span', 'Add New Subcategory'),
                    ['controller' => 'Subcategories', 'action' => 'add'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>


           

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">
            
            
            
            <!-- Heading -->
            <div class="sidebar-heading">
            Manage Admins
            </div>

            <!-- Nav Item - view all admin -->
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-users-cog']) . ' ' .
                    $this->Html->tag('span', 'View All Admin Account'),
                    ['controller' => 'Users', 'action' => 'alladmin'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>

            
                <!-- Nav Item - add new admin -->
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-pencil-alt']) . ' ' .
                    $this->Html->tag('span', 'Add New Admin'),
                    ['controller' => 'Users', 'action' => 'registeradmin'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>

           


            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Heading -->
            <div class="sidebar-heading">
            Manage Customers
            </div>

            <!-- Nav Item - view all products -->
            <li class="nav-item">
                <?= $this->Html->link(
                    $this->Html->tag('i', '', ['class' => 'fas fa-users']) . ' ' .
                    $this->Html->tag('span', 'View All Customers'),
                    ['controller' => 'Users', 'action' => 'allcustomers'],
                    ['class' => 'nav-link', 'escape' => false]
                ) ?>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-light-green topbar mb-4 static-top shadow">

                <h3>Craft Haven Admin Panel</h3>

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        


                        <!-- Nav Item - User Information -->
                        <li class="nav-item">
                            <div class="nav-link">
                                
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?= h($_SESSION['Auth']->first_name) ?> <?= h($_SESSION['Auth']->last_name) ?>
                                </span>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>


                        <li class="nav-item">
                            <div class="nav-link">
                                
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                <?= $this->Html->link(
                                    $this->Html->tag('i', '', ['class' => 'fas fa-sign-out-alt']) . ' Logout',
                                    ['controller' => 'Users', 'action' => 'logout'],
                                    ['escape' => false, 'class' => 'logout-link']  // Ensure HTML within the link is not escaped
                                ) ?>
                            </span>
                            </div>
                        </li>

                        

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <div class="container-fluid">
                    
                        <?= $this->Flash->render() ?>
                        <?= $this->fetch('content') ?>
                    
                </div>

            <!-- Footer 
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2021</span>
                    </div>
                </div>
            </footer>
             End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

   

    

    <!-- Bootstrap core JavaScript-->
    
    <?= $this->Html->script('jquery.min') ?>

    <?= $this->Html->script('bootstrap.bundle.min') ?>
    <?= $this->Html->script('jquery.easing.min') ?>
    <?= $this->Html->script('sb-admin-2.min') ?>


    <?= $this->Html->script('jquery.dataTables.min') ?>
    <?= $this->Html->script('dataTables.bootstrap4.min') ?>
    <?= $this->Html->script('datatables-demo') ?>



 

     

</body>


</html>