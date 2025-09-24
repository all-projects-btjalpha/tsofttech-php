<?php include 'header.php' ?>

   <!-- Add your site or application content here -->
   <main>

      <!-- banner area start  -->
      <div class="banner-area banner-area1 pos-rel">
         <div class="swiper-container slider__active">
            <div class="swiper-wrapper">
               <div class="swiper-slide">
                  <div class="single-banner single-banner-1 banner-800 d-flex align-items-center pos-rel">
                     <div class="banner-bg banner-bg1 banner-bg1-1" data-background="assets/img/banner/banner3.jpg">
                     </div>
                  </div>
               </div>
               <div class="swiper-slide">
                  <div class="single-banner single-banner-1 banner-800 d-flex align-items-center pos-rel">
                     <div class="banner-bg banner-bg1 banner-bg1-1" data-background="assets/img/banner/banner8.jpg">
                     </div>
                  </div>
               </div>
               <div class="swiper-slide">
                  <div class="single-banner single-banner-1 banner-800 d-flex align-items-center pos-rel">
                     <div class="banner-bg banner-bg1 banner-bg1-1" data-background="assets/img/banner/banner4.jpg">
                     </div>
                  </div>
               </div>
            </div>
            <!-- If we need navigation buttons -->
            <div class="slider-nav ">
               <div class="slider-button-prev" style="position: absolute;
    top: 140px;
    left: 30px;
    z-index: 10;
    font-size: 25px;
    border: 1px solid white;
    height: 35px;
    width: 35px;
    background: white;
    border-radius: 50%;
    padding-top: 5px;
    padding-left: 5px;"><i class="fal fa-long-arrow-left"></i></div>
               <div class="slider-button-next"><i class="fal fa-long-arrow-right"></i></div>
            </div>
            <!-- If we need pagination -->
            <!--<div class="slider-pagination slider1-pagination"></div>-->
         </div>
      </div>
      <!-- banner area end  -->

      <!-- category banner area start  -->
      <div class="category-banner-area mb-lg-4 mb-2">
         <!-- <div class="container"> -->
            
            <div class="slick-slider mb-lg-4 mb-2 pb-lg-4 pb-0">
                    
                <?php
                    foreach ($homePage->menu() as $categories) { 
                        $catid = $categories['id'];
                    ?>
                <div class="col-xl-4 col-lg-4 col-md-6 card">
                  <div class="category-banner-single pos-rel cat-ban">
                     <div class="category-banner-img round-image">
                         <a href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=cat_id@<?= $categories['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>">
                          <img src="asset/image/category/<?= $categories['cat_image']; ?>" alt="category">
                        </a>
                     </div> 
                     <div class="content">
                        <a href='listing.php?<?= $homePage->generateToken(40) . "=" . $homePage->generateToken(40) . "&id=cat_id@" . $catid . "&" . $homePage->generateToken(40) . "=" . $homePage->generateToken(40); ?>'>
                           <h4 class="category-fontsize"><?= $categories['cat_name']; ?></h4>
                        </a>
                     </div>
                  </div>
               </div>
               <?php
                    } ?>

                <div class="col-xl-4 col-lg-4 col-md-6 card">
                  <div class="category-banner-single pos-rel cat-ban">
                     <div class="category-banner-img round-image">
                        <img src="assets/img/category_banner/category-banner2.jpg" alt="banner-img">
                     </div>
                     <div class="content"><h4>Propose Day</h4></div>
                  </div>
                </div>
               
                <div class="col-xl-4 col-lg-4 col-md-6 card">
                  <div class="category-banner-single pos-rel cat-ban">
                     <div class="category-banner-img round-image">
                        <img src="assets/img/category_banner/category-banner1.jpg" alt="banner-img">
                     </div>
                     <div class="content"><h4>Promise Day</h4></div>
                  </div>
                </div>
               
               <!--<div class="col-xl-4 col-lg-4 col-md-6 card">-->
               <!--   <div class="category-banner-single pos-rel cat-ban">-->
               <!--      <div class="category-banner-img round-image">-->
               <!--         <img src="assets/img/category_banner/category-banner3.jpg" alt="banner-img">-->
               <!--      </div>-->
               <!--      <div class="content"><h4>Chocolate Day</h4></div>-->
               <!--   </div>-->
               <!--</div>-->
               <!--<div class="col-xl-4 col-lg-4 col-md-6 card">-->
               <!--   <div class="category-banner-single pos-rel cat-ban">-->
               <!--      <div class="category-banner-img round-image">-->
               <!--         <img src="assets/img/category_banner/category-banner4.jpg" alt="banner-img">-->
               <!--      </div>-->
               <!--      <div class="content"><h4>Teddy Day</h4></div>-->
               <!--   </div>-->
               <!--</div>-->
          
               <!--<div class="col-xl-4 col-lg-4 col-md-6 card">-->
               <!--   <div class="category-banner-single pos-rel cat-ban">-->
               <!--      <div class="category-banner-img round-image">-->
               <!--         <img src="assets/img/category_banner/category-banner2.jpg" alt="banner-img">-->
               <!--      </div>-->
               <!--      <div class="content"><h4>Hug Day</h4></div>-->
               <!--   </div>-->
               <!--</div>-->
               <!--<div class="col-xl-4 col-lg-4 col-md-6 card">-->
               <!--   <div class="category-banner-single pos-rel cat-ban">-->
               <!--      <div class="category-banner-img round-image">-->
               <!--         <img src="assets/img/category_banner/category-banner3.jpg" alt="banner-img">-->
               <!--      </div>-->
               <!--      <div class="content"><h4>Kiss Day</h4></div>-->
               <!--   </div>-->
               <!--</div>-->
               <!--<div class="col-xl-4 col-lg-4 col-md-6 card">-->
               <!--   <div class="category-banner-single pos-rel cat-ban">-->
               <!--      <div class="category-banner-img round-image">-->
               <!--         <img src="assets/img/category_banner/category-banner3.jpg" alt="banner-img">-->
               <!--      </div>-->
               <!--      <div class="content"><h4>Valentines Day</h4></div>-->
               <!--   </div>-->
               <!--</div>-->
               
  <!-- </div> -->
           

            
         </div>
      </div>
      <!-- category banner area end  -->

      <!-- product area start  -->
      <section class="product-area">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-8">
                  <div class="section-title text-center">
                     <h2 class="section-main-title ">Valentine's Collection</h2>
                  </div>
               </div>
            </div>
            <div class="product-tab-wrapper">
               <div class="product-tab-content">
                  <div class="tab-content" id="nav-tabContent">
                     <div class="tab-pane fade show active" id="nav-1" role="tabpanel" aria-labelledby="nav-1-tab">
                           <div class="slick-slider-product">
                               
                                <?php
                                    $query = mysqli_query($con, "SELECT p.* FROM products p
                                        JOIN category c ON p.cat_id = c.id
                                        WHERE p.status = 'Active' 
                                        AND p.trash = 'No' 
                                        AND c.status = 'Active' 
                                        AND c.trash = 'No'
                                        ORDER BY p.id DESC");
                                    
                                    while ($product = mysqli_fetch_assoc($query)) {
                                        // Fetch classtype_id for the product's category
                                        $categoryQuery = mysqli_query($con, "SELECT classtype_id,cat_name FROM category WHERE id = " . $product['cat_id']);
                                        $categoryData = mysqli_fetch_assoc($categoryQuery);
                                        $query1 = json_decode($categoryData['classtype_id'], true); // Decode JSON to array
                                    
                                        $classtypeName = [];
                                        $primaryClassName = "";
                                    
                                        if (!empty($query1)) {
                                            $classtypeIds = implode(", ", $query1);
                                            $classtypeNameQuery = mysqli_query($con, "SELECT id, name FROM classtype WHERE id IN ($classtypeIds) GROUP BY id");
                                            while ($row = mysqli_fetch_array($classtypeNameQuery)) {
                                                $classtypeName[] = ['id' => $row['id'], 'name' => $row['name']];
                                            }
                                    
                                            // Determine the primaryClassName based on classtype IDs
                                            if (count($query1) == 3) {
                                                $k1 = [];
                                                foreach ($classtypeName as $k => $value) {
                                                    if ($query1[0] != $value['id']) {
                                                        $k1[] = $k;
                                                    }
                                                }
                                                $primaryClassName = ucfirst($classtypeName[$k1[0]]['name']) . '+' . ucfirst($classtypeName[$k1[1]]['name']);
                                            } elseif (count($query1) == 2) {
                                                $primaryClassName = ucfirst($classtypeName[0]['name']);
                                                if ($query1[0] == $classtypeName[0]['id']) {
                                                    $primaryClassName = ucfirst($classtypeName[1]['name']);
                                                }
                                            } elseif (count($query1) == 1 && $query1[0] != 16) {
                                                $primaryClassName = ucfirst($classtypeName[0]['name']);
                                            }
                                        }
                                    
                                        $randomValue = rand(); 
                                    ?>
                                    
                                    <div class="single-product">
                                        <div class="product-image pos-rel">
                                            <a href="product-detail.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&product_id=<?= $product['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>">
                                                <?php
                                                // Fetch product images
                                                $images = $homePage->image('product', $product['product_code']);
                                                if (empty($images)) {
                                                    ?>
                                                    <img src="asset/image/logo/logo-square.png" alt="" class="small-screen-picsize" style="background-color: #f2f3f5;">
                                                <?php
                                                } else {
                                                    ?>
                                                    <img src="asset/image/product/<?= $images[0]['image']; ?>" class="small-screen-picsize" style="background-color: #f2f3f5;">
                                                <?php } ?>
                                            </a>
                                    
                                        </div>
                                    
                                        <div class="product-desc">
                                            <span class="price-now"><?= htmlspecialchars($categoryData['cat_name']); ?></span>

                                            <div class="product-name">
                                                <a href="product-detail.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&product_id=<?= $product['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>">
                                                    <?= htmlspecialchars($product['product_name']); ?>
                                                </a>
                                            </div>
                                            <div class="product-price">
                                                <?php if ($product['price'] == $product['discount'] || $product['discount'] == 0) { ?>
                                                    <span class="price-now"><?= $currency; ?><?= $product['price']; ?></span>
                                                <?php } else { ?>
                                                    <span class="price-now"><?= $currency; ?><?= $product['discount']; ?></span>
                                                    <span class="price-old"><?= $currency; ?><?= $product['price']; ?></span>
                                                <?php } ?>
                                    
                                                <?php
                                                if (isset($product['price'], $product['discount']) && $product['discount'] < $product['price']) {
                                                    $off = $homePage->calculateDiscountPercentage($product['price'], $product['discount']);
                                                    ?>
                                                    <span class="product-sticker discount" id="modelPer<?= $randomValue . $product['id']; ?>"><?= $off; ?>%</span>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php
                                    } // End while loop
                                    ?>

                        </div>
                     </div>
                  </div>
               </div>
               
              
            </div>
         </div>
         <!-- category banner area start  -->
      <div class="category-banner-area pt-lg-3 pt-0">
         <div class="container">
            <div class="row">
               <div class="col-xl-6 col-lg-6 col-md-12">
                  <div class="category-banner-single category-banner2 mb-15 pos-rel">
                     <div class="category-banner-img">
                        <img src="assets/img/category_banner/gift-card.jpg" alt="banner-img">
                     </div>
                  </div>
               </div>
               <div class="col-xl-6 col-lg-6 col-md-12">
                  <div class="category-banner-single category-banner2 pos-rel">
                     <div class="category-banner-img">
                        <img src="assets/img/category_banner/CHOCOLATE.jpg" alt="banner-img">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      
      <!-- category banner area end  -->
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-8">
                  <div class="section-title text-center">
                     <h2 class="section-main-title ">Best Selling Products</h2>
                  </div>
               </div>
            </div>
            <div class="product-tab-wrapper">
               <div class="product-tab-content">
                  <div class="tab-content" id="nav-tabContent">
                     <div class="tab-pane fade show active" id="nav-1" role="tabpanel" aria-labelledby="nav-1-tab">
                           <div class="slick-slider-product">
                               
                               
                                <?php
                                    $query = mysqli_query($con, "SELECT p.* FROM products p
                                        JOIN category c ON p.cat_id = c.id
                                        WHERE p.status = 'Active' 
                                        AND p.trash = 'No'
                                        AND p.top = 'Yes'
                                        AND c.status = 'Active' 
                                        AND c.trash = 'No'
                                        ORDER BY p.id DESC");
                                    
                                    while ($product = mysqli_fetch_assoc($query)) {
                                        // Fetch classtype_id for the product's category
                                        $categoryQuery = mysqli_query($con, "SELECT classtype_id,cat_name FROM category WHERE id = " . $product['cat_id']);
                                        $categoryData = mysqli_fetch_assoc($categoryQuery);
                                        $query1 = json_decode($categoryData['classtype_id'], true); // Decode JSON to array
                                    
                                        $classtypeName = [];
                                        $primaryClassName = "";
                                    
                                        if (!empty($query1)) {
                                            $classtypeIds = implode(", ", $query1);
                                            $classtypeNameQuery = mysqli_query($con, "SELECT id, name FROM classtype WHERE id IN ($classtypeIds) GROUP BY id");
                                            while ($row = mysqli_fetch_array($classtypeNameQuery)) {
                                                $classtypeName[] = ['id' => $row['id'], 'name' => $row['name']];
                                            }
                                    
                                            // Determine the primaryClassName based on classtype IDs
                                            if (count($query1) == 3) {
                                                $k1 = [];
                                                foreach ($classtypeName as $k => $value) {
                                                    if ($query1[0] != $value['id']) {
                                                        $k1[] = $k;
                                                    }
                                                }
                                                $primaryClassName = ucfirst($classtypeName[$k1[0]]['name']) . '+' . ucfirst($classtypeName[$k1[1]]['name']);
                                            } elseif (count($query1) == 2) {
                                                $primaryClassName = ucfirst($classtypeName[0]['name']);
                                                if ($query1[0] == $classtypeName[0]['id']) {
                                                    $primaryClassName = ucfirst($classtypeName[1]['name']);
                                                }
                                            } elseif (count($query1) == 1 && $query1[0] != 16) {
                                                $primaryClassName = ucfirst($classtypeName[0]['name']);
                                            }
                                        }
                                    
                                        $randomValue = rand(); 
                                    ?>
                                    
                                    <div class="single-product">
                                        <div class="product-image pos-rel">
                                            <a href="product-detail.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&product_id=<?= $product['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>">
                                                <?php
                                                // Fetch product images
                                                $images = $homePage->image('product', $product['product_code']);
                                                if (empty($images)) {
                                                    ?>
                                                    <img src="asset/image/logo/logo-square.png" alt="" class="small-screen-picsize" style="background-color: #f2f3f5;">
                                                <?php
                                                } else {
                                                    ?>
                                                    <img src="asset/image/product/<?= $images[0]['image']; ?>" class="small-screen-picsize" style="background-color: #f2f3f5;">
                                                <?php } ?>
                                            </a>
                                    
                                        </div>
                                    
                                        <div class="product-desc">
                                            <span class="price-now"><?= htmlspecialchars($categoryData['cat_name']); ?></span>

                                            <div class="product-name">
                                                <a href="product-detail.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&product_id=<?= $product['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>">
                                                    <?= htmlspecialchars($product['product_name']); ?>
                                                </a>
                                            </div>
                                            <div class="product-price">
                                                <?php if ($product['price'] == $product['discount'] || $product['discount'] == 0) { ?>
                                                    <span class="price-now"><?= $currency; ?><?= $product['price']; ?></span>
                                                <?php } else { ?>
                                                    <span class="price-now"><?= $currency; ?><?= $product['discount']; ?></span>
                                                    <span class="price-old"><?= $currency; ?><?= $product['price']; ?></span>
                                                <?php } ?>
                                    
                                                <?php
                                                if (isset($product['price'], $product['discount']) && $product['discount'] < $product['price']) {
                                                    $off = $homePage->calculateDiscountPercentage($product['price'], $product['discount']);
                                                    ?>
                                                    <span class="product-sticker discount" id="modelPer<?= $randomValue . $product['id']; ?>"><?= $off; ?>%</span>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php
                                    } // End while loop
                                    ?>
                        
                        
                        </div>
                     </div>
                  </div>
               </div>
               
              
            </div>
         </div>
        <!-- blog area start  -->
      <section class="blog-area  pt-lg-3 pt-0 pb-10">
          <div class="container">
            <div class="row">
                <div class="blog-items-wrapper">
                   <div class="blog-single">
                      <div class="blog-single-inner">
                         <div class="blog-img">
                                <img src="assets/img/cards/bouquet.jpg" alt="blog-img">
                         </div>
                      </div>
    
                   </div>
                   <div class="blog-single">
                      <div class="blog-single-inner">
                         <div class="blog-img">
                               <img src="assets/img/cards/teddy.jpg" alt="blog-img">
                         </div>
                      </div>
    
                   </div>
                   <div class="blog-single">
                      <div class="blog-single-inner">
                         <div class="blog-img">
                               <img src="assets/img/cards/premium-card.jpg" alt="blog-img">
                         </div>
                      </div>
                   </div>
                </div>
            </div>
         </div>
      </section>
      <!-- blog area end  -->
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-8">
                  <div class="section-title text-center">
                     <h2 class="section-main-title ">Trending Gifts</h2>
                  </div>
               </div>
            </div>
            <div class="product-tab-wrapper">
               <div class="product-tab-content">
                  <div class="tab-content" id="nav-tabContent">
                     <div class="tab-pane fade show active" id="nav-1" role="tabpanel" aria-labelledby="nav-1-tab">
                        <div class="slick-slider-product">
                            
                                <?php
                                    $query = mysqli_query($con, "SELECT p.* FROM products p
                                        JOIN category c ON p.cat_id = c.id
                                        WHERE p.status = 'Active' 
                                        AND p.trash = 'No'
                                        AND p.new_arrivals = 'Yes'
                                        AND c.status = 'Active' 
                                        AND c.trash = 'No'
                                        ORDER BY p.id DESC");
                                    
                                    while ($product = mysqli_fetch_assoc($query)) {

                                        $categoryQuery = mysqli_query($con, "SELECT classtype_id,cat_name FROM category WHERE id = " . $product['cat_id']);
                                        $categoryData = mysqli_fetch_assoc($categoryQuery);
                                        $query1 = json_decode($categoryData['classtype_id'], true); // Decode JSON to array
                                    
                                        $classtypeName = [];
                                        $primaryClassName = "";
                                    
                                        if (!empty($query1)) {
                                            $classtypeIds = implode(", ", $query1);
                                            $classtypeNameQuery = mysqli_query($con, "SELECT id, name FROM classtype WHERE id IN ($classtypeIds) GROUP BY id");
                                            while ($row = mysqli_fetch_array($classtypeNameQuery)) {
                                                $classtypeName[] = ['id' => $row['id'], 'name' => $row['name']];
                                            }
                                    
                                            // Determine the primaryClassName based on classtype IDs
                                            if (count($query1) == 3) {
                                                $k1 = [];
                                                foreach ($classtypeName as $k => $value) {
                                                    if ($query1[0] != $value['id']) {
                                                        $k1[] = $k;
                                                    }
                                                }
                                                $primaryClassName = ucfirst($classtypeName[$k1[0]]['name']) . '+' . ucfirst($classtypeName[$k1[1]]['name']);
                                            } elseif (count($query1) == 2) {
                                                $primaryClassName = ucfirst($classtypeName[0]['name']);
                                                if ($query1[0] == $classtypeName[0]['id']) {
                                                    $primaryClassName = ucfirst($classtypeName[1]['name']);
                                                }
                                            } elseif (count($query1) == 1 && $query1[0] != 16) {
                                                $primaryClassName = ucfirst($classtypeName[0]['name']);
                                            }
                                        }
                                    
                                        $randomValue = rand(); 
                                    ?>
                                    
                                    <div class="single-product">
                                        <div class="product-image pos-rel">
                                            <a href="product-detail.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&product_id=<?= $product['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>">
                                                <?php
                                                // Fetch product images
                                                $images = $homePage->image('product', $product['product_code']);
                                                if (empty($images)) {
                                                    ?>
                                                    <img src="asset/image/logo/logo-square.png" alt="" class="small-screen-picsize" style="background-color: #f2f3f5;">
                                                <?php
                                                } else {
                                                    ?>
                                                    <img src="asset/image/product/<?= $images[0]['image']; ?>" class="small-screen-picsize" style="background-color: #f2f3f5;">
                                                <?php } ?>
                                            </a>
                                    
                                        </div>
                                    
                                        <div class="product-desc">
                                            <span class="price-now"><?= htmlspecialchars($categoryData['cat_name']); ?></span>

                                            <div class="product-name">
                                                <a href="product-detail.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&product_id=<?= $product['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>">
                                                    <?= htmlspecialchars($product['product_name']); ?>
                                                </a>
                                            </div>
                                            <div class="product-price">
                                                <?php if ($product['price'] == $product['discount'] || $product['discount'] == 0) { ?>
                                                    <span class="price-now"><?= $currency; ?><?= $product['price']; ?></span>
                                                <?php } else { ?>
                                                    <span class="price-now"><?= $currency; ?><?= $product['discount']; ?></span>
                                                    <span class="price-old"><?= $currency; ?><?= $product['price']; ?></span>
                                                <?php } ?>
                                    
                                                <?php
                                                if (isset($product['price'], $product['discount']) && $product['discount'] < $product['price']) {
                                                    $off = $homePage->calculateDiscountPercentage($product['price'], $product['discount']);
                                                    ?>
                                                    <span class="product-sticker discount" id="modelPer<?= $randomValue . $product['id']; ?>"><?= $off; ?>%</span>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php
                                    } // End while loop
                                    ?>
                        
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>       
      </section>
      <!-- product area end  -->


      

   </main>


  <?php include 'includes/footer.php' ?>