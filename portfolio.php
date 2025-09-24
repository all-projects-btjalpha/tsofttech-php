<?php
  include_once "include/header.php";
  ?>


<main>

    <!-- Banner area start here -->
    <!--<section class="banner-inner-area pt-160 pb-80 bg-image" data-background="assets/images/bg/banner-inner.png">
        <!---<div class="container">
            <!---<div class="banner-inner__content">
               <!-- <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1000ms"><a href="index.php">Home</a> /
                    <span> Portfolio</span></h5>
                <h2 class="text-white wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">Our Portfolio</h2>
            </div>
        </div>
    </section>--->
    <!-- Banner area end here -->
    <br>
    <br>
    <section class="portfolio-section pt-80 pb-80">
        </br>
        <div class="container">
            <!-- <h2 class="text-center mb-5">Our Portfolio</h2> -->
            <div class="row g-4">
                <!-- Portfolio Item 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item" data-bs-toggle="modal" data-bs-target="#portfolioModal1">
                        <img src="assets/images/portfolio/p4.png" alt="Website 1" class="img-fluid rounded">
                    </div>
                </div>
                <!-- Portfolio Item 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item" data-bs-toggle="modal" data-bs-target="#portfolioModal2">
                        <img src="assets/images/portfolio/D.png" alt="Website 2" class="img-fluid rounded">
                    </div>
                </div>
                <!-- Portfolio Item 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item" data-bs-toggle="modal" data-bs-target="#portfolioModal3">
                        <img src="assets/images/portfolio/p3.png" alt="Website 3" class="img-fluid rounded">
                    </div>
                </div>
                <!-- Portfolio Item 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item" data-bs-toggle="modal" data-bs-target="#portfolioModal4">
                        <img src="assets/images/portfolio/p5.png" alt="Website 3" class="img-fluid rounded">
                    </div>
                </div>
                <!-- Portfolio Item 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item" data-bs-toggle="modal" data-bs-target="#portfolioModal5">
                        <img src="assets/images/portfolio/p6.png" alt="Website 3" class="img-fluid rounded">
                    </div>
                </div>
                <!-- Portfolio Item 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="portfolio-item" data-bs-toggle="modal" data-bs-target="#portfolioModal6">
                        <img src="assets/images/portfolio/just2.png" alt="Website 3" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modals -->
    <div class="modal fade" id="portfolioModal1" tabindex="-1" >
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Our Portfolio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="assets/images/portfolio/p4.png" alt="Website 1 Full View" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="portfolioModal2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Our Portfolio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="assets/images/portfolio/D.png" alt="Website 2 Full View" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="portfolioModal3" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Our Portfolio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="assets/images/portfolio/p3.png" alt="Website 3 Full View" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
      <div class="modal fade" id="portfolioModal4" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Our Portfolio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="assets/images/portfolio/p5.png" alt="Website 3 Full View" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="portfolioModal5" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Our Portfolio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="assets/images/portfolio/p6.png" alt="Website 3 Full View" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="portfolioModal6" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Our Portfolio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="assets/images/portfolio/just2.png" alt="Website 3 Full View" class="img-fluid">
                </div>
            </div>
        </div>
    </div>




</main>

<?php
  include_once "include/footer.php";
  ?>