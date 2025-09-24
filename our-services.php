<?php
  include_once "include/header.php";
  ?>

<style>
    .service-card__button {
    display: inline-block;
    padding: 10px 20px;
    color: #2f3d8f;
    font-weight:bold;
    background-color:#fff;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.service-card__button:hover {
    background-color: #fff;
}

</style>
<main>

    <!-- Banner area start here -->
    <section class="banner-area bg-image paralax__animation" data-background="assets/images/banner/banner-bg.png">
    <video autoplay="" muted="" loop="" id="background-video">
      <source src="assets/images/banner/banner4.o.mp4" type="video/mp4">
    </video>
    <div class="overlay"></div>
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-7 center">
          <div class="section-header">
            <h5 class=" wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1000ms"
              style="visibility: visible; animation-duration: 1000ms; animation-delay: 0ms; animation-name: fadeInUp;">
              Get started with us
            </h5>
            <h2 class="text-white wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms"
              style="visibility: visible; animation-duration: 1000ms; animation-delay: 200ms; animation-name: fadeInUp;">
              Your brand, our
              expertise
            </h2>
            <p class="text-white wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1000ms"
              style="visibility: visible; animation-duration: 1000ms; animation-delay: 400ms; animation-name: fadeInUp;">
              Power your business with T SOFT TECH, ensuring potential <br> customers know what’s important quickly.
            </p>
            <div class="d-flex align-items-center gap-4 mt-40 wow fadeInDown" data-wow-delay="200ms"
              data-wow-duration="1000ms"
              style="visibility: visible; animation-duration: 1000ms; animation-delay: 200ms; animation-name: fadeInDown;">
              <a href="contact-us.php" class="btn-one">Let’s Talk<i
                  class="fa-regular fa-circle-arrow-right ml-10"></i></a>

            </div>
          </div>
        </div>
        <div class="col-lg-5 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1000ms"
          style="visibility: visible; animation-duration: 1000ms; animation-delay: 200ms; animation-name: fadeInLeft;">
          <div class="contact__form">
            <h3 class="text-capitalize mb-30 text-center">
              get a free consultation with marketing our Expert
            </h3><form action="send_email.php" method="POST">
  <div class="row g-3">
    <div class="col-6">
      <input type="text" name="name" placeholder="Name*" required>
    </div>
    <div class="col-6">
      <input type="email" name="email" placeholder="Email Address*" required>
    </div>
  </div>
  <div class="row g-3">
    <div class="col-6">
      <input type="text" name="phone" placeholder="Phone Number*" required>
    </div>
    <div class="col-6">
      <select name="service" id="service" required>
        <option value="" disabled selected>Select Service</option>
        <option value="web-designing">Web Designing</option>
        <option value="web-development">Web Development</option>
        <option value="app-development">App Development</option>
        <option value="digital-marketing">Digital Marketing</option>
        <option value="Bulk SMS">Bulk SMS</option>
        <option value="Bulk Database">Bulk Database</option>
        

      </select>
    </div>
  </div>
  <textarea name="message" id="message" placeholder="Message" required></textarea>
  <button class="btn-one transition">
    Submit<i class="fa-regular fa-circle-arrow-right ml-10"></i>
  </button>
</form>

          </div>
        </div>
      </div>
    </div>
  </section>
    <!-- Banner area end here -->

    <section class="service_wrap pt-140 pb-140">
        <div class="container">
            <div class="row justify-content-center">


                <div class="col-md-4 mb-4">
                    <div class="card service-card shadow p-2">
                        <div class="service-card__icon">
                            <img src="assets/images/service/smss.jpg" alt="Web Design Icon" class="img-fluid">
                        </div>
                        <div class="service-card_content p-4">
                            <h3 class="service-card__title">Bulk SMS</h3>
                            <p class="service-card__description mt-2">
                                Your message deserves to be heard! Click to explore instant Bulk SMS solutions. 
                            </p>
                     <a href="bulk-sms.php" class="service-card__button d-inline-flex align-items-center mt-3">
    Know More <i class="fa-regular fa-arrow-right ms-2"></i>
</a>
                        </div>
                    </div>
                </div>

                  <div class="col-md-4 mb-4">
                    <div class="card service-card shadow p-2">
                        <div class="service-card__icon">
                            <img src="assets/images/service/bdb.jpg" alt="Web Design Icon" class="img-fluid">
                        </div>
                        <div class="service-card_content p-4">
                            <h3 class="service-card__title">Bulk Database</h3>
                            <p class="service-card__description mt-2">
                               Unlock the power of data! Click to access targeted bulk databases today.
                            </p>
        <a href="bulk-sms.php" class="service-card__button d-inline-flex align-items-center mt-3">
    Know More <i class="fa-regular fa-arrow-right ms-2"></i>
</a>
                        </div>
                    </div>
                </div>



                <div class="col-md-4 mb-4">
                    <div class="card service-card shadow p-2">
                        <div class="service-card__icon">
                            <img src="assets/images/service/website22.jpg" alt="Web Design Icon" class="img-fluid">
                        </div>
                        <div class="service-card_content p-4">
                            <h3 class="service-card__title">Website Designing</h3>
                            <p class="service-card__description mt-2">
                               First impressions matter—create stunning designs! Click to transform your website now.
                            </p>
                                                       <a href="website-designing.php" class="service-card__button d-inline-flex align-items-center mt-3">
    Know More <i class="fa-regular fa-arrow-right ms-2"></i>
</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card shadow p-2">
                        <div class="service-card__icon">
                            <img src="assets/images/service/website-development.jpg" alt="Web Design Icon"
                                class="img-fluid">
                        </div>
                        <div class="service-card_content p-4">
                            <h3 class="service-card__title">Website Development</h3>
                            <p class="service-card__description mt-2">
                              Build the website your business deserves! Click to start your journey with us.
                            </p>
                     <a href="website-development.php" class="service-card__button d-inline-flex align-items-center mt-3">
    Know More <i class="fa-regular fa-arrow-right ms-2"></i>
</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card shadow p-2">
                        <div class="service-card__icon">
                            <img src="assets/images/service/seo.jpg" alt="Web Design Icon" class="img-fluid">
                        </div>
                        <div class="service-card_content p-4">
                            <h3 class="service-card__title">Search Engine Optimization</h3>
                            <p class="service-card__description mt-2">
                                Get found online, grow your business! Click to boost your search rankings today.
                            </p>
                                                       <a href="search-engine-optimization.php" class="service-card__button d-inline-flex align-items-center mt-3">
    Know More <i class="fa-regular fa-arrow-right ms-2"></i>
</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card shadow p-2">
                        <div class="service-card__icon">
                            <img src="assets/images/service/smo.jpg" alt="Web Design Icon" class="img-fluid">
                        </div>
                        <div class="service-card_content p-4">
                            <h3 class="service-card__title">Social Media Marketing</h3>
                            <p class="service-card__description mt-2">
                            Turn followers into customers! Click to master Social Media Marketing now.
                            </p>
                           <a href="social-media-marketing.php" class="service-card__button d-inline-flex align-items-center mt-3">
    Know More <i class="fa-regular fa-arrow-right ms-2"></i>
</a>

                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card shadow p-2">
                        <div class="service-card__icon">
                            <img src="assets/images/service/google-ads.jpg" alt="Web Design Icon" class="img-fluid">
                        </div>
                        <div class="service-card_content p-4">
                            <h3 class="service-card__title">Google Ads</h3>
                            <p class="service-card__description mt-2">
                               More clicks, more customers! Click to power up your ads with Google Ads.
                            </p>
                            <a href="google-ads.php" class="service-card__button d-inline-flex align-items-center mt-3">
    Know More <i class="fa-regular fa-arrow-right ms-2"></i>
</a>

                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card shadow p-2">
                        <div class="service-card__icon">
                            <img src="assets/images/service/facebook-ads.jpg" alt="Web Design Icon" class="img-fluid">
                        </div>
                        <div class="service-card_content p-4">
                            <h3 class="service-card__title">facebook Ads</h3>
                            <p class="service-card__description mt-2">
                              Engage. Inspire. Convert. Click to create winning campaigns with Facebook Ads.
                            </p>
                            <a href="facebook-ads.php" class="service-card__button d-inline-flex align-items-center mt-3">
    Know More <i class="fa-regular fa-arrow-right ms-2"></i>
</a>
                            
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card shadow p-2">
                        <div class="service-card__icon">
                            <img src="assets/images/service/mobile-app.jpg" alt="Web Design Icon" class="img-fluid">
                        </div>
                        <div class="service-card_content p-4">
                            <h3 class="service-card__title">LinkedIn Marketing</h3>
                            <p class="service-card__description mt-2">
                               Network smarter, grow faster! Click to explore LinkedIn Marketing solutions.
                               Clear, motivational, and designed to drive action!

                            </p>
                              <a href="mobile-app-development.php" class="service-card__button d-inline-flex align-items-center mt-3">
    Know More <i class="fa-regular fa-arrow-right ms-2"></i>
</a>
                        </div>
                    </div>
                </div>
               
            </div>
        </div>
    </section>

</main>

<?php
  include_once "include/footer.php";
  ?>