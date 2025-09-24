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

   <!-- footer area start  -->
   <footer data-background="" class="footer1-bg">
      <section class="footer-area footer-area1 footer-area1-bg pt-50 pb-10">
         <div class="container">
            <div class="row">
               <div class="col-lg-5 col-md-6 col-sm-6">
                  <div class="footer-widget footer1-widget footer1-widget1 ">
                     <div class="footer-company-section">
                        <div class="header-logo header1-logo">
                           <a href="index.php" class="logo-bl"><img src="assets/img/logo/logo.png"
                           alt="logo-img" class="footer-about-logo"></a>
                        </div>
                        <p class="footer-company-content">Admirer is your one-stop destination for all things love and romance. Inspired by the spirit of Valentine’s Day, we bring you gifts that help you celebrate special moments with your loved ones. Let Admirer be a part of your journey to cherish and celebrate love every day! ❤️</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-2 col-md-6 col-sm-6 mt-lg-4 mt-0" >
                  <div class="footer-widget footer1-widget footer1-widget4 ">
                     <div class="footer-widget-title">
                        <h4 class="mt-lg-4 mt-4" style="color:#494646;">Our Company</h4>
                     </div>
                     <ul>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                           
                           <?php if (USER::isLoggedIn()) { ?>
                            <li><a href="dashboard.php">Dashboard</a></li> 
                            <?php } else {?>
                            <li><a href="account.php">Sign In</a></li>
                            <?php } ?>
                        
                        <!-- <li><a href="#">World Media Partner</a></li>
                        <li><a href="#">Become an Agent</a></li>
                        <li><a href="#">Refund Policy</a></li> -->
                     </ul>
                  </div>
               </div>
               <div class="col-lg-2 col-md-6 col-sm-6 mt-lg-4 mt-0 mb-4">
                  <div class="footer-widget footer1-widget footer1-widget3">
                     <div class="footer-widget-title">
                        <h4 class="mt-lg-4 mt-4" style="color:#494646;">Policies</h4>
                     </div>
                     <ul>
                        <li><a href="privacy.php" class="text-btn">Privacy Policy</a></li>
                        <li><a href="terms.php" class="text-btn">Terms & Conditions</a></li>
                        <li><a href="return.php">Return & Refund Policy</a></li>
                        <li><a href="faq.php">FAQ</a></li>
                     </ul>
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 mt-lg-2 mt-0">
                  <div class="copyright-area copyright1-area">
                     <!--<div class="container">-->
                        <div class="copyright1-inner">
                           <div class="copyright-text copyright1-text">
                              Copyright by <a href="https://tsofttech.co/">T SOFT TECH</a>. All Rights Reserved
                           </div>
                           <div class="social-wrapper">
                              <p>Follow Us:</p>
                              <div class="social__links">
                                 <ul>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
                                 </ul>
                              </div>
                           </div>
                        </div>
                     </div>
                  <!--</div>-->
               </div>
               
               
            </div>
         </div>
      </section>
      <div class="foot-text">
          Company Name: AlphaBTtechnology | CIN: 1234567890 | Regd. Office Address: Noida | Contact no. +91 − 1234567890 | E-mail: info@demo.in
      </div>
   </footer>
   <!-- footer area end  -->

   <!-- pre loader area start -->
   <div id="loading">
      <div id="loading-center">
         <div id="loading-center-absolute">
            <div class="loading-icon text-center d-flex flex-column align-items-center justify-content-center">
               <img class="loading-logo" src="assets/img/logo/preloader.svg" alt="img">
            </div>
         </div>
      </div>
   </div>
   <!-- pre loader area end -->

   <!-- back to top start -->
   <div class="progress-wrap">
      <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
         <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
      </svg>
   </div>
   <!-- back to top end -->


   <!-- JS here -->
   <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
   <script src="assets/js/bootstrap.bundle.min.js"></script>
   <script src="assets/js/meanmenu.js"></script>
   <script src="assets/js/swiper-bundle.min.js"></script>
   <script src="assets/js/owl.carousel.min.js"></script>
   <script src="assets/js/magnific-popup.min.js"></script>
   <script src="assets/js/parallax.min.js"></script>
   <script src="assets/js/backToTop.js"></script>
   <script src="assets/js/jquery-ui-slider-range.js"></script>
   <script src="assets/js/nice-select.min.js"></script>
   <script src="assets/js/counterup.min.js"></script>
   <script src="assets/js/ajax-form.js"></script>
   <script src="assets/js/wow.min.js"></script>
   <script src="assets/js/isotope.pkgd.min.js"></script>
   <script src="assets/js/imagesloaded.pkgd.min.js"></script>
   <script src="assets/js/main.js"></script>
    <!-- JS Scripts here -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script type="text/javascript">

    $(document).ready(function () {
      $(".slick-slider").slick({
        slidesToShow: 6,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2000,
        dots: true,
        arrows: false,
        responsive: [
      {
        breakpoint: 1024, // For tablets and below
        settings: {
          slidesToShow: 4, // Show 3 slides
          slidesToScroll: 1
        }
      },
      {
        breakpoint: 768, // For mobile screens
        settings: {
          slidesToShow: 2, // Show 2 slides
          slidesToScroll: 1
        }
      },
      {
        breakpoint: 480, // For very small screens
        settings: {
          slidesToShow: 2, // Show 1 slide
          slidesToScroll: 1
        }
      }
    ]
      });
    });

    $(document).ready(function () { 
  $(".slick-slider-product").slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 2000,
    dots: false,
    arrows: true,
    prevArrow: '<div class="custom-arrow"><button class="custom-prev"><i class="fas fa-chevron-left" style="font-size:20px"></i></button></div>',
    nextArrow: '<div class="custom-arrow"><button class="custom-next"><i class="fas fa-chevron-right" style="font-size:20px"></i></button></div>',
    responsive: [
      {
        breakpoint: 1024, // For tablets and below
        settings: {
          slidesToShow: 3, // Show 3 slides
          slidesToScroll: 1
        }
      },
      {
        breakpoint: 768, // For mobile screens
        settings: {
          slidesToShow: 2, // Show 2 slides
          slidesToScroll: 1
        }
      },
      {
        breakpoint: 480, // For very small screens
        settings: {
          slidesToShow: 2, // Show 1 slide
          slidesToScroll: 1
        }
      }
    ]
  });
});

  </script>
  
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