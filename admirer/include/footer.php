<!--Confirm box-->
<div class="modal fade" id="alertBox">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <input type="hidden" class="close" id="closeModelBox" data-dismiss="modal" />
            </div>
            <div class="modal-body">
                <img src="assets/images/alertimg.png" alt="alertinfo">
                <div id="descrip">
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary btn-rounded btn-icon-right" data-dismiss="modal">Ok</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="confirmModal" style="display: none; z-index: 1050;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-img">
                <img src="assets/images/alertimg.png" alt="alertinfo">
            </div>
            <div class="modal-body" id="confirmMessage">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btn-rounded btn-icon-right" id="confirmOk">Ok</button>
                <button type="button" class="btn btn-primary btn-rounded btn-icon-right" id="confirmCancel">Cancel</button>
            </div>
        </div>
    </div>
</div>


<!-- jn -->
<div class="modal fade" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog" style="transform: translate(0);">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="showItems">
                ...
            </div>
            <div class="modal-footer">
                <a type="button" class="btn btn-secondary" href="index.php">Browse More</a>
                <a type="button" class="btn btn-primary" id="modalProceedBtn" href="checkout.php">Proceed wihtout these</a>
            </div>
        </div>
    </div>
</div>

<div id="snackbarDefaultNew"></div>

<footer class="footer">
    <div class="container">
        <div class="footer-middle">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <?php
                    //show logo
                    $logo = $homePage->logo();
                    ?>
                    <a href="index.php" class="logo-footer widget-title">
                        <img src="asset/image/logo/<?= $logo['logo'] ?>" alt="logo-footer" width="154" height="43">
                    </a>
                    <div class="widget-body">
                        <?php $aboutus = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM aboutus WHERE id = '1'"))['aboutus']; ?>
                        <p><?= substr($aboutus, 0, 195); ?></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="widget ml-lg-4">
                        <h4 class="widget-title">My Account</h4>
                        <ul class="widget-body">
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="contact.php">Contact Us</a></li>
                            <li><a href="faq.php">FAQ</a></li>
                            <li><a href="return-refund.php">Return Refund</a></li>
                            <li><a href="privacy-and-policy.php">Privacy Policy</a></li>
                            <li><a href="term-and-condition.php">Terms &amp; Condition</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="widget ml-lg-4">
                        <h4 class="widget-title">Shop by Category</h4>
                        <ul class=" widget-body">
                            <?php
                            // show menu
                            //print_r($homePage->menu());
                            $ab = 1;
                            foreach ($homePage->menu() as $mainMenu) {
                                if ($mainMenu['subMenu'] == 0) {
                            ?>
                                    <li><a href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&<?= $mainMenu['condition']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $mainMenu['cat_name']; ?></a></li>
                                <?php } else { ?>
                                    <li>
                                        <a href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&<?= $mainMenu['condition']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $mainMenu['cat_name']; ?><span class="toggle-btn"></span></a>
                                        <ul>
                                            <?php
                                            foreach ($mainMenu['subMenu'] as $subMenu) {
                                            ?>
                                                <li><a href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=subcat_id@<?= $subMenu['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $subMenu['sub_cat_name']; ?></a></li>
                                            <?php } ?>
                                        </ul>
                                    </li>
                            <?php }
                                if ($ab == 4) {
                                    break;
                                }
                                $ab++;
                            } ?>
                            <li class="dropdown cart-dropdown type2 off-canvas mr-0 mr-lg-2">
                                <a href="javascript:;" class="cart-toggle label-block link b-category">View More</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="widget widget-info">
                        <h4 class="widget-title">Contact Info</h4>
                        <ul class="widget-body">
                            <li>
                                <label>Phone:</label>
                                <a href="tel:<?= $homePage->contactInfo('phone'); ?>"><?= $homePage->contactInfo('phone'); ?></a>,
                                <a href="tel:<?= $homePage->contactInfo('telephone'); ?>"><?= $homePage->contactInfo('telephone'); ?></a>
                            </li>

                            <li>
                                <label>Email:</label>
                                <a href="mailto:<?= $homePage->contactInfo('email'); ?>"><?= $homePage->contactInfo('email'); ?></span></a>
                            </li>
                            <li>
                                <label>Address:</label>
                                <a href="javascript:void(0)"><?= $homePage->contactInfo('address'); ?></a>
                            </li>
                            <div0 class="social-links">
                                <?php
                                // Show social media
                                $social = $homePage->socialMedia();
                                if (!empty($social)) {
                                    foreach ($social as $value) {
                                ?>
                                        <a href="<?= $value['url'] ?>" class="social-link" title="<?= $value['name'] ?>" target="_blank"><i class="<?= $value['icon'] ?>"></i></a>
                                <?php
                                    }
                                }
                                ?>
                    </div>
                    </ul>
                </div>
            </div>
        </div>
        <!-- footer bottom -->
        <div class="footer-bottom">
            <div class="footer-left">
                <p class="copyright">Copyright &copy; 2023. All Rights Reserved by <a href="index.php">Gogo Shoppers</a></p>
            </div>
            <div class="footer-right">
                <figure class="payment">
                    <img src="assets/images/payment.png" alt="payment" width="159" height="29">
                </figure>
            </div>
        </div>
    </div>
</footer>
</div>
<div class="mobile-menu-wrapper">
    <div class="mobile-menu-overlay">
    </div>
    <a class="mobile-menu-close" href="#"><i class="d-icon-times"></i></a>
    <div class="mobile-menu-container scrollable">
        <ul class="mobile-menu mmenu-anim">
            <li>
                <a href="index.php">Home</a>
            </li>
            <li>
                <a href="about.php">About Us</a>
            </li>
            <li>
                <a href="javascript:;" class="active">Categories</a>
                <ul>
                    <?php
                    foreach ($homePage->menu() as $mainMenu) {
                        if ($mainMenu['subMenu'] == 0) {
                    ?>
                            <li><a href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&<?= $mainMenu['condition']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $mainMenu['cat_name']; ?></a></li>
                        <?php } else { ?>
                            <li class="with-ul">
                                <a for="sub-<?= $mainMenu['id']; ?>" href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&<?= $mainMenu['condition']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $mainMenu['cat_name']; ?></a>
                                <ul>
                                    <?php foreach ($mainMenu['subMenu'] as $subMenu) { ?>
                                        <li><a href="listing.php?<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>&id=subcat_id@<?= $subMenu['id']; ?>&<?= $homePage->generateToken(40); ?>=<?= $homePage->generateToken(40); ?>"><?= $subMenu['sub_cat_name']; ?></a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>

                    <?php }
                    } ?>
                </ul>
            </li>

            <li>
                <a href="faq.php">FAQs</a>
            </li>
            <?php
            if (USER::isLoggedIn()) {
                $wishListUrl = 'wishlist.php';
                $onClickFunction = '';
            } else {
                $wishListUrl = 'javascript:void(0);';
                $onClickFunction = 'onClick="userNotLoginAlert()"';
            }
            ?>
            <li>
                <a href="<?= $wishListUrl ?? '' ?>" <?= $onClickFunction ?>>Wishlist</a>
            </li>
            <li>
                <a href="contact.php">Contact Us</a>
            </li>
        </ul>

    </div>
</div>

<div class="halo-sticky-toolbar-mobile">
    <div class="bottom-bar">
        <ul class="bottom-bar--list">
            <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
            <?php
            if (USER::isLoggedIn()) {
                $wishListUrl = 'wishlist.php';
                $onClickFunction = '';
            } else {
                $wishListUrl = 'javascript:void(0);';
                $onClickFunction = 'onClick="userNotLoginAlert()"';
            }
            ?>
            <li><a href="<?= $wishListUrl ?? '' ?>" <?= $onClickFunction ?>><i class="fa fa-heart"></i> Wishlist</a></li>
            <li><a href="javascript:;" class="mobile-menu-toggle hn"><i class="fa fa-th-list"></i> Categories</a></li>
            <?php if (USER::isLoggedIn()) { ?>
                <li><a href="dashboard.php"><i class="fa fa-user"></i> <?= $user->headerUser(); ?></a></li>
            <?php } else { ?>
                <li><a href="account.php"><i class="fa fa-user"></i> Account</a></li>
            <?php } ?>
            <li><a href="combo_products.php"><img src="assets/images/combo-mobile.png"> Combo</a></li>
        </ul>
    </div>
</div>

<!-- scroll to top -->
<a id="scroll-top" href="#top" title="Top" role="button" class="scroll-top"><i class="d-icon-arrow-up"></i></a>
<script type="text/javascript">
    var max = 0;
</script>

<div id="snackbar">Product Added to cart...</div>
<div id="snackbar1">Product Added to Wishlist...</div>
<div id="snackbarDefault">Error Occur...</div>

<script type="text/javascript">
    var currentPage = '<?= $currentPage ?>';
    var currency = '<?= $currency; ?>';
</script>
<!--Jquery 1.12.4-->
<script src="https://code.jquery.com/jquery-latest.js"></script>

<!--Popper-->
<script src="js/popper.min.js"></script>

<!--Imagesloaded-->
<script src="js/imagesloaded.pkgd.min.js"></script>
<!--Isotope-->
<script src="js/isotope.pkgd.min.js"></script>
<!--Ui js-->
<script src="js/jquery-ui.min.js"></script>
<!--Countdown-->
<script src="js/jquery.countdown.min.js"></script>
<!--Counterup-->
<script src="js/jquery.counterup.min.js"></script>
<!--ScrollUp-->
<script src="js/jquery.scrollUp.min.js"></script>
<!--Chosen js-->
<script src="js/chosen.jquery.js"></script>
<!--Meanmenu js-->
<script src="js/jquery.meanmenu.min.js"></script>
<!--Instafeed-->
<script src="js/instafeed.min.js"></script>
<!--EasyZoom-->
<script src="js/easyzoom.min.js"></script>
<!--Fancybox-->
<script src="js/jquery.fancybox.pack.js"></script>
<!--Nivo Slider-->
<script src="js/jquery.nivo.slider.js"></script>
<!--Waypoints-->
<script src="js/waypoints.min.js"></script>
<!--Carousel-->
<script src="js/owl.carousel.min.js"></script>
<!--Slick-->
<script src="js/slick.min.js"></script>
<!--Wow-->
<script src="js/wow.min.js"></script>
<!--Plugins-->
<script src="js/plugins.js"></script>
<!--Main Js-->
<script src="js/main.js"></script>



<script src="js/image-uploader.min.js"></script>

<script src="record-process/js/record-process.js"></script>
<!--<script src="js/checkout.js"></script>-->
<script type="text/javascript" src="js/themejs/addtocart.js"></script>
<script src="assets/js/sweetalert2.min.js"></script>

<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/sticky/sticky.min.js"></script>
<script src="assets/vendor/parallax/parallax.min.js"></script>
<script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="assets/vendor/elevatezoom/jquery.elevatezoom.min.js"></script>
<script src="assets/vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="assets/vendor/owl-carousel/owl.carousel.min.js"></script>
<script src="assets/vendor/nouislider/nouislider.min.js"></script>
<script src="assets/vendor/photoswipe/photoswipe.min.js"></script>
<script src="assets/vendor/photoswipe/photoswipe-ui-default.min.js"></script>
</script>
<script src="assets/js/main.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>


<script>
    $(document).ready(function() {
        $(".toggle").click(function() {
            $(".ks-sidebar").toggleClass("close")
        });
    });
    $(document).ready(function() {
        $(".ks-close").click(function() {
            $(".ks-sidebar").toggleClass("close")
        });
    });

    // click outside
    $(document).mouseup(function(e) {
        var container = $(".ks-sidebar");
        if (!container.is(e.target) && container.has(e.target).length === 0) {
            $(".ks-sidebar").removeClass("close")
        }
    });
    // address checkbox 
    $(document).ready(function() {
        $("#different-address").click(function() {
            $(".address-check-box").toggleClass("ks-class")
        });
    });
    $(document).ready(function() {
        $(".search_icon_mob").click(function() {
            $(".header-search").addClass("srch-block")
        });
        $(".close_btn_mobile").click(function() {
            $(".header-search").removeClass("srch-block")
        });
    });
</script>
<script>
    var currency = '<?= $currency; ?>';

    function userNotLoginAlert() {
        Swal.fire({
            title: 'You are not logged in!',
            text: "Please log in to continue.",
            icon: "warning",
            buttons: ["Cancel", "Log in"],
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "./account.php?";
            }
        });
    }
</script>
<script>
    function openOrderTabSection() {
        $('#my_order_tab_li').addClass('active');
        $("#my_order_tab").click();
    }

    var urlParams = new URLSearchParams(window.location.search);
    var trackorderParam = urlParams.get('trackorder');
    if (trackorderParam === 'y') {

        Swal.fire({
            title: 'TRACK YOUR ORDER',
            html: "<h5>Order Track Instruction</h5><ul><li>1 .Open the 'Orders' tab. If you're not sure where it is, please locate and click on the 'Orders' tab.</li><li>2. If you have purchased a product, a list of products will be displayed. Find the product that you want to track.</li><li>3. Click on the product that you want to track.</li></ul>",
            showCancelButton: false,
            showConfirmButton: true,
            onOpen: function() {
                Swal.showLoading()
            }
        }).then(function() {
            openOrderTabSection();
        });
        // Get the current URL
        const currentUrl = window.location.href;
        // Remove the "trackorder" parameter from the query string
        const updatedUrl = currentUrl.replace(/[\?&]trackorder=y/, '');
        // Replace the current URL with the updated URL
        history.replaceState(null, null, updatedUrl);
    }
</script>

<script>
    $(document).ready(function() {

        $(document).on('click', ".qtycplus", function(e) {
            // Stop acting like a button
            e.preventDefault();
            // Get the field name
            fieldName = $(this).attr('field');
            var id = ($(this).attr('id')).split('_')[1];

            // Get its current value
            var currentVal = parseInt($('#qtyc_' + id).val());
            var max = parseInt($('#qtyc_' + id).attr('max'))
            var min = parseInt($('#qtyc_' + id).attr('min'))
            // If is not undefined
            if (!isNaN(currentVal) && currentVal < max) {
                // Increment
                $('#qtyc_' + id).val(currentVal + 1);
                changeComboItemQuantity(id, $('#qtyc_' + id).val());
            }
        });
        // This button will decrement the value till 0
        $(document).on('click', ".qtycminus", function(e) {
            // Stop acting like a button
            e.preventDefault();
            var id = ($(this).attr('id')).split('_')[1];

            // Get the field name
            fieldName = $(this).attr('field');
            // Get its current value
            var currentVal = parseInt($('#qtyc_' + id).val());
            var min = parseInt($('#qtyc_' + id).attr('min'))
            // If it isn't undefined or its greater than 0
            if (!isNaN(currentVal) && currentVal > min) {
                // Decrement one
                $('#qtyc_' + id).val(currentVal - 1);
                changeComboItemQuantity(id, $('#qtyc_' + id).val());

            }
        });
    });
</script>


</body>

</html>