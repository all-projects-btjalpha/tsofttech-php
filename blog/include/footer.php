<style>
  .footer-area {
    background-color: midnightblue; /* Midnight blue color */
  }
</style>

<!-- Footer area start here -->
<footer class="footer-area footer-bg bg-image" data-background="assets/images/bg/footer-bg.png">
  <div class="footer__main-wrp">
    <div class="container">
      <div class="footer__wrp pt-140 pb-90">
        <div class="row g-4 justify-content-between">
          <div class="col-lg-4 col-sm-6 wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1000ms">
            <div class="footer__item">
              <a href="index.php" class="logo mb-20">
                <img src="assets/images/logo/logo (3).png" alt="T Soft Tech Logo" style="width: 200px; height: auto; display: block; margin: 0 auto;">
              </a>
              <p>
               we’re passionate about helping businesses grow with tailored digital solutions driving success, boosting engagement, and building your online presence.
              </p>
              <div class="social-icon mt-20">
                <a href="https://www.facebook.com/profile.php?id=61566789585595"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/tsofttech/"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://www.linkedin.com/company/105522447/"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="https://wa.me/918287544749?text=Hello%20and%20welcome!%20Thank%20you%20for%20reaching%20out%20to%20us.%20How%20can%20we%20assist%20you%20today%3F"><i class="fa-brands fa-whatsapp"></i></a>
              </div>
            </div>
          </div>
          <div class="col-lg-2 col-sm-6 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
            <div class="footer__item">
              <h4 class="title mb-20 text-white">Company</h4>
              <ul class="link">
                <li>
                  <a href="index.php">Home</a>
                </li>
                <li>
                  <a href="about-us.php">About Us</a>
                </li>
                <li>
                  <a href="our-services.php">Services</a>
                </li>
                <li>
                  <a href="blog.php">Blog</a>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-lg-2 col-sm-6 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1000ms">
            <div class="footer__item">
              <h4 class="title mb-20 text-white">Support</h4>
              <ul class="link">
                <li>
                  <a href="contact-us.php">Contact Us</a>
                </li>
                <li>
                  <a href="privacy.php">Privacy Policy</a>
                </li>
                <li>
                  <a href="terms.php">Terms Conditions</a>
                </li>

              </ul>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="600ms" data-wow-duration="1000ms">
            <div class="footer__item">
              <div class="newsletter">
    <form id="subscribeForm" method="POST" action="subscribe.php">
    <input type="email" name="email" placeholder="Enter your email" required />
    <button type="submit">
        <i class="fa-regular fa-circle-arrow-right"></i> Subscribe
    </button>
</form>

</div>

              <p class="mt-4">
                We will send you weekly updates for your better Product
                management.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer__copytext">
    <p class="wow fadeInDown" data-wow-delay="400ms" data-wow-duration="1000ms">
      &copy; All Copyright 2024 by
      <a href="index.php" class="secondary-hover">T SOFT TECH</a>
    </p>
  </div>
</footer>
<!-- Footer area end here -->

<!-- social-icon -->
<div class="sticky-icon">
  <a href="https://tsofttech.co/leading-bulksms/index.php" class="Twitter">
    <i class="fas fa-envelope" style="color: #000030;"></i>
    <p> BulkSMS </p>
  </a>
  <a href="https://wa.me/+918287544749" target="_blank" class="Youtube">
    <i class="fab fa-whatsapp" style="color: #15b946;"></i>
    <p>Whatsapp</p>
  </a>
  <a href="tel:+918287544749" class="Facebook">
    <i class="fas fa-phone" style="color: #2C80D3;"></i>
    <p>Enquiry Now</p>
  </a>
</div>

<!-- Back to top btn area start here -->
<button class="btn-backToTop">
  <i class="fa-solid fa-chevron-up"></i>
</button>
<!-- Back to top btn area end here -->

<!-- Jquery 3. 7. 1 Min Js -->
<script src="assets/js/jquery-3.7.1.min.js"></script>
<!-- Bootstrap min Js -->
<script src="assets/js/bootstrap.min.js"></script>
<!-- Mean menu Js -->
<script src="assets/js/meanmenu.js"></script>
<!-- Swiper bundle min Js -->
<script src="assets/js/swiper-bundle.min.js"></script>
<!-- Counterup min Js -->
<script src="assets/js/jquery.counterup.min.js"></script>
<!-- Wow min Js -->
<script src="assets/js/wow.min.js"></script>
<!-- Magnific popup min Js -->
<script src="assets/js/magnific-popup.min.js"></script>
<!-- Nice select min Js -->
<script src="assets/js/nice-select.min.js"></script>
<!-- Parallax Js -->
<script src="assets/js/parallax.js"></script>
<!-- Waypoints Js -->
<script src="assets/js/jquery.waypoints.js"></script>
<!-- Script Js -->
<script src="assets/js/script.js"></script>
<!-----sweetalter--------->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<!-- <script>
      // Register the plugin
      gsap.registerPlugin(MotionPathPlugin);

      // Create the animation for moving the object
      var tl = gsap.timeline();
      tl.to("#movingObject", {
        duration: 10,
        ease: "none",
        motionPath: {
          path: "#motionPath",
          align: "self",
          autoRotate: false,
          alignOrigin: [0.5, 0.5],
        },
      }).to("#movingObject", {
        // Chain another animation to make the object disappear
        duration: 0.5, // Duration of the disappearance
        opacity: 0,
        onComplete: function () {
          // Set the display to 'none' after the opacity animation completes
          document.getElementById("movingObject").style.display = "none";
        },
      });
    </script> -->

    <script>
      document.getElementById("subscribeForm").addEventListener("submit", function(e) {
    console.log("Form submitted!"); // Check if this logs
});

    </script>
</body>

</html>