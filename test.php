<?php
  include_once "include/header.php";
  ?>
  
  <style>
  .brand-area .swiper-slide img {
    width: 150px; /* Set a fixed width */
    height: 100px; /* Set a fixed height */
    object-fit: contain; /* Ensure the image fits within the specified dimensions */
    display: block; /* Prevent inline spacing issues */
    margin: 0 auto; /* Center the images */
}
  </style>

<main>
  <!-- Banner area start here -->
  <section class="banner-area bg-image paralax__animation" data-background="assets/images/banner/banner-bg.png">
    <video autoplay="" muted="" loop="" id="background-video">
      <source src="assets/images/banner/banner-video.mp4" type="video/mp4">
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
              <span class="light-underline">expertise</span>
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
            </h3>
            <form action="send_email.php" method="POST">
              <!-- <input type="text" placeholder="Company Name"> -->
              <div class="row g-3">
                <div class="col-6">
                  <input type="text" placeholder="Name*">
                </div>
                <div class="col-6">
                  <input type="text" placeholder="Email Address*">
                </div>
              </div>
              <div class="row g-3">
                <div class="col-6">
                  <input type="text" placeholder="Phone Number*">
                </div>
                <div class="col-6">
                  <select name="service" id="service" required>
                    <option value="" disabled selected>Select Service</option>
                    <option value="web-designing">Web Designing</option>
                    <option value="web-development">Web Development</option>
                    <option value="app-development">App Development</option>
                    <option value="digital-marketing">Digital Marketing</option>
                  </select>
                </div>
              </div>
              <textarea name="#" id="#" placeholder="Message"></textarea>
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

  <!-- Brand area start here -->
  <div class="brand-area pt-70">
    <div class="container">
      <h5 class="brand__title mb-40">Used by World Leading Companies</h5>
      <div class="swiper brand__slider">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <img src="assets/images/brand/logon.png" alt="image" />
          </div>
          <div class="swiper-slide">
            <img src="assets/images/brand/logo_neha.png" alt="image" />
          </div>
          <div class="swiper-slide">
            <img src="assets/images/brand/logo_2.png" alt="image" />
          </div>
          <div class="swiper-slide">
            <img src="assets/images/brand/ss2.png" alt="image" />
          </div>
          <div class="swiper-slide">
            <img src="assets/images/brand/logo_new.webp" alt="image" />
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Brand area end here -->

  <!-- About area start here -->
  <section class="about-area pt-140 pb-140">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-xl-6 wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1000ms">
          <div class="image about__image">
            <img src="assets/images/about/tsofttech-3.jpeg" alt="image" />
            <div class="about__shape1">
              <img src="assets/images/shape/about-shape1.png" alt="shape" />
            </div>
            <div class="about__shape2">
              <img src="assets/images/shape/about-shape2.png" alt="shape" />
            </div>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="about__right-item">
            <div class="section-header">
              <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1000ms">
                Who We Are?
              </h5>
              <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                Hey, We’re a team of<span class="primary-color">Creators</span>
              </h2>
              <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1000ms">
                At T Soft Tech Company, we’re a dynamic team of creators who breathe life into technology. Passionate
                about innovation, we design and develop tailored software and digital solutions that empower businesses
                to flourish in the ever-evolving digital landscape. With a focus on collaboration and creativity, we
                transform ideas into impactful realities, ensuring that our clients not only keep up but stand out.
                Let’s build something extraordinary together!
                <a href="about-us.php" class="secondary-color fw-700 primary-hover">Read More</a>
              </p>
            </div>
            <div class="about__counter mt-40">
              <div class="coun-item wow fadeInDown" data-wow-delay="00ms" data-wow-duration="1000ms">
                <h3><span class="count">50</span>+</h3>
                <p>Employees</p>
              </div>
              <div class="coun-item wow fadeInDown" data-wow-delay="100ms" data-wow-duration="1000ms">
                <h3><span class="count">378</span>+</h3>
                <p>Completed Projects</p>
              </div>
              <div class="coun-item wow fadeInDown" data-wow-delay="200ms" data-wow-duration="1000ms">
                <h3><span class="count">326</span>+</h3>
                <p>Trusted Customers</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- About area end here -->

  <!-- Service area start here -->
  <!-- <section class="service-area pb-140">
        <div class="container">
          <div class="custom-row service__wrp">
            <div
              class="service__item wow fadeInUp"
              data-wow-delay="00ms"
              data-wow-duration="1000ms"
            >
              <div class="service__icon mb-25">
                <img src="assets/images/icon/service-icon1.png" alt="icon" />
              </div>
              <h3>Data-Driven Decision</h3>
              <p>
                Harness the power of data with our analytics-driven approach. We
                analyze, interpret, and apply insights to refine and optimize
                your campaigns for maximum impact.
              </p>
              <a href="service-details.html" class="explore-btn mt-15"
                ><span>Explore More</span>
                <i class="fa-regular fa-arrow-right"></i
              ></a>
            </div>
            <div
              class="service__item wow fadeInUp"
              data-wow-delay="200ms"
              data-wow-duration="1000ms"
            >
              <div class="service__icon mb-25">
                <img src="assets/images/icon/service-icon2.png" alt="icon" />
              </div>
              <h3>Multi-Channel Expertise</h3>
              <p>
                Our team is well-versed in diverse digital channels, from social
                media and to SEO and paid advertising, providing you with a
                comprehensive online presence.
              </p>
              <a href="service-details.html" class="explore-btn mt-15"
                ><span>Explore More</span>
                <i class="fa-regular fa-arrow-right"></i
              ></a>
            </div>
            <div
              class="service__item wow fadeInUp"
              data-wow-delay="400ms"
              data-wow-duration="1000ms"
            >
              <div class="service__icon mb-25">
                <img src="assets/images/icon/service-icon3.png" alt="icon" />
              </div>
              <h3>Social Media Mastery</h3>
              <p>
                Leverage the full potential of social media. We develop and
                implement social media strategies to enhance brand visibility,
                and drive meaningful interactions.
              </p>
              <a href="service-details.html" class="explore-btn mt-15"
                ><span>Explore More</span>
                <i class="fa-regular fa-arrow-right"></i
              ></a>
            </div>
          </div>
        </div>
      </section> -->
  <!-- Service area end here -->

  <!-- Offer area start here -->
  <section class="offer-area pt-140 pb-140 primary-bg">
    <div class="container">
      <div class="section-header__wrp mb-60">
        <div class="section-header">
          <h5 class="text-white wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1000ms">
            Our Services
          </h5>
          <h2 class="text-white wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
            <span class="light-underline">Services</span> we’re offering
          </h2>
        </div>
        <p class="para-light-color wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1000ms">
          Discover a spectrum of cutting-edge digital marketing services
          <br />
          tailored to elevate your online presence, drive engagement.
        </p>
      </div>

      <div class="offer__item">
        <ul>
          <li class="wow fadeInDown" data-wow-delay="00ms" data-wow-duration="1000ms">
            <a class="offer-title" href="website-designing.php">Website Designing</a>
            <i class="fa-light offer-icon fa-arrow-right"></i>
            <div class="offer__image-wrp">
              <a class="offer__image d-block image" href="website-designing.php">
                <img src="assets/images/offer/offer-image1.png" alt="image" />
              </a>
            </div>
            <p>
              Elevate your brand with impactful social media strategies.
            </p>
          </li>
          <li class="wow fadeInDown" data-wow-delay="100ms" data-wow-duration="1000ms">
            <a class="offer-title" href="website-development.php">Website Development</a>
            <i class="fa-light offer-icon fa-arrow-right"></i>
            <div class="offer__image-wrp">
              <a class="offer__image d-block image" href="website-development.php">
                <img src="assets/images/offer/offer-image2.png" alt="image" />
              </a>
            </div>
            <p>
              Elevate your brand with impactful social media strategies.
            </p>
          </li>
          <li class="wow fadeInDown" data-wow-delay="200ms" data-wow-duration="1000ms">
            <a class="offer-title" href="search-engine-optimization.php">Search Engine Optimization.</a>
            <i class="fa-light offer-icon fa-arrow-right"></i>
            <div class="offer__image-wrp">
              <a class="offer__image d-block image" href="search-engine-optimization.php">
                <img src="assets/images/offer/offer-image3.png" alt="image" />
              </a>
            </div>
            <p>
              Elevate your brand with impactful social media strategies.
            </p>
          </li>
          <li class="wow fadeInDown" data-wow-delay="300ms" data-wow-duration="1000ms">
            <a class="offer-title" href="Social-media-marketing.php">Social Media Marketing</a>
            <i class="fa-light offer-icon fa-arrow-right"></i>
            <div class="offer__image-wrp">
              <a class="offer__image d-block image" href="Social-media-marketing.php">
                <img src="assets/images/offer/offer-image4.png" alt="image" />
              </a>
            </div>
            <p>
              Elevate your brand with impactful social media strategies.
            </p>
          </li>
          <li class="wow fadeInDown" data-wow-delay="400ms" data-wow-duration="1000ms">
            <a class="offer-title" href="#">Bulk SMS</a>
            <i class="fa-light offer-icon fa-arrow-right"></i>
            <div class="offer__image-wrp">
              <a class="offer__image d-block image" href="#">
                <img src="assets/images/offer/offer-image5.png" alt="image" />
              </a>
            </div>
            <p>
              Elevate your brand with impactful social media strategies.
            </p>
          </li>
        </ul>
      </div>
    </div>
  </section>
  <!-- Offer area end here -->

  <!-- Process area start here -->
  <section class="process-area pt-140 pb-140">
    <div class="container">
      <div class="section-header__wrp mb-90">
        <div class="section-header">
          <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1000ms">
            How do we work
          </h5>
          <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
            Our work <span>process</span>
          </h2>
        </div>
        <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1000ms">
          Discover T Soft Tech’s strategic approach to digital marketing <br> and website design, crafted to boost
          engagement, visibility, <br> and business growth.
        </p>
      </div>
      <div class="custom-row process__wrp">
        <div class="process__line">
          <img src="assets/images/shape/process-line.png" alt="line" />
        </div>
        <div class="process__item">
          <div class="process__icon">
            <img src="assets/images/icon/process-icon1.png" alt="icon" />
          </div>
          <h3 class="mt-20">Briefing</h3>
          <p>
            We start by understanding your goals and vision through a detailed briefing session. This step ensures that
            every solution is perfectly tailored to your unique needs.
          </p>
        </div>
        <div class="process__item">
          <div class="process__icon">
            <img src="assets/images/icon/process-icon2.png" alt="icon" />
          </div>
          <h3 class="mt-20">Idea Generation</h3>
          <p>
            Our team brainstorms innovative concepts aligned with current trends, transforming ideas into actionable
            strategies for website design, digital marketing, and more.
          </p>
        </div>
        <div class="process__item">
          <div class="process__icon">
            <img src="assets/images/icon/process-icon3.png" alt="icon" />
          </div>
          <h3 class="mt-20">Processing</h3>
          <p>
            We bring your project to life through precise development and design, ensuring each element is crafted for
            optimal performance and user experience.
          </p>
        </div>
        <div class="process__item">
          <div class="process__icon">
            <img src="assets/images/icon/process-icon4.png" alt="icon" />
          </div>
          <h3 class="mt-20">Finishing</h3>
          <p>
            After meticulous testing and final touches, we deliver a polished, high-quality product that positions your
            brand effectively in the digital landscape.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Process area end here -->

  <!-- Team area start here -->
  <section class="team-area pb-140">
    <div class="container">
      <div class="section-header mb-90 text-center">
        <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1000ms">
          Exceptional Team
        </h5>
        <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
          Meet with our
          <span>team</span>
        </h2>
        <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1000ms">
          Discover the driving force behind Marketi. Working collaboratively
          to deliver <br />
          innovative digital marketing solutions that elevate your brand.
        </p>
      </div>
      <div class="swiper team__slider">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="team__item">
              <div class="team__image image">
                <img src="assets/images/team/team-image1.png" alt="image" />
                <div class="team-info">
                  <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#0"><i class="fa-brands fa-instagram"></i></a>
                  <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
                  <a href="#0"><i class="fa-brands fa-skype"></i></a>
                  <a href="#0"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
              </div>
              <h5 class="mt-15">
                <a href="team-details.html" class="primary-hover fw-700">Kawser Ahmed</a>
              </h5>
              <span>Chief Executive Officer</span>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="team__item">
              <div class="team__image image">
                <img src="assets/images/team/team-image2.png" alt="image" />
                <div class="team-info">
                  <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#0"><i class="fa-brands fa-instagram"></i></a>
                  <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
                  <a href="#0"><i class="fa-brands fa-skype"></i></a>
                  <a href="#0"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
              </div>
              <h5 class="mt-15">
                <a href="team-details.html" class="primary-hover fw-700">Marcus Haven</a>
              </h5>
              <span>Creative Lead</span>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="team__item">
              <div class="team__image image">
                <img src="assets/images/team/team-image3.png" alt="image" />
                <div class="team-info">
                  <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#0"><i class="fa-brands fa-instagram"></i></a>
                  <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
                  <a href="#0"><i class="fa-brands fa-skype"></i></a>
                  <a href="#0"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
              </div>
              <h5 class="mt-15">
                <a href="team-details.html" class="primary-hover fw-700">Mises Falguni</a>
              </h5>
              <span>Digital Strategist</span>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="team__item">
              <div class="team__image image">
                <img src="assets/images/team/team-image4.png" alt="image" />
                <div class="team-info">
                  <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
                  <a href="#0"><i class="fa-brands fa-instagram"></i></a>
                  <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
                  <a href="#0"><i class="fa-brands fa-skype"></i></a>
                  <a href="#0"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
              </div>
              <h5 class="mt-15">
                <a href="team-details.html" class="primary-hover fw-700">Olivia Riday</a>
              </h5>
              <span>Client Relations Manager</span>
            </div>
          </div>
        </div>
        <div class="swiper__info mt-5">
          <button class="team__arry-prev">
            <i class="fa-regular fa-arrow-left-long"></i>
          </button>
          <div class="dot team__dot"></div>
          <button class="team__arry-next active">
            <i class="fa-regular fa-arrow-right-long"></i>
          </button>
        </div>
      </div>
    </div>
  </section>
  <!-- Team area end here -->

  <!-- Testimonial area start here -->
  <section class="testimonial-area">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="testimonial__left-item">
            <div class="section-header">
              <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1000ms">
                Client Testimonials
              </h5>
              <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
                What Our <span>Clients Say</span> <br />
                About TSoftTech
              </h2>
              <p class="wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1000ms">
                Discover how TSoftTech has empowered businesses across India with innovative, customized digital
                solutions.
              </p>
            </div>
            <a href="contact-us.php" class="btn-one mt-30 wow fadeInUp" data-wow-delay="600ms"
              data-wow-duration="1000ms">Get Started<i class="fa-regular fa-circle-arrow-right ml-10"></i></a>
            <div class="testimonial-user d-flex gap-2 flex-wrap pt-30 bor-top mt-30 wow fadeInDown"
              data-wow-delay="300ms" data-wow-duration="1000ms">
              <img src="assets/images/testimonial/user.png" alt="Client Image" />
              <p>Happy Clients of TSoftTech</p>
            </div>
          </div>
        </div>
        <div class="col-lg-6 wow fadeInLeft" data-wow-delay="300ms" data-wow-duration="1000ms">
          <div class="swiper testimonial__slider">
            <div class="swiper-wrapper">
              <!-- Testimonial Slide 1 -->
              <div class="swiper-slide">
                <div class="testimonial__right-item">
                  <p>
                    "TSoftTech has transformed our online presence with their expertise. They understood our vision and
                    delivered beyond our expectations."
                  </p>
                  <div class="testimonial-info">
                    <div class="d-flex align-items-center gap-4">
                      <img src="assets/images/testimonial/testimonial-image1.png" alt="Testimonial Image" />
                      <div class="testimonial-admin">
                        <h4>Rajesh Kumar</h4>
                        <!-- <span>Founder, Digital Solutions India</span> -->
                      </div>
                    </div>
                    <div class="star d-flex gap-2">
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Testimonial Slide 2 -->
              <div class="swiper-slide">
                <div class="testimonial__right-item">
                  <p>
                    "Working with TSoftTech was one of the best decisions for our business. Their targeted strategies
                    significantly boosted our customer engagement."
                  </p>
                  <div class="testimonial-info">
                    <div class="d-flex align-items-center gap-4">
                      <img src="assets/images/testimonial/testimonial-image2.png" alt="Testimonial Image" />
                      <div class="testimonial-admin">
                        <h4>Priya Sharma</h4>
                        <!-- <span>CEO, NextGen Innovations</span> -->
                      </div>
                    </div>
                    <div class="star d-flex gap-2">
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Testimonial Slide 3 -->
              <div class="swiper-slide">
                <div class="testimonial__right-item">
                  <p>
                    "TSoftTech has an excellent team that delivered a seamless experience from start to finish. They’ve
                    given us the digital edge we needed."
                  </p>
                  <div class="testimonial-info">
                    <div class="d-flex align-items-center gap-4">
                      <img src="assets/images/testimonial/testimonial-image3.png" alt="Testimonial Image" />
                      <div class="testimonial-admin">
                        <h4>Anil Kapoor</h4>
                        <!-- <span>Managing Director, Kapoor Technologies</span> -->
                      </div>
                    </div>
                    <div class="star d-flex gap-2">
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                      <i class="fa-solid fa-star"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper__info mt-4">
            <button class="testimonial__arry-prev">
              <i class="fa-regular fa-arrow-left-long"></i>
            </button>
            <div class="dot testimonial__dot"></div>
            <button class="testimonial__arry-next active">
              <i class="fa-regular fa-arrow-right-long"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonial area end here -->

  <!-- Faq area start here -->
  <section class="faq-area pt-140 pb-140">
    <div class="container">
      <div class="section-header__wrp mb-90">
        <div class="section-header">
          <h5 class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1000ms">
            Frequently Asked Questions
          </h5>
          <h2 class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1000ms">
            Find the <span>Answers</span> You Need
          </h2>
        </div>
        <ul class="faq__tab nav nav-tabs border-0 wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1000ms">
          <li class="nav-item">
            <a class="nav-link active" id="tab-item1" data-bs-toggle="tab" data-bs-target="#tab-content1"
              href="#tab-content1">General</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="tab-item2" data-bs-toggle="tab" data-bs-target="#tab-content2"
              href="#tab-content2">Support</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="tab-item3" data-bs-toggle="tab" data-bs-target="#tab-content3"
              href="#tab-content3">Payments</a>
          </li>
        </ul>
      </div>
      <div class="tab-content">
        <!-- General Tab Content -->
        <div class="tab-pane fade show active" id="tab-content1">
          <div class="swiper faq__slider">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="faq__item mb-40">
                  <h3 class="mb-20">What makes TSoftTech stand out from other digital agencies?</h3>
                  <p>
                    TSoftTech combines innovation, industry experience, and a client-focused approach
                    to provide tailored solutions that enhance online presence and drive measurable
                    results.
                  </p>
                </div>
                <div class="faq__item mb-40">
                  <h3 class="mb-20">What services does TSoftTech offer?</h3>
                  <p>
                    We provide comprehensive services including Website Development, ERP & CRM
                    Solutions, Mobile App Development, Digital Marketing, Bulk SMS, and more.
                  </p>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="faq__item mb-40">
                  <h3 class="mb-20">How long does it take to see results from digital marketing?</h3>
                  <p>
                    Results vary based on the strategies and objectives. Some campaigns yield immediate
                    engagement, while others show significant results within a few months.
                  </p>
                </div>
                <div class="faq__item mb-40">
                  <h3 class="mb-20">How can digital marketing benefit my business?</h3>
                  <p>
                    Digital marketing can enhance your brand's visibility, drive targeted traffic, and
                    foster lasting customer relationships, helping you reach and engage with potential
                    customers more effectively.
                  </p>
                </div>
              </div>
            </div>
            <div class="faq__slider-info">
              <span class="line-text">General Questions</span>
              <div class="line"></div>
              <div class="swiper__info m-0">
                <button class="faq__arry-prev">
                  <i class="fa-regular fa-arrow-left-long"></i>
                </button>
                <button class="faq__arry-next active">
                  <i class="fa-regular fa-arrow-right-long"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Support Tab Content -->
        <div class="tab-pane fade" id="tab-content2">
          <div class="swiper faq__slider">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="faq__item mb-40">
                  <h3 class="mb-20">How do I reach support for assistance with my project?</h3>
                  <p>
                    Our support team is available via email, phone, and chat. You can also reach out to
                    your assigned project manager for personalized assistance.
                  </p>
                </div>
                <div class="faq__item mb-40">
                  <h3 class="mb-20">Can TSoftTech help with website maintenance?</h3>
                  <p>
                    Yes, we offer ongoing website maintenance services to ensure your site stays
                    updated, secure, and optimized for performance.
                  </p>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="faq__item mb-40">
                  <h3 class="mb-20">What if I need custom features for my website?</h3>
                  <p>
                    TSoftTech specializes in custom development. Our team can create tailored features
                    that align with your business requirements, ensuring a unique experience for your
                    customers.
                  </p>
                </div>
                <div class="faq__item mb-40">
                  <h3 class="mb-20">What is the typical response time for support queries?</h3>
                  <p>
                    We strive to respond within 24 hours. For urgent issues, please use our priority
                    support channels.
                  </p>
                </div>
              </div>
            </div>
            <div class="faq__slider-info">
              <span class="line-text">Support Questions</span>
              <div class="line"></div>
              <div class="swiper__info m-0">
                <button class="faq__arry-prev">
                  <i class="fa-regular fa-arrow-left-long"></i>
                </button>
                <button class="faq__arry-next active">
                  <i class="fa-regular fa-arrow-right-long"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Payments Tab Content -->
        <div class="tab-pane fade" id="tab-content3">
          <div class="swiper faq__slider">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="faq__item mb-40">
                  <h3 class="mb-20">What payment methods do you accept?</h3>
                  <p>
                    We accept various payment methods, including bank transfers, credit cards, and
                    digital wallets. Contact us for details on your preferred payment option.
                  </p>
                </div>
                <div class="faq__item mb-40">
                  <h3 class="mb-20">Are there flexible payment options available?</h3>
                  <p>
                    Yes, we offer flexible payment plans depending on the project scope. Discuss with
                    our team to arrange a payment schedule that suits your needs.
                  </p>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="faq__item mb-40">
                  <h3 class="mb-20">Do you provide refunds?</h3>
                  <p>
                    Refunds are considered on a case-by-case basis as per the project terms and
                    conditions. Please review our refund policy or contact support for more
                    information.
                  </p>
                </div>
                <div class="faq__item mb-40">
                  <h3 class="mb-20">Can I get an invoice for my payments?</h3>
                  <p>
                    Absolutely. We provide invoices for all payments. Contact our billing department if
                    you need assistance with your billing documentation.
                  </p>
                </div>
              </div>
            </div>
            <div class="faq__slider-info">
              <span class="line-text">Payment Questions</span>
              <div class="line"></div>
              <div class="swiper__info m-0">
                <button class="faq__arry-prev">
                  <i class="fa-regular fa-arrow-left-long"></i>
                </button>
                <button class="faq__arry-next active">
                  <i class="fa-regular fa-arrow-right-long"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Faq area end here -->

</main>
<?php
  include_once "include/footer.php";
  ?>