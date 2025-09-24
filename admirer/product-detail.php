<?php

if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')
    $url = "https://";
else
    $url = "http://";
// Append the host(domain name, ip) to the URL.   
$url .= $_SERVER['HTTP_HOST'];

// Append the requested resource location to the URL   
$url .= $_SERVER['REQUEST_URI'];

// echo $url;
// exit();
include('header.php');

//Show Product Details
if (isset($_GET['product_id'])) {
    $productId = $_GET['product_id'];
    $product = $homePage->getProductById($productId);
    $isdeal = $homePage->isDealByProduct($productId);
    $queryrecentupdate = mysqli_query($con, "UPDATE products SET recentdate = CURRENT_DATE WHERE id = '$productId';
    ");

    // echo '<pre>';
} else {
?>
    <script type="text/javascript">
        window.location.href = "index.php";
    </script>
<?php
}
?>

<style>
    .font-sms{
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    padding: 12px 0;
    font-weight: 500;
    
}
</style>

   <!-- Add your site or application content here -->
   <main>

      <!-- shop details area start  -->
      <section class="shop-details-area ">
         <div class="container m-auto">
            <div class="row">
                <div class="col-lg-2 col-12 d-flex flex-lg-column flex-row align-items-lg-end order1" style="margin-top:20px; margin-right:-18px">

                    <div class="product-details-nav">
                        <ul class="nav nav-tabs d-flex flex-lg-column flex-row" id="myTab" role="tablist">
                            <?php
                            if (!empty($product['images']) && is_array($product['images'])) {
                                $is_first = true; // Flag to track the first image
                                foreach ($product['images'] as $key => $image) {
                                    $image_url = $image['image'];
                            ?>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link <?php echo $is_first ? 'active' : ''; ?>" 
                                                id="pro-<?php echo $key + 1; ?>-tab" data-bs-toggle="tab" 
                                                data-bs-target="#pro-<?php echo $key + 1; ?>" type="button" 
                                                role="tab" aria-controls="pro-<?php echo $key + 1; ?>" 
                                                aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>">
                                            <img style="width: 75px; height: auto; display: block;" src="asset/image/product/<?= $image_url; ?>" alt="Thumbnail">
                                        </button>
                                    </li>
                            <?php
                                    $is_first = false; 
                                }
                            } else {
                            ?>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pro-1-tab" data-bs-toggle="tab" 
                                            data-bs-target="#pro-1" type="button" role="tab" 
                                            aria-controls="pro-1" aria-selected="true">
                                        <img src="<?php echo $default_logo; ?>" alt="Default Thumbnail">
                                    </button>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 pe-0 order2">
                  <div class="product-details-tab-wrapper mb-30">
                      
                     <div class="product-details-tab">
                        <div class="tab-content" id="productDetailsTab">
                            <?php
                            $default_logo = "assets/img/logo/logo.png";
                    
                            if (!empty($product['images']) && is_array($product['images'])) {
                                $is_first = true; // Flag to track the first image
                                foreach ($product['images'] as $key => $image) {
                                    $image_url = $image['image']; 
                            ?>
                                    <div class="tab-pane fade <?php echo $is_first ? 'active show' : ''; ?>" 
                                         id="pro-<?php echo $key + 1; ?>" role="tabpanel" aria-labelledby="pro-<?php echo $key + 1; ?>-tab">
                                        <img class="active mt-lg-4 mt-0" src="asset/image/product/<?= $image_url; ?>" alt="Product Image">
                                    </div>
                            <?php
                                    $is_first = false; 
                                }
                            } else {
                            ?>
                                <div class="tab-pane fade active show" id="pro-1" role="tabpanel" aria-labelledby="pro-1-tab">
                                    <img class="active mt-30" src="<?php echo $default_logo; ?>" alt="Default Logo">
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    
                    

                  </div>
               </div>
               <div class="col-lg-6 order3">
                  <div class="product-side-info mb-30 mt-30">
                      
                      <?php
                        // Show product Name
                        $catInfo = ($product['subcat_id'] == "") ? "cat_" . $product['cat_id'] : "subcat_" . $product['subcat_id'];

                        if ($product['issubcategory'] == 'Yes' && $product['subcat_id'] != '') {
                            $classtype_id = json_decode(mysqli_fetch_assoc(mysqli_query($con, "SELECT classtype_id FROM subcategory WHERE id=" . $product['subcat_id']))['classtype_id']);
                        } else {
                            $classtype_id = json_decode(mysqli_fetch_assoc(mysqli_query($con, "SELECT classtype_id FROM category WHERE id=" . $product['cat_id']))['classtype_id']);
                        }
                        $classtypeName = array();
                        $primaryClassName = "";
                        $classtype1 = implode(", ", $classtype_id);
                        $classtypeNameQuery = mysqli_query($con, "SELECT id,name FROM classtype WHERE id IN($classtype1) GROUP BY id");
                        while ($row = mysqli_fetch_array($classtypeNameQuery)) {
                            $classtypeName[] = array('id' => $row['id'], 'name' => $row['name']);
                            $classtypeId12[] = $row['id'];
                        }

                        if ((count($classtype_id)) == 3) {
                            $k1 = array();
                            foreach ($classtypeName as $k => $value) {

                                if ($classtype_id[0] != $value['id']) {
                                    $k1[] = $k;
                                } else {
                                    $secondId = $k;
                                }
                            }
                            $secondaryClassName = $classtypeName[$secondId]['name'];

                            $primaryClassName = ucfirst($classtypeName[$k1[0]]['name']) . '+' . ucfirst($classtypeName[$k1[1]]['name']);

                            // $class="'".$query1[1]."','".$query1[2].",";
                        } elseif (count($classtype_id) == 2) {

                            $secondaryClassName = $classtypeName[1]['name'];
                            $primaryClassName = $classtypeName[0]['name'];
                            if ($classtype_id[0] == $classtypeName[0]['id']) {
                                $primaryClassName = $classtypeName[1]['name'];
                                $secondaryClassName = $classtypeName[0]['name'];
                            }
                        } elseif (count($classtype_id) == 1 || $classtype_id[0] != 16) {
                            $primaryClassName = $classtypeName[0]['name'];
                        }


                        $colorName = "";
                        if (count($classtype_id) > 1)
                            $colorName = ", " . $product['class1'];
                        if ($product['class2'] != '')
                            $colorName .= ', ' . mysqli_fetch_assoc(mysqli_query($con, "SELECT symbol FROM size_class WHERE id=" . $product['class2']))['symbol'] . ', ' . mysqli_fetch_assoc(mysqli_query($con, "SELECT symbol FROM size_class WHERE id=" . $product['class0']))['symbol'];

                        ?>
                      
                     <span class="head-name-productdetail">Category: </span><span class="product-price"><?= $homePage->getCatName($catInfo); ?></span>
                     <h4 class="product-name mb-10"><?= $product['product_name'] . $colorName ?></h4>
                     
                        <?php
                        if (($product['price'] == $product['discount']) || ($product['discount'] == 0)) { ?>
                         <span class="head-name-productdetail">Price: </span><span class="product-price"><?= $currency; ?><?= $product['price']; ?></span>
                            <?php
                            } else { ?>
                                <span class="head-name-productdetail">Price: </span><span class="product-price"><?= $currency; ?><?= $product['discount']; ?></span>
                                <span class="product-old"><?= $currency; ?><?= $product['price']; ?></span>
                                <span class="product-discount">
                                    <?php
                                    $oldpr = $product['price'];
                                    $newpr = $product['discount'];
                                    $percentagedis = round(100 - (($newpr / $oldpr) * 100), 2);
                                    ?>
                                    <?= $percentagedis; ?> % Off
                                </span>

                            <?php
                            } ?>
                     <div class="special-price-text">Special Price</div>

                     <p class="mb-30"><?php if ($product['description'] != '') {
                                    echo substr($product['description'], 0, 135);
                                } ?>...</p>
                     
                     
                     <div class="product-quantity-cart mb-25">
                         <p class="font-sms">Quantity: </p>
                                <div class="product-quantity-form">
                                   
                                    <form class="addItemToCartModel" id="addCart_<?= $randamValue . $product['id'] ?>" method="post" action="javascript:void(null)">
    
                                        <input type="hidden" id="modelProductId<?= $randamValue . $product['id'] ?>" name="productId" value="<?php echo $product['id']; ?>" />
                                        <input type="hidden" id="currentPageId<?= $randamValue . $product['id'] ?>" name="currentPage" value="<?= $currentPage; ?>">
                                        <input type="hidden" id="addCartButtonDivId<?= $randamValue . $product['id'] ?>" name="divId" value="addToCart<?= $randamValue . $product['id'] ?>" />
                                        
                                            
                                               <?php if ($cart->productExistInCart($product['id'])) { ?>
                                               
                                                
                                                <?php }else{ ?>
                                                <button class="cart-minus qtyplus" ><i class="far fa-minus"></i></button>
                                                <input type="text" min="<?= $product['minimum']; ?>" onkeydown="return false;" max="<?= $product['maximum']; ?>" value="<?= $product['minimum']; ?>" class="cart-input itemQuantity color-brand-3" id="<?= $product['id'] ?>" size="<?= $product['class0']; ?>" super="<?= $product['is_super']; ?>" name="quantity" >
                                                <button class="cart-plus qtyminus"><i class="far fa-plus"></i></button>
                                                <?php }?>
                                        
                                    </form>
                                    
                                </div>
                                
                                    <?php
                                        if ($product['stock'] == 'Yes') {
                                            if ($cart->productExistInCart($product['id'])) { ?>

                                                <a class="fill-btn hny_orrg" href="cart.php"  data-click="addToCart('addCart_<?= $randamValue . $product['id'] ?>','<?= $primaryClassName ?>','','');">View Cart</a>

                                                <!--<span class="sicker mytrash "><i class="" onclick="removeFromCart(<?= $product['id']; ?>,'addToCart<?= $randamValue . $product['id'] ?>','<?= $primaryClassName; ?>')"></i></span>-->


                                            <?php } else { ?>
                                                <a  class="fill-btn hny_orrg" href="javascript:void(0);" onclick="addToCart('addCart_<?= $randamValue . $product['id'] ?>','<?= $primaryClassName ?>','','');">Add Cart</a>
                                               
                                            <?php  }
                                        } else { ?>

                                            <a class="fill-btn hny_orrg" href="javascript:void(0);">Out Of
                                                Stock</a>
                                                
                                        <?php } ?>
                         
                        <!--<div class="product-quantity-form">-->
                        <!--   <form action="#">-->
                        <!--      <button class="cart-minus"><i class="far fa-minus"></i></button>-->
                        <!--      <input class="cart-input" type="text" value="1">-->
                        <!--      <button class="cart-plus"><i class="far fa-plus"></i></button>-->
                        <!--   </form>-->
                        <!--</div>-->
                        <!--<a href="cart.php" class="fill-btn">Add to Cart</a>-->
                        
                        
                     </div>
                     
                     
                  </div>
               </div>
            </div>

            <div class="product_info-faq-area pb-0 ">
               <div class="desc-prod-detail">
                  <nav class="product-details-nav">
                     <div class="nav nav-tabs"  role="tablist">
                        <a class="nav-item nav-link show" id="nav-general-tab" role="tab" aria-selected="false">Description</a>
                     </div>
                  </nav>
                  <div class="tab-content product-details-content" >
                     <div class="" id="nav-general" role="tabpanel">
                        <div class="tabs-wrapper mt-35">
                           <div class="product__details-des">
                              <p><?= $product['description']; ?></p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- shop details area end  -->
        
            
       <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-8">
                  <div class="section-title text-center">
                     <h2 class="section-main-title ">Related Product</h2>
                  </div>
               </div>
            </div>
            <div class="product-tab-wrapper">
               <div class="product-tab-content">
                  <div class="tab-content" id="nav-tabContent">
                     <div class="tab-pane fade show active" id="nav-1" role="tabpanel" aria-labelledby="nav-1-tab">
                         <?php
                    
                                if ($product['subSubCat_id'] != "") {
                                    $getRelatedId = 'p.subSubCat_id="' . $product['subSubCat_id'] . '"';
                                } else if ($product['subcat_id'] != "") {
                                    $getRelatedId = 'p.subcat_id="' . $product['subcat_id'] . '"';
                                } else {
                                    $getRelatedId = 'p.cat_id="' . $product['cat_id'] . '"';
                                }
                    
                                $relatedCondition = $getRelatedId . " AND p.product_code <> '" . $product['product_code'] . "'";
                    
                                ?>
                                
                            <div class="row">
                                <div class="col-12">
                                    <?php
                                    $relatedProducts = $homePage->products('related', $relatedCondition);
                                    if (empty($relatedProducts)) {
                                        echo "<div class='pt-5' style='background-color:#f5f9ff; align-items: center; width:100%; height:250px;'>";
                                        echo "<img  class='rounded mx-auto my-auto d-block' src='asset/image/empty-product.png' style='height:50%' alt=''>";
                                        echo "<h1 class='h1 text-center'>No Product Found!</h1>";
                                        echo "</div>";
                                    }
                                    ?>
                                </div>
                            </div>
                        <div class="slick-slider-product">
                             <form action="">
                                <input type="hidden" value="<?= $productId; ?>" id="prid">
                            </form>
                                
                            
                                 <?php

                                    foreach ($relatedProducts as $product) {
                                        $issubcategory = mysqli_fetch_assoc(mysqli_query($con, "SELECT c.issubcategory FROM category c  WHERE c.id=" . $product['cat_id']))['issubcategory'];
                                        if ($issubcategory == 'Yes' && $product['subcat_id'] != '') {
                                            // echo "SELECT classtype_id FROM subcategory WHERE id=".$product['subcat_id'];
                                            $query1 = json_decode(mysqli_fetch_assoc(mysqli_query($con, "SELECT classtype_id FROM subcategory WHERE id=" . $product['subcat_id']))['classtype_id']);
                                        } else {
                                            $query1 = json_decode(mysqli_fetch_assoc(mysqli_query($con, "SELECT classtype_id FROM category WHERE id=" . $product['cat_id']))['classtype_id']);
                                        }
                                        $classtypeName = array();
                                        $primaryClassName = "";
                                        $classtype1 = implode(", ", $query1);
                                        // echo $classtype1;
                                        // echo "SELECT id,name FROM classtype WHERE id IN($classtype1) GROUP BY id";
                                        $classtypeNameQuery = mysqli_query($con, "SELECT id,name FROM classtype WHERE id IN($classtype1) GROUP BY id");
                                        while ($row = mysqli_fetch_array($classtypeNameQuery)) {
                                            $classtypeName[] = array('id' => $row['id'], 'name' => $row['name']);
                                            $classtypeId12[] = $row['id'];
                                        }
                
                                        if ((count($query1)) == 3) {
                                            $k1 = array();
                                            foreach ($classtypeName as $k => $value) {
                
                                                if ($query1[0] != $value['id']) {
                                                    $k1[] = $k;
                                                }
                                            }
                                            $primaryClassName = ucfirst($classtypeName[$k1[0]]['name']) . '+' . ucfirst($classtypeName[$k1[1]]['name']);
                
                                            // $class="'".$query1[1]."','".$query1[2].",";
                                        } elseif (count($query1) == 2) {
                                            $primaryClassName = ucfirst($classtypeName[0]['name']);
                                            if ($query1[0] == $classtypeName[0]['id']) {
                                                $primaryClassName = ucfirst($classtypeName[1]['name']);
                                            }
                                        } elseif (count($query1) == 1 && $query1[0] != 16) {
                                            $primaryClassName = ucfirst($classtypeName[0]['name']);
                                        }
                
                                        $randamValue = rand();
                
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


   </main>

  <?php include ('includes/footer.php'); ?>
  <script>
    $(document).ready(function() {

        // This button will increment the value
        $(document).on('click', '.qtyplus', function(e) {

            // Stop acting like a button
            e.preventDefault();
            // Get the field name
            fieldName = $(this).attr('field');
            // Get its current value
            var currentVal = parseInt($('input[name=quantity]').val());
            var max = parseInt($('input[name=quantity]').attr('max'))
            var min = parseInt($('input[name=quantity]').attr('min'))
            var superValue = $('input[name=quantity]').attr('super') || '';
            var id=$('input[name=quantity]').attr('id');
            // If is not undefined
            if (!isNaN(currentVal) && currentVal < max) {
                // Increment
                $('input[name=quantity]').val(currentVal + 1);
                       // Call the changeItemQuantity function with the superValue
                       if($('.hny_orrg').attr('href')=='cart.php')
                {
        changeItemQuantity(id, $('input[name=quantity]'),  $('input[name=quantity]').val(),  $('input[name=quantity]').attr('size'), superValue);

                }

            }
        });
        // This button will decrement the value till 0
        $(document).on('click', '.qtyminus', function(e) {
            // Stop acting like a button
            e.preventDefault();
            // Get the field name
            fieldName = $(this).attr('field');
            // Get its current value
            var currentVal = parseInt($('input[name=quantity]').val());
            var min = parseInt($('input[name=quantity]').attr('min'));
            // If it isn't undefined or its greater than 0
             var superValue = $('input[name=quantity]').attr('super') || '';
            var id=$('input[name=quantity]').attr('id');
            if (!isNaN(currentVal) && currentVal > min) {
                // Decrement one
                $('input[name=quantity]').val(currentVal - 1);
                if($('.hny_orrg').attr('href')=='cart.php')
                {
                   changeItemQuantity(id, $('input[name=quantity]'),  $('input[name=quantity]').val(),  $('input[name=quantity]').attr('size'), superValue);
                   
                }
        

            }
        });
    });


    function changeurlbyclass(value) {
        var pv = window.location.href.split("product_id=")[1].split("&")[0];
        var url = window.location.href.replace("product_id=" + pv, "product_id=" + value);
        window.location.href=url;
    }

</script>
