<?php include ('header.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);
// print_r($_SESSION);
if (isset($_GET['id'])) {
    // $products = $homePage->listingProducts($_GET['id']);
    unset($_SESSION['limitFrom']);
    unset($_SESSION['limitTo']);
    $productDetail = explode("@", $_GET['id']);
    $categoryType = $productDetail[0];
    $listingId = $productDetail[1];
    $classtype_id = array();
    $condition = "p." . $categoryType . "='" . $listingId . "'";
    $maxPrice = $listing->getMax($categoryType, $listingId);
    if ($categoryType == 'cat_id') {
        $issubcategory = mysqli_fetch_assoc(mysqli_query($con, "SELECT c.issubcategory FROM category c  WHERE c.id=" . $listingId))['issubcategory'];
    } else {
        $issubcategory = mysqli_fetch_assoc(mysqli_query($con, "SELECT c.issubcategory FROM category c  WHERE c.id=(select cat_id FROM subcategory WHERE id=$listingId)"))['issubcategory'];
    }
    if ($issubcategory == 'Yes') {
        if ($categoryType == 'cat_id') {
            $query = "SELECT classtype_id FROM subcategory WHERE cat_id=" . $listingId;
            $result = $homePage->getDataArray($query);

            foreach ($result as $r) {
                $class4 = json_decode($r['classtype_id']);
                foreach ($class4 as $v4) {
                    if (!in_array($v4, $classtype_id))
                        $classtype_id[] = $v4;
                }
            }
        } else {
            $classtype_id = json_decode(mysqli_fetch_assoc(mysqli_query($con, "SELECT classtype_id FROM subcategory WHERE id=" . $listingId))['classtype_id']);
        }
    } elseif ($issubcategory == 'No') {
        $classtype_id = json_decode(mysqli_fetch_assoc(mysqli_query($con, "SELECT classtype_id FROM category WHERE id=" . $listingId))['classtype_id']);
    } else if (isset($_SESSION['fill']['filter']['cat']) && isset($_SESSION['fill']['class'])) {
        if ($categoryType == 'cat_id') {
            foreach ($_SESSION['fill']['filter']['cat'] as $key1 => $class) {
                if (false !== strrpos($class, 'p.cat_id')) {
                    $cat = explode('p.cat_id=', $class)[1];

                    if (("'" . $listingId . "'") != $cat) {
                        unset($_SESSION['fill']);
                    } else {

                        $_SESSION['filter']['checked'] = $_SESSION['fill']['filter'];
                        $_SESSION['filter']['max'] = $_SESSION['fill']['max'];
                        $_SESSION['filter']['min'] = $_SESSION['fill']['min'];
                    }
                }
            }
        } else {
            foreach ($_SESSION['fill']['filter']['cat'] as $key1 => $class) {
                if (false !== strrpos($class, 'p.subcat_id')) {

                    $subcat = explode('p.subcat_id=', $class)[1];

                    if (("'" . $listingId . "'") != $subcat) {
                        unset($_SESSION['fill']);
                    } else {

                        $_SESSION['filter']['checked'] = $_SESSION['fill']['filter'];
                        $_SESSION['filter']['max'] = $_SESSION['fill']['max'];
                        $_SESSION['filter']['min'] = $_SESSION['fill']['min'];
                    }
                }
            }
        }
    }
    if (isset($_SESSION['filter']['checked']['cat']) && isset($_SESSION['classtype_id'])) {
        if ($categoryType == 'cat_id') {
            foreach ($_SESSION['filter']['checked']['cat'] as $key1 => $class) {
                if (false !== strrpos($class, 'p.cat_id')) {
                    $cat = explode('p.cat_id=', $class)[1];

                    if (("'" . $listingId . "'") != $cat) {
                        unset($_SESSION['filter']['checked']['cat'][$key1]);
                        unset($_SESSION['filter']['checked']['class0']);
                        unset($_SESSION['filter']['checked']['class1']);
                        unset($_SESSION['filter']['checked']['class2']);
                        unset($_SESSION['filter']['checked']['brand']);
                        unset($_SESSION['filter']['max']);
                        unset($_SESSION['filter']['min']);
                        // unset($_SESSION['fill']);
                        foreach ($classtype_id as $v) {
                            if (isset($_SESSION['classtype_id'])) {
                                foreach ($_SESSION['classtype_id'] as $k => $v1) {
                                    if ($v == $v1)
                                        unset($_SESSION['classtype_id']);
                                }
                            }
                        }
                    } else {
                        if (isset($_SESSION['fill'])) {
                            $_SESSION['filter']['checked'] = $_SESSION['fill']['filter'];
                        }
                    }
                }
                //         else
                //         {
                //           
                //         }
            }
        } else {
            foreach ($_SESSION['filter']['checked']['cat'] as $key1 => $class) {
                if (false !== strrpos($class, 'p.subcat_id')) {

                    $subcat = explode('p.subcat_id=', $class)[1];

                    if (("'" . $listingId . "'") != $subcat) {
                        unset($_SESSION['filter']['checked']['cat'][$key1]);
                        unset($_SESSION['filter']['checked']['class0']);
                        unset($_SESSION['filter']['checked']['class1']);
                        unset($_SESSION['filter']['checked']['class2']);
                        unset($_SESSION['filter']['checked']['brand']);
                        unset($_SESSION['filter']['max']);
                        unset($_SESSION['filter']['min']);
                        // unset($_SESSION['fill']);
                        foreach ($classtype_id as $v) {
                            if (isset($_SESSION['classtype_id'])) {
                                foreach ($_SESSION['classtype_id'] as $k => $v1) {
                                    if ($v == $v1)
                                        unset($_SESSION['classtype_id']);
                                }
                            }
                        }
                    } else {
                        if (isset($_SESSION['fill'])) {
                            $_SESSION['filter']['checked'] = $_SESSION['fill']['filter'];
                            $_SESSION['filter']['min'] = $_SESSION['fill']['min'];
                            $_SESSION['filter']['max'] = $_SESSION['fill']['max'];
                        }
                    }
                }
            }
        }

        unset($_SESSION['fill']);
    }

    // $classtype1 = implode(", ", $classtype_id);

    if (isset($_SESSION['classtype_id'])) {
        foreach ($classtype_id as $value) {

            if (!in_array($value, $_SESSION['classtype_id'])) {
                $_SESSION['classtype_id'][] = $value; ////// Add Filter

            }
        }
    } else {
        foreach ($classtype_id as $value) {
            $_SESSION['classtype_id'][] = $value; ////// Add Filter
        }
    }
    if (isset($_SESSION['filter']['checked']['cat'])) {
        if (!in_array($condition, $_SESSION['filter']['checked']['cat'])) {
            $_SESSION['filter']['checked']['cat'][] = $condition; ////// Add Filter

        }
    } else {
        $_SESSION['filter']['checked']['cat'][] = $condition; ////// Add Filter
    }
} else {
    $categoryType = "";
    if ((!isset($_SESSION['filter']['checked'])) || (!isset($_SESSION['classtype_id']))) {
        $_SESSION['filter']['checked'] = $_SESSION['fill']['filter'];
        $_SESSION['filter']['min'] = $_SESSION['fill']['min'];
        $_SESSION['filter']['max'] = $_SESSION['fill']['max'];
        $_SESSION['classtype_id'] = $_SESSION['fill']['class'];
        // unset($_SESSION['fill']);
    }

    // print_r($products);
    // exit();
}
// echo '<pre>';
// print_r($_SESSION);
// exit();

$randamValue = rand();
?>

<style>
    
    .nice-select .list{
        right: 0 !important;
        left: auto;
    }
    
</style>

   <main>

      <!-- shop main area start  -->
      <div class="shop-main-area ">
         <div class="container">
            <div class="row">
               <div class="col-xl-3 col-lg-3 col-md-6 " style="background-color:#f7f7f7; padding-top:30px;">
                  <div class="sidebar-widget-wrapper mb-110 d-none d-lg-block">
                     <div class="product-filters mb-50">
                        <div class="filter-widget">
                           <div class="filter-widget-content">
                              <div class="category-items" style="background-color:#f7f7f7">
                                  
                                <?php
                                    $products = $listing->filterProducts();
                                ?>
                                
                                <h3 class="widget-title">All Categories</h3>

                                <ul class="widget-body filter-items search-ul">
                                 
                                  <?php
                                    //Show categories in filter sidebar
                                    foreach ($homePage->categories('all') as $category) {
                                        $disabled = ""; //Fetch New Products Category First "arg=$condition" Second "arg=Limit"
                                        $issubcategory = mysqli_fetch_assoc(mysqli_query($con, "SELECT c.issubcategory FROM category c  WHERE c.id=" . $category['id']))['issubcategory'];
                                        if ($issubcategory == 'Yes') {
                                            $fetchSubcat = mysqli_query($con, "SELECT s.* FROM subcategory s, products p WHERE s.trash = 'No' AND s.status = 'Active' AND p.subcat_id = s.id AND s.cat_id = " . $category['id'] . " group by s.id");
                                            $classtype_id1 = json_decode(mysqli_fetch_assoc(mysqli_query($con, "SELECT classtype_id FROM subcategory WHERE cat_id=" . $category['id']))['classtype_id']);
                                        } elseif ($issubcategory == 'No') {
                                            $classtype_id1 = json_decode(mysqli_fetch_assoc(mysqli_query($con, "SELECT classtype_id FROM category WHERE id=" . $category['id']))['classtype_id']);
                                        }
                                        $classtype2 = implode(", ", $classtype_id1);
                                        if ($categoryType == 'cat_id') {
                                            if (($listingId == $category['id']) || (in_array("p.cat_id='" . $category['id'] . "'", $_SESSION['filter']['checked']['cat']))) {
                                                $disabled = "";
                                                if ($listingId == $category['id'])
                                                    $disabled = ""; ?>
                                                            <li class="arrowlist curreny-wrap active category-list-li">
                                                                <a <?= $disabled; ?> href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=cat_id@<?= $category['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $category['cat_name']; ?></a>
                                                                <?php if ($issubcategory == 'Yes') { ?>
                                                                    <ul class="subcat_list dropdown-list curreny-list">
                                                                        <?php while ($subcat = mysqli_fetch_assoc($fetchSubcat)) { ?>
                                                                            <li>
                                                                                <a <?= $disabled; ?> href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=subcat_id@<?= $subcat['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $subcat['sub_cat_name']; ?></a>
                                                                            </li>
                                                                    <?php } ?>
                                                                    </ul>
                                                            <?php } ?>
                                                            </li>
                                                    <?php } else {
                                                ?>
                                                        <li class="arrowlist curreny-wrap category-list-li">
                                                            <a <?= $disabled; ?> href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=cat_id@<?= $category['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $category['cat_name']; ?></a>
                                                            <?php if ($issubcategory == 'Yes') { ?>
                                                                <ul class="subcat_list dropdown-list curreny-list">
                                                                    <?php while ($subcat = mysqli_fetch_assoc($fetchSubcat)) { ?>
                                                                        <li>
                                                                            <a <?= $disabled; ?> href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=subcat_id@<?= $subcat['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $subcat['sub_cat_name']; ?></a>
                                                                        </li>
                                                                <?php } ?>
                                                                </ul>

                                                        <?php } ?>
                                                        </li>
                                                <?php }
                                        } else {
                                            if (in_array("p.cat_id='" . $category['id'] . "'", $_SESSION['filter']['checked']['cat'])) {
                                                echo '5'; ?>
                                                    <li class="arrowlist curreny-wrap category-list-li">
                                                        <a <?= $disabled; ?> href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=cat_id@<?= $category['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $category['cat_name']; ?></a>
                                                        <?php if ($issubcategory == 'Yes') { ?>
                                                            <ul class="subcat_list dropdown-list curreny-list">
                                                                <?php while ($subcat = mysqli_fetch_assoc($fetchSubcat)) { ?>
                                                                    <li>
                                                                        <a <?= $disabled; ?> href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=subcat_id@<?= $subcat['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $subcat['sub_cat_name']; ?></a>
                                                                    </li>
                                                            <?php } ?>
                                                            </ul>

                                                    <?php } ?>
                                                    </li>
                                            <?php } else { ?>
                                                <li class="arrowlist curreny-wrap category-list-li">
                                                    <a <?= $disabled; ?> href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=cat_id@<?= $category['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $category['cat_name']; ?></a>
                                                    <?php if ($issubcategory == 'Yes') { ?>
                                                        <ul class="subcat_list dropdown-list curreny-list">
                                                            <?php while ($subcat = mysqli_fetch_assoc($fetchSubcat)) { ?>
                                                                <li >
                                                                    <a <?= $disabled; ?> href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=subcat_id@<?= $subcat['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $subcat['sub_cat_name']; ?></a>
                                                                </li>
                                                            <?php } ?>
                                                        </ul>

                                                    <?php } ?>
                                                </li>

                                    <?php }
                                        }
                                    } ?>
                                    </ul>
                                 
                              </div>
                           </div>
                        </div>
                        
                     </div>
                  </div>
               </div>
               <div class="col-xl-9 col-lg-9 col-md-12" style="padding-top:30px;"> 
                  <div class="shop-main-wrapper mb-60">
                     <div class="shop-main-wrapper-head mb-30">
                        <div class="swowing-list">Showing <span id="recordFrom"><?= $listing->recordFrom(); ?></span>–<span id="recordTo"><?= $listing->recordTo(); ?></span> Of <span id="totalProducts"><?= $listing->totalProducts(); ?></span> Results</div>
                        <div class="sort-type-filter">
                           <div class="sorting-type">
                              <span>Sort by : </span>
                              <select name="orderby" class="form-control form-select h-auto sorting-list" id="short" onchange="orderBy(this.value);" tabindex="1">
                                    <option selected="" value="">Sort by</option>
                                    <option value="and p.top='Yes'">Sort by popularity</option>
                                    <option value="and p.new_arrivals='Yes'">Sort by newness</option>
                                    <option value="ASC">Sort by price: low to high</option>
                                    <option value="DESC">Sort by price: high to low</option>
                                </select>
                           </div>
                        </div>
                     </div>
                     <div class="products-wrapper products-3-column changeFilter" id="filterProductId">
                        <?php
                        if (empty($products)) {
                            ?>
                            <div class="col-lg-12 col-md-12 item-col2">
                                <br>
                                <h1 class="text-center" style="background-color: aliceblue; padding: 72px 0; border-radius: 5px;">
                                    Oops! No Product Found!
                                </h1>
                                <br>
                            </div>
                            <?php
                        } else {
                            if (isset($_SESSION['filter']['orderBy']) && !empty($_SESSION['filter']['orderBy'])) {
                                $orderby = explode(' ', $_SESSION['filter']['orderBy'])[0];
                                if ($orderby !== 'and') {
                                    $products = $listing->getOrderByProducts($products, $orderby);
                                }
                            }
                    
                            foreach ($products as $product) {
                                $issubcategoryQuery = "SELECT c.issubcategory FROM category c WHERE c.id=" . (int)$product['cat_id'];
                                $issubcategory = mysqli_fetch_assoc(mysqli_query($con, $issubcategoryQuery))['issubcategory'] ?? 'No';
                    
                                if ($issubcategory === 'Yes' && !empty($product['subcat_id'])) {
                                    $classtypeQuery = "SELECT classtype_id FROM subcategory WHERE id=" . (int)$product['subcat_id'];
                                } else {
                                    $classtypeQuery = "SELECT classtype_id FROM category WHERE id=" . (int)$product['cat_id'];
                                }
                    
                                $query1 = json_decode(mysqli_fetch_assoc(mysqli_query($con, $classtypeQuery))['classtype_id'] ?? '[]', true) ?? [];
                                $classtypeName = [];
                                $classtypeNameQuery = mysqli_query($con, "SELECT id, name FROM classtype WHERE id IN (" . implode(',', $query1) . ") GROUP BY id");
                    
                                while ($row = mysqli_fetch_array($classtypeNameQuery)) {
                                    $classtypeName[] = ['id' => $row['id'], 'name' => $row['name']];
                                }
                    
                                $primaryClassName = "";
                                $classCount = count($query1);
                                if ($classCount === 3) {
                                    $k1 = [];
                                    foreach ($classtypeName as $k => $value) {
                                        if ($query1[0] !== $value['id']) {
                                            $k1[] = $k;
                                        }
                                    }
                                    $primaryClassName = ucfirst($classtypeName[$k1[0]]['name'] ?? '') . '+' . ucfirst($classtypeName[$k1[1]]['name'] ?? '');
                                } elseif ($classCount === 2) {
                                    $primaryClassName = ucfirst($classtypeName[0]['name'] ?? '');
                                    if ($query1[0] === ($classtypeName[0]['id'] ?? null)) {
                                        $primaryClassName = ucfirst($classtypeName[1]['name'] ?? '');
                                    }
                                } elseif ($classCount === 1 && $query1[0] !== 16) {
                                    $primaryClassName = ucfirst($classtypeName[0]['name'] ?? '');
                                }
                                ?>
                                <div class="single-product">
                                    <div class="product-image pos-rel">
                                        <a href="product-detail.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&product_id=<?= (int)$product['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>">
                                            <?php
                                            $images = $homePage->image('product', $product['product_code']);
                                            if (empty($images)) {
                                                ?>
                                                <img src="asset/image/logo/logo-square.png" alt="No Image"  style="background-color: #f2f3f5;">
                                            <?php
                                            } else {
                                                ?>
                                                <img src="asset/image/product/<?= htmlspecialchars($images[0]['image']); ?>" alt="<?= htmlspecialchars($product['product_name']); ?>" width="220" height="245" style="background-color: #f2f3f5;">
                                            <?php } ?>
                                        </a>
                                    </div>
                    
                                    <div class="product-desc">
                                        <span class="price-now"><?= htmlspecialchars($categoryData['cat_name'] ?? ''); ?></span>
                                        <div class="product-name">
                                            <a href="product-detail.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&product_id=<?= (int)$product['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>">
                                                <?= htmlspecialchars($product['product_name']); ?>
                                            </a>
                                        </div>
                                        <div class="product-price">
                                            <?php if ($product['price'] === $product['discount'] || $product['discount'] == 0) { ?>
                                                <span class="price-now"><?= htmlspecialchars($currency ?? '$'); ?><?= htmlspecialchars($product['price']); ?></span>
                                            <?php } else { ?>
                                                <span class="price-now"><?= htmlspecialchars($currency ?? '$'); ?><?= htmlspecialchars($product['discount']); ?></span>
                                                <span class="price-old"><?= htmlspecialchars($currency ?? '$'); ?><?= htmlspecialchars($product['price']); ?></span>
                                            <?php } ?>
                    
                                            <?php
                                            if (!empty($product['price']) && !empty($product['discount']) && $product['discount'] < $product['price']) {
                                                $off = $homePage->calculateDiscountPercentage($product['price'], $product['discount']);
                                                ?>
                                                <span class="product-sticker discount" id="modelPer<?= htmlspecialchars($randomValue ?? '') . (int)$product['id']; ?>"><?= htmlspecialchars($off); ?>%</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>

                  </div>
               </div>
               
            </div>
         </div>
      </div>
      <!-- shop main area end  -->







   </main>

   <?php include ('includes/footer.php'); ?>