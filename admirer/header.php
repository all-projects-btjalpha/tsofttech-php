<?php include("config.php");
ini_set('display_errors', 0);
ini_set('log_errors', 0);
error_reporting(E_ALL);
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')
    $url = "https://";
else
    $url = "http://";
// Append the host(domain name, ip) to the URL.   
$url .= $_SERVER['HTTP_HOST'];

// Append the requested resource location to the URL   
$url .= $_SERVER['REQUEST_URI'];

//$currentPage=explode('?',explode(BASE_URL,$url)[1])[0];
$currentPage = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);


if (isset($_SESSION['filter']['checked']['cat'])) {
    foreach ($_SESSION['filter']['checked']['cat'] as $key => $item) {
        if (false !== strrpos($item, 'p.subcat_id')) {

            unset($_SESSION['filter']['checked']['cat'][$key]);
            unset($_SESSION['filter']['checked']['class0']);
            unset($_SESSION['filter']['checked']['class1']);
            unset($_SESSION['filter']['checked']['class2']);
            unset($_SESSION['filter']['checked']['brand']);
            unset($_SESSION['filter']['max']);
            unset($_SESSION['filter']['min']);
            unset($_SESSION['classtype_id']);
        }
    }
    foreach ($_SESSION['filter']['checked']['cat'] as $key => $item) {
        if (false !== strrpos($item, 'p.cat_id')) {
            unset($_SESSION['filter']['checked']['cat'][$key]);
            unset($_SESSION['filter']['checked']['class0']);
            unset($_SESSION['filter']['checked']['class1']);
            unset($_SESSION['filter']['checked']['class2']);
            unset($_SESSION['filter']['checked']['brand']);
            unset($_SESSION['filter']['max']);
            unset($_SESSION['filter']['min']);
            unset($_SESSION['classtype_id']);
        }
    }
}

//Fetch Currency
$currency = $homePage->currency();

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>Admirer</title>
   
   <meta name="description" content="">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <!-- Place favicon.ico in the root directory -->
   <?php
    //Show Fav Icon
    $favIcon = $homePage->favIcon();
    ?>
    <link rel="icon" type="image/png" href="asset/image/favIcon/<?= $favIcon; ?>">
   <!-- CSS here -->
   <link rel="stylesheet" href="assets/css/preloader.css">
   <link rel="stylesheet" href="assets/css/bootstrap.min.css">
   <link rel="stylesheet" href="assets/css/meanmenu.css">
   <link rel="stylesheet" href="assets/css/animate.min.css">
   <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
   <link rel="stylesheet" href="assets/css/swiper-bundle.css">
   <link rel="stylesheet" href="assets/css/backToTop.css">
   <link rel="stylesheet" href="assets/css/magnific-popup.css">
   <link rel="stylesheet" href="assets/css/ui-range-slider.css">
   <link rel="stylesheet" href="assets/css/nice-select.css">
   <link rel="stylesheet" href="assets/css/fontAwesome5Pro.css">
   <link rel="stylesheet" href="assets/css/flaticon.css">
   <link rel="stylesheet" href="assets/css/default.css">
   <link rel="stylesheet" href="assets/css/style.css">

    
   <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
   <!-- Slick CSS from CDN -->
   <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
   <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

      <style>
         .highlighta{
            font-weight: 600;
            color: #e47caa !important;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.25);
            font-family:cursive;
          }
          .highlighta:hover {
            color: #ed217c !important;
          }
            #snackbar,
            #snackbar1,
            #snackbarDefault,
            #snackbarDefaultNew {
              visibility: hidden;
              min-width: 250px;
              margin-left: -125px;
              background-color: #333;
              border-radius: 24px;
              padding: 16px;
              position: fixed;
              z-index: 1;
              left: 50%;
              color: #fff;
              text-align: center;
            }
            #snackbar, #snackbar1 {
                bottom: 60px;
            }
            #snackbarDefault, #snackbarDefaultNew {
                bottom: 30px;
            }
          
      </style>
   
</head>


<body>

   <!-- header area start  -->
   <header class="header2" style="
    padding-bottom: 5px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
       <div id="header-sticky">
      <div class="header-top d-none d-md-block">
         <div class="container header-container">
            <div class="row align-items-center">
               <!-- <div class="col-xl-6 col-lg-6 col-md-6"> -->
                  <div class="header-top-link">
                     
                     <a href="mailto:<?= $homePage->contactInfo('email'); ?>"
                     ><i class="fa fa-envelope"></i>
                  &nbsp;<?= $homePage->contactInfo('email'); ?></a>
                     <a><i class="fa fa-phone" style="transform:rotate(90deg);"></i>
                  &nbsp;<?= $homePage->contactInfo('phone'); ?></a>
                     
                  </div>
               </div>
            <!-- </div> -->
         </div>
      </div>
      
      <div class="header-main header-main1">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-xl-12 col-lg-12">
                  <div class="header-main-content-wrapper">
                     <div class="header-main-left header-main-left-header1">
                        <div class="header-logo header1-logo">
                         <?php
                        //     //show logo
                        //     $logo = $homePage->logo();
                        // ?>
    <!--                       <a href="index.php" class="logo-bl"><img src="asset/image/logo/<?= $logo['logo'] ?>" -->
    <!--                             alt="logo-img" style="width:108px;-->
    <!--margin-left: 80px;-->
    <!--padding: 3px;-->
    <!--margin-top: -34px;"></a>-->
                            <a href="index.php" class="logo-bl">
                                <img src="assets/img/logo/logo.png" alt="logo-img">
                            </a>
                        </div>
                        <form action="#" class="filter-search-input header-search-2 d-none d-xl-inline-block">
                          <input type="text" placeholder="Search Products.....">
                          <button><i class="fal fa-search"></i></button>
                        </form>
                        
                     </div>
                     <div class="header-main-right header-main-right-header1">
                        <div class="action-list d-none d-xl-flex action-list-header2" >
                           <div class="action-item action-item-cart">
                              <a href="javascript:void(0)" class="view-cart-button">
                                 <i class="fal fa-shopping-bag"></i>
                                 <!--<span class="action-item-number">3</span></a>-->
                           </div>
                           <?php if (USER::isLoggedIn()) { ?>
                           <div class="user-btn">
                              <a href="dashboard.php">
                                 <div class="user-icon">
                                    <i class="flaticon-avatar" style="color: black;"></i>
                                 </div>
                              </a>
                           </div>
                           <?php } else { ?>
                           <div class="user-btn">
                              <a href="account.php">
                                 <div class="user-icon">
                                    <i class="flaticon-avatar" style="color: black;"></i>
                                 </div>
                              </a>
                           </div>
                           <?php } ?>
                           
                        </div>
                        <div class="menu-bar d-xl-none ml-20">
                           <a class="side-toggle" href="javascript:void(0)">
                              <div class="bar-icon">
                                 <span></span>
                                 <span></span>
                                 <span></span>
                              </div>
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      </div>
      <div class="header-bottom d-none d-lg-block" 
         <div class="container">
            <div class="header-bottom-inner">
                <div class="header-slogan">
                  <h1>Love Delivered, Perfectly.</h1>
               </div>
               
               <div class="main-menu main-menu2 d-none d-lg-block">
                           <nav id="mobile-menu" style="margin-left:-110px;">
                              <ul style="background: 0% 0% no-repeat padding-box padding-box rgb(247, 247, 247) !important; padding-left: 15px;
    padding-right: 15px;">
                                 
                                <?php
                                    $i = 0; 
                                    foreach ($homePage->menu() as $mainMenu) {
                                        $i++; 
                                        if ($mainMenu['subMenu'] == 0) {
                                    ?>
                                            <li>
                                                <a <?php if ($i === 4) { echo 'class="highlighta"'; } ?> href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&<?= $mainMenu['condition']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"> 
                                                    <?= $mainMenu['cat_name']; ?>
                                                </a>
                                            </li>
                                        <?php 
                                        } else { ?>
                                    <?php 
                                        }
                                    } 
                                    ?>

                                    
                              </ul>
                           </nav>
                        </div>
               
              <div class="animation-scooter">
                <span style="font-size:37px; font-family: emoji;">6</span> Hour Delivery
                <img src="assets/img/scooter.png" alt="Scooter" class="scooter">
              </div>
            </div>
         </div>
      </div>
      

   </header>
   <!-- header area end -->

   <!-- side toggle start -->
      <div class="fix">
         <div class="side-info">
            <div class="side-info-content">
               <div class="offset-widget offset-logo mb-20">
                  <div class="row align-items-center">
                     <div class="col-9">
                        <a href="index.php" class="logo-bl">
                           <img src="assets/img/logo/logo.png" alt="Logo" style="margin-top:0px;">
                        </a>
                     </div>
                     <div class="col-3 text-end"><button class="side-info-close"><i class="fal fa-times"></i></button>
                     </div>
                  </div>
               </div>
               <div class="mobile-menu d-lg-none fix"></div>
               <div style="display: flex; justify-content: center;">
                        <div class="action-list  d-xl-flex action-list-header2" >
                            
                           <div class="action-item action-item-cart">
                              <a href="javascript:void(0)" class="view-cart-button">
                                 <i class="fal fa-shopping-bag"></i>
                                 <!--<span class="action-item-number">3</span></a>-->
                           </div>
                           <?php if (USER::isLoggedIn()) { ?>
                           <div class="user-btn">
                              <a href="dashboard.php">
                                 <div class="user-icon">
                                    <i class="flaticon-avatar" style="color: black;"></i>
                                 </div>
                              </a>
                           </div>
                           <?php } else { ?>
                           <div class="user-btn">
                              <a href="account.php">
                                 <div class="user-icon">
                                    <i class="flaticon-avatar" style="color: black;"></i>
                                 </div>
                              </a>
                           </div>
                           <?php } ?>
                           
                        </div>
                     </div>
            </div>
         </div>
      </div>
      <div class="offcanvas-overlay"></div>
      <div class="offcanvas-overlay-white"></div>

      <div class="fix">
         <div class="sidebar-action sidebar-cart">
            <button class="close-sidebar">Close<i class="fal fa-times"></i></button>
            <h4 class="sidebar-action-title">Shopping Cart</h4>
            <div class="sidebar-action-list">
               <div class="sidebar-list-item">
                  <div class="product-image pos-rel">
                     <a href="shop-details.html" class=""><img src="assets/img/shirt/3/1.jpg" alt="img"></a>
                  </div>
                  <div class="product-desc">
                     <div class="product-name"><a href="shop-details.html">Felted Shirt for Man</a></div>
                     <div class="product-pricing">
                        <span class="item-number">1 &times;</span>
                        <span class="price-now">$24.00</span>
                     </div>
                     <button class="remove-item"><i class="fal fa-times"></i></button>
                  </div>
               </div>
               <div class="sidebar-list-item">
                  <div class="product-image pos-rel">
                     <a href="shop-details.html" class=""><img src="assets/img/pant/1/4.jpg" alt="img"></a>
                  </div>
                  <div class="product-desc">
                     <div class="product-name"><a href="shop-details.html">Denim Jeans Pant</a></div>
                     <div class="product-pricing">
                        <span class="item-number">1 &times;</span>
                        <span class="price-now">$12.00</span>
                     </div>
                     <button class="remove-item"><i class="fal fa-times"></i></button>
                  </div>
               </div>
               <div class="sidebar-list-item">
                  <div class="product-image pos-rel">
                     <a href="shop-details.html" class=""><img src="assets/img/jacket/2/2.jpg" alt="img"></a>
                  </div>
                  <div class="product-desc">
                     <div class="product-name"><a href="shop-details.html">Denim Official Jacket</a></div>
                     <div class="product-pricing">
                        <span class="item-number">1 &times;</span>
                        <span class="price-now">$42.00</span>
                     </div>
                     <button class="remove-item"><i class="fal fa-times"></i></button>
                  </div>
               </div>

            </div>
            <div class="product-price-total">
               <span>Subtotal :</span>
               <span class="subtotal-price">$78.00</span>
            </div>
            <div class="sidebar-action-btn">
               <a href="cart.php" class="fill-btn">View cart</a>
               <a href="checkout.php" class="border-btn">Checkout</a>
            </div>
         </div>
      </div>
      <div class="fix">
         <div class="sidebar-action sidebar-wishlist">
            <button class="close-sidebar">Close<i class="fal fa-times"></i></button>
            <h4 class="sidebar-action-title">Wishlist</h4>
            <div class="sidebar-action-list">
               <div class="sidebar-list-item">
                  <div class="product-image pos-rel">
                     <a href="shop-details.html" class=""><img src="assets/img/shirt/1/1.jpg" alt="img"></a>
                  </div>
                  <div class="product-desc">
                     <div class="product-name"><a href="shop-details.html">Women's Faux-Trim Shirt</a></div>
                     <div class="product-pricing">
                        <span class="price-now">$20.00</span>
                     </div>
                     <button class="remove-item"><i class="fal fa-times"></i></button>
                  </div>
               </div>
               <div class="sidebar-list-item">
                  <div class="product-image pos-rel">
                     <a href="shop-details.html" class=""><img src="assets/img/pant/1/1.jpg" alt="img"></a>
                  </div>
                  <div class="product-desc">
                     <div class="product-name"><a href="shop-details.html">Skinny Jeans Pant</a></div>
                     <div class="product-pricing">
                        <span class="price-now">$24.00</span>
                     </div>
                     <button class="remove-item"><i class="fal fa-times"></i></button>
                  </div>
               </div>

            </div>
            <div class="product-price-total">
               <span>Subtotal :</span>
               <span class="subtotal-price">$44.00</span>
            </div>
            <div class="sidebar-action-btn">
               <a href="cart.php" class="fill-btn">View cart</a>
               <a href="checkout.php" class="border-btn">Checkout</a>
            </div>
         </div>
      </div>
      <!-- side toggle end -->

