<?php
// error_reporting(0);

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


include("config/connection.php");
include('includes/header.php');
date_default_timezone_set("Asia/kolkata");
?>
<style type="text/css">
  h4,
  .h4 {
    font-size: 15px;
  }

  .miniStats--num {
    margin-top: 2px;
    font-size: 26px;
    line-height: 26px;
    font-weight: 600;
  }
</style>
<!-- Main Container Start -->
<main class="main--container">
  <!-- Page Header Start -->
  <!-- Page Header Start -->
  <section class="page--header">
    <div class="container-fluid">
        <div class="row">
          <div class="col-lg-2">
            <!-- Page Title Start -->
            <h2 class="page--title h5">Dashboard</h2>
            <!-- Page Title End -->

            <!-- <ul class="breadcrumb">
              <li class="breadcrumb-item active"><span>Dashboard</span></li>
            </ul> -->

          </div>
        </div>
    </div>
  </section>
  <!-- Page Header End -->


  <section class="main--content" id="main-content">
    <div class="row">

      <div class="col-md-3">
        <div class="panel">
          <div class="miniStats--panel">
            <a href="view.php">
              <div class="miniStats--header bg-darker">
                <p class="miniStats--label text-white bg-danger">
                  <i class="fa fa-pie-chart"></i>
                  <span>Category</span>
                </p>
              </div>
            </a>
            <div class="miniStats--body">
              <i class="miniStats--icon fas fa-rocket text-danger"></i>
              <a href="view.php">
                <p class="miniStats--caption text-success" style="margin-top: -24px;">Total</p>
                <h3 class="miniStats--title h4">Category</h3>
              </a>
              <?php
                $cat_count_query = mysqli_query($conn, "SELECT COUNT(id) as total_count FROM `category` WHERE `trash`='No'");

                if ($cat_count_query) {
                    $result_cat = mysqli_fetch_assoc($cat_count_query);
                    $total_count_cat = $result_cat['total_count'];
                } else {
                    $total_count_cat = 0; 
                }
                ?>
                <p class="miniStats--num text-danger"><?php echo $total_count_cat; ?></p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="panel">
          <div class="miniStats--panel">
            <a href="view-all-products.php">
              <div class="miniStats--header bg-darker">
                <p class="miniStats--label text-white bg-danger">
                  <i class="fa fa-cubes"></i>
                  <span>Product</span>
                </p>
              </div>
            </a>
            <div class="miniStats--body">
              <i class="miniStats--icon fas fa-rocket text-danger"></i>
              <a href="view-all-products.php">
                <p class="miniStats--caption text-success" style="margin-top: -24px;">Total</p>
                <h3 class="miniStats--title h4">Product</h3>
              </a>
              <?php
                $product_count_query = mysqli_query($conn, "SELECT COUNT(id) as total_count FROM `products` WHERE `trash`='No'");

                if ($product_count_query) {
                    $product_result = mysqli_fetch_assoc($product_count_query);
                    $product_total_count = $product_result['total_count'];
                } else {
                    $product_total_count = 0; 
                }
                ?>
                <p class="miniStats--num text-danger"><?php echo $product_total_count; ?></p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="panel">
          <div class="miniStats--panel">
            <a href="view-order.php">
              <div class="miniStats--header bg-darker">
                <p class="miniStats--label text-white bg-danger">
                  <i class="fa fa-bar-chart"></i>
                  <span>Order</span>
                </p>
              </div>
            </a>
            <div class="miniStats--body">
              <i class="miniStats--icon fas fa-rocket text-danger"></i>
              <a href="view-order.php">
                <p class="miniStats--caption text-success" style="margin-top: -24px;">Total</p>
                <h3 class="miniStats--title h4">Order</h3>
              </a>
              <p class="miniStats--num text-danger">13</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="panel">
          <div class="miniStats--panel">
            <a href="javascript:;">
              <div class="miniStats--header bg-darker">
                <p class="miniStats--label text-white bg-danger">
                  <i class="fa fa-th-large"></i>
                  <span>Refund</span>
                </p>
              </div>
            </a>
            <div class="miniStats--body">
              <i class="miniStats--icon fas fa-rocket text-danger"></i>
              <a href="javascript:;">
                <p class="miniStats--caption text-success" style="margin-top: -24px;">Total</p>
                <h3 class="miniStats--title h4">Refund</h3>
              </a>
              <p class="miniStats--num text-danger">05</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="panel">
          <div class="miniStats--panel">
            <a href="view-users.php">
              <div class="miniStats--header bg-darker">
                <p class="miniStats--label text-white bg-danger">
                  <i class="fa fa-user"></i>
                  <span>User</span>
                </p>
              </div>
            </a>
            <div class="miniStats--body">
              <i class="miniStats--icon fas fa-rocket text-danger"></i>
              <a href="view-users.php">
                <p class="miniStats--caption text-success" style="margin-top: -24px;">Total</p>
                <h3 class="miniStats--title h4">User</h3>
              </a>
              <?php
                $user_count_query = mysqli_query($conn, "SELECT COUNT(id) as total_count FROM `user` WHERE `status`='Active'");

                if ($user_count_query) {
                    $result = mysqli_fetch_assoc($user_count_query);
                    $total_count = $result['total_count'];
                } else {
                    $total_count = 0; 
                }
                ?>
                <p class="miniStats--num text-danger"><?php echo $total_count; ?></p>
            </div>
          </div>
        </div>
      </div>
      
    </div>
  </section>

  <?php
  include('includes/footer.php');
  ?>