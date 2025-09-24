<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TSoftTech - Dashboard</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/media/image/fav.png">

    <!-- Main css -->
    <link rel="stylesheet" href="vendors/bundle.css" type="text/css">
    <!----------for- sweetalter -message------------------------>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Slick -->
    <link rel="stylesheet" href="vendors/slick/slick.css" type="text/css">
    <link rel="stylesheet" href="vendors/slick/slick-theme.css" type="text/css">

    <!-- Daterangepicker -->
    <link rel="stylesheet" href="vendors/datepicker/daterangepicker.css" type="text/css">

    <!-- DataTable -->
    <link rel="stylesheet" href="vendors/dataTable/datatables.min.css" type="text/css">

    <!-- App css -->
    <link rel="stylesheet" href="assets/css/app.min.css" type="text/css">

    <link href="https://cdn.jsdelivr.net/npm/ti-icons@0.1.2/css/themify-icons.min.css" rel="stylesheet">
    <!-- Style -->
    <link rel="stylesheet" href="vendors/select2/css/select2.min.css" type="text/css">
    <link rel="stylesheet" href="vendors/dropzone/dropzone.css" type="text/css">
    <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">

    <style>
    .mb--5{
        margin-bottom: 5px !important;
    }
    .pt-10{
        padding-top: 10px;
    }
    .padd-10{
        padding: 13px 20px !important;
    }
    .select2-container .select2-selection--single{
        height: 36px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered{
        line-height: 36px;
    }
</style>

</head>
<body>
<!-- Preloader -->
<div class="preloader">
    <div class="preloader-icon"></div>
</div>
<!-- ./ Preloader -->

<!-- Layout wrapper -->
<div class="layout-wrapper">

    <!-- Header -->
    <div class="header d-print-none">
        <div class="header-container">
            <div class="header-left">
                <div class="navigation-toggler">
                    <a href="#" data-action="navigation-toggler">
                        <i data-feather="menu"></i>
                    </a>
                </div>

                <div class="header-logo">
                    <a href="index.php">
                        <img class="logo" src="../assets/logon.png" alt="logo">
                    </a>
                </div>
            </div>

            <div class="header-body">
                <div class="header-body-left">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <h4>
                                <a href="index.php" class="nav-link" title="Actions" data-toggle="dropdown">
                              T-SoftTech
                                </a>
                            </h4>
                        </li>
                    </ul>
                </div>

                <div class="header-body-right">
                    <ul class="navbar-nav">
                    
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link" title="Fullscreen" data-toggle="fullscreen">
                                <i class="maximize" data-feather="maximize"></i>
                                <i class="minimize" data-feather="minimize"></i>
                            </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" title="User menu" data-toggle="dropdown">
                                <figure class="avatar avatar-sm">
                                    <img src="assets/admin.jpg" class="rounded-circle" alt="avatar">
                                </figure>
                                <span class="ml-2 d-sm-inline d-none">Admin</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-big">
                                <div class="text-center" style="padding:10px;" data-background-image="assets/media/image/image1.jpg">
                                    <figure class="avatar avatar-lg mb-3 border-0">
                                        
                                        <img src="assets/admin.jpg" class="rounded-circle" alt="image">
                                    </figure>
                                    <h5 class="mb-0">TSoftTech</h5>
                                </div>
                                <div class="list-group list-group-flush">
                                     <a href="<?php echo dirname('adminpro.php'); ?>/adminpro.php" class="list-group-item text-danger" >Admin Profile</a>
                                    <a href="<?php echo dirname('change_password.php'); ?>/change_password.php" class="list-group-item text-danger" >Change Password</a>
                                   <a href="<?php echo dirname('logout.php'); ?>/logout.php" class="list-group-item text-danger" >Sign Out!</a>

                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item header-toggler">
                    <a href="#" class="nav-link">
                        <i data-feather="arrow-down"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- ./ Header -->

    <!-- Content wrapper -->
    <div class="content-wrapper">