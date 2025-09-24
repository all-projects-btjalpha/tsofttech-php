<?php
  include_once "include/header.php";
  ?>

   <style>
        /* General Styles */

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f8f9fa;
}


/* agency section css start here */

.agency {
        display: flex;
        width: 100%;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        background: 
            linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), /* Black overlay */
            url('./assets/images/meta ads/hero/Background image.png') no-repeat center center; /* Background image */
        background-size: cover; /* Ensures the image covers the container */
        margin-top:80px;
    }

    /* Left Section */
    .agency .left-section {
        background: none;
        /* color: white; */
        padding: 40px 30px;
        flex: 1;
        color: white;
        padding-left:40px;
    }

    .agency .left-section h1 {
        font-size: 50px;
        margin-bottom: 30px;
        color:white;
    }

    .agency .left-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
        margin-bottom: 20px;
    }

    .agency .left-section ul li {
        margin: 10px 0;
        font-size: 22px;
        display: flex;
        align-items: center;
    }

    .agency .left-section ul li::before {
        content: "●";
        color: #fd9e1c;
        margin-right: 10px;
        font-size: 18px;
    }

    .agency .call-button {
        display: inline-block;
        margin-top: 20px;
        margin-bottom: 40px;
        padding: 12px 20px;
        background-color: #0000ff;
        color: white;
        text-decoration: none;
        font-size: 16px;
        border-radius: 22px;
        font-weight: bold;
    }

    .agency .certifications{
        display:flex;
    }
    .agency .certifications-div{
        height:100px;
        width:100px;
        border:1px solid blue;
        margin-right:10px;
        border-radius:50%;
        background-color:blue;
    }

    .agency .content-image{
        height: 50px;
        border-radius: 150px 150px 0 0;
        background-color: white;
    }
    .agency .content-image img{
        height: 35px;
        width: 55px;
        margin-left: 22px;
        margin-top: 10px;
    }
    .agency .content-text{
        height: 50px;
    }
    .agency .certifications-div p{
        font-size: 10px;
        font-weight: 600;
        display:flex;
        text-align:center;
        line-height:1rem;
        margin-top:8px;
    }

    /* Right Section */
    .agency .right-section {
        margin:50px;
        background-color: #f7f8fa;
        padding: 40px 30px;
        flex: 1;
        max-width: 480px;
        border-radius:22px;
    }

    .agency .right-section h2 {
        font-size: 24px;
        margin-bottom: 10px;
        color: #00264d;
    }

    .agency form input, form textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
    }

    .agency form textarea {
        resize: none;
        height: 120px;
        font-family: Arial, sans-serif
    }

    .agency form button {
        width: 100%;
        padding: 12px;
        background-color: #fd9e1c;
        color: white;
        font-size: 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }

    .agency form button:hover {
        background-color: #d17901;
    }

    @media (max-width:1000px){
        .agency{
            flex-direction:column;
        } 
        .agency .left-section {
            align-self:center;
        }   
        .agency .right-section {
            align-self:center;
            margin:10px;
        }   
        .agency .certifications{
            justify-content:center;
    }
}

/* agency section css end here */


/* partners section css start here */

.partners {
        display: flex;
        padding: 20px;
        margin: auto;
        align-items: center;
        background-color: black;
        color: white;
        margin-bottom:30px;
    }

    .partners .text-content {
        flex: 1;
        margin-right: 40px;
        margin-left: 30px;
        margin-top:20px;
    }

    .partners .text-content h2 {
        color: #fd9e1c;
        text-transform: uppercase;
        margin-bottom: 10px;
        font-size:28px;
    }

    .partners .text-content h1 {
        font-size: 3rem;
        margin-bottom: 30px;
        color:white;
        line-height:3.4rem;
    }

    .partners .text-content p {
        font-size: 1.2rem;
        margin-bottom: 30px;
    }
    .partners .content-flex{
        display:flex;
    }

    .partners .features {
        display: flex;
        flex-direction:column;
        gap: 20px;
        margin-bottom: 20px;
        width: 60%;
    }

    .partners .feature {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-right:20px;
    }

    .partners .feature img {
        width: 80px;
        height: 80px;
        margin-right:20px;
    }
    .partners .feature p {
        font-size:1.5rem;
    }

    .partners .details {
        list-style: none;
        padding: 0;
        line-height:1.4rem;
    }

    .partners .details li {
        font-size: 1.1rem;
        margin-bottom: 15px;
        display: flex; 
        width:78%;
        font-size:18px;
    }
    .details li::before {
    content: "↗"; /* Unicode character for a rightward-upward arrow */
    color: #fd9e1c; /* Set the color to red */
    font-size: 20px; /* Adjust the size of the arrow */
    margin-right: 10px; /* Space between the arrow and text */
    }

    .partners .image-content {
        flex: 1;
    }

    .partners .image-content img {
        width: 95%;
        border-radius: 12px;
    }

    @media (max-width:1000px){
        .partners{
            flex-direction:column-reverse;
        }
        .partners .image-content{
            margin-top:40px;
            margin-bottom:20px;
        }
    }
    @media (max-width:1000px){
        .content-flex{
            flex-direction:column;
        }
        .partners .features {
            width:100%;
    }
}

/* partners section css end here */


/* cards section css start here */

.cards-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 40px;
    margin-bottom:30px;
    }

    .cards-container .card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    text-align: center;
    }

    .cards-container .card .icon {
    font-size: 30px;
    margin-bottom: 15px;
    color: #ff6b6b;
    }

    .cards-container .card h3 {
    font-size: 20px;
    color: #333;
    margin-bottom: 10px;
    }

    .cards-container .card p {
    font-size: 16px;
    color: #555;
    line-height: 1.6;
    }

    @media(max-width:1000px){
        .cards-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:600px){
        .cards-container {
            grid-template-columns: repeat(1, 1fr);
    }
}

/* cards section end start here */


/* commitment section css start here */

.commitment {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 40px;
    margin: auto;
    background-color:black;
    color:white;
    margin: 30px 0px;
    padding-top: 50px;
    padding-bottom: 50px;
    }

    .commitment .left-section {
    flex: 1;
    padding-right: 50px;
    }

    .commitment .left-section h4 {
    color: #fd9e1c;
    font-size: 26px;
    text-transform: uppercase;
    margin-bottom: 10px;
    margin-top:30px;
    }

    .commitment .left-section h1 {
    font-size:50px;
    margin-bottom: 20px;
    margin-top:20px;
    color:white;
    line-height:3.6rem;
    }

    .commitment .left-section p {
    font-size: 20px;
    line-height: 1.8;
    }

    .commitment .right-section {
    flex: 1;
    line-height:1.6rem;
    margin-top: 30px;
    }

    .commitment .progress-item {
    margin-bottom: 20px;
    }

    .commitment .progress-item p {
    font-size: 16px;
    margin-bottom: 5px;
    }

    .commitment .progress-bar {
        display:flex;
    position: relative;
    background-color: #333;
    height: 5px;
    border-radius: 4px;
    overflow: hidden;
    background-color:white;
    }

    .commitment .progress {
    background-color: #fd9e1c;
    height: 100%;
    border-radius: 4px 0 0 4px;
    }

    .commitment .percentage {
    font-size: 14px;
    color: #fff;
    display: flex;
    justify-content: end;
    }

    @media(max-width:1000px){
        .commitment{
            flex-direction:column;
        }
        .commitment .right-section{
            width: 100%;
            margin-top:30px;
    }
}

/* commitment section css end here */


/* work section css start here */

.work {
    text-align: center;
    padding: 40px 20px;
    }

    .work h1 {
    font-size: 42px;
    color: #007bff; /* Blue color */
    margin-bottom: 20px;
    margin-top:0px;
    }

    .work p {
    font-size: 18px;
    color: #666;
    margin-bottom: 40px;
    }

    .work .grid-container {
    display: grid;
    grid-template-columns: repeat(6 ,1fr);
    gap: 20px;
    justify-items: center;
    }

    .work .grid-item {
    text-align: center;
    }

    .work .grid-item img {
    width: 150px;
    height: 150px;
    margin-bottom: 10px;
    border-radius:12px;
    }

    .work .grid-item p {
    font-size: 14px;
    font-weight: bold;
    color: #333;
    }

    @media(max-width:1000px){
        .work .grid-container {
            grid-template-columns: repeat(2 ,1fr);
    }
}

/* work section css end here */


/* dedicated-team section css start here */

.dedicated-team {
    display: flex;
    flex-direction:column;
    justify-content:space-around;
    align-items: center;
    padding: 20px;
    gap: 30px;
    background-color: #f9f9f9;
    margin:auto;
    margin-bottom:50px;
    max-width: 1400px;
    }

    .dedicated-team .whole-content{
        display:flex;
    }

    .dedicated-team .team-image img {
    width: 100%;
    width: 400px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-right:50px;
    }

    .dedicated-team .team-content {
    max-width: 600px;
    }

    .dedicated-team h1 {
    font-size: 2.8rem;
    margin-bottom: 15px;
    margin-top:0px;
    /* margin-right:290px; */
    }

    .dedicated-team .team-content p {
    font-size: 1.8rem;
    color: #0073bf;
    margin-bottom: 30px;
    margin-top:0px;
    }

    .dedicated-team .team-content ul {
    list-style: none;
    padding: 0;
    margin-bottom: 20px;
    }

    .dedicated-team .team-content ul li {
    font-size: 1.2rem;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    }

    .dedicated-team .know-more-btn {
    padding: 10px 20px;
    background-color: black;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease-in-out;
    margin-top:20px;
    }

    .dedicated-team .know-more-btn:hover {
    background-color: #333;
    }

    @media(max-width: 650px){
        .dedicated-team .whole-content{
            flex-direction:column;
            align-items:center;
        }
        .dedicated-team .team-image img {
            margin-bottom:40px;
            margin-right:0px;
    }
}

/* dedicated-team section css end here */

.services {
    text-align: center;
    padding: 40px 20px;
    background-color:black;
    color:white;
    margin-bottom:40px;
    }

    .services h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
    color:white;
    }

    .services p {
    /* width:60%; */
    font-size: 1.2rem;
    color: #b0b0b0;
    margin-bottom: 40px;
    }

    .services .services-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 40px;
    }

    .services .service-card {
    background-color: #1a2a48 !important;
    border-radius: 10px;
    padding: 20px;
    width: 350px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
    text-align: left;
    }

    .services .service-card img {
    width: 200px;
    height: 200px;
    margin-bottom: 15px;
    margin-left: 70px;
    margin-top:20px;
    }

    .services .service-card h3 {
    font-size: 2rem;
    margin-bottom: 10px;
    color:white;
    }

    .services .service-card p {
    font-size: 0.8rem;
    margin-bottom: 15px;
    }

    .services .service-card ul {
    list-style: none;
    padding: 0;
    }

    .services .service-card ul li {
    margin-bottom: 10px;
    font-size: 0.8rem;
    }

    .services .cta-buttons {
    margin-top: 30px;
    display: flex;
    justify-content: center;
    gap: 20px;
    }

    .services .contact-btn,
    .audit-btn {
    background-color: #fd9e1c;
    color: #fff;
    border: none;
    border-radius: 5px;
    padding: 10px 20px;
    font-size: 1.2rem;
    cursor: pointer;
    transition: background-color 0.3s ease-in-out;
    margin: 30px 0px;
    }

    .services .audit-btn {
    background-color: #00adb5;
    }

    .services .contact-btn:hover,
    .audit-btn:hover {
    opacity: 0.9;
}


/* three-cards section css start here */

.three-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background-color: #f9f9f9;
    margin-bottom: 30px;
    }

    .three-cards .card {
    background-color: #0073bf;
    color: white;
    text-align: center;
    border-radius: 10px;
    padding: 20px;
    width: 300px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s;
    display:block;
    }

    .three-cards .card:hover {
    transform: scale(1.05);
    }

    .three-cards .card-icon {
    width: 150px;
    height: 150px;
    margin-bottom: 15px;
    }

    .three-cards .card p {
    font-size: 18px;
    line-height: 1.5;
}

/* three-cards section css end here */



    </style>



<!-- agency section start here  -->

    <section class="agency">
        <!-- Left Section -->
        <div class="left-section">
            <h1>Meta Ads Agency</h1>
            <ul>
                <li>Get a Winning Facebook Ads Strategy</li>
                <li>Fair Pricing & Flexible Agreements</li>
                <li>Fully Measurable With Proven Results</li>
                <li>Find New Customers & Scale</li>
                <li>Increase Your Traffic, Leads & Sales</li>
                <li>Work With Certified Facebook Ads Specialists!</li>
            </ul>
            <a href="tel:01245206456" class="call-button">Call 01245 206456</a>
            <div class="certifications">
                <div class="certifications-div">
                    <div class="content-image">
                        <img src="./assets/images/meta ads/hero/meta.png" alt="Meta Certified">
                    </div>
                    <div class="content-text">
                        <p>Media Buying Professional</p>
                    </div>
                </div>
                <div class="certifications-div">
                    <div class="content-image">
                        <img src="./assets/images/meta ads/hero/meta.png" alt="Meta Certified">
                    </div>
                    <div class="content-text">
                        <p>Media Planning Professional</p>
                    </div>
                </div>
                <div class="certifications-div">
                    <div class="content-image">
                        <img src="./assets/images/meta ads/hero/meta.png" alt="Meta Certified">
                    </div>
                    <div class="content-text">
                        <p>Digital Marketing Associate</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Right Section -->
        <div class="right-section">
            <h2>How can we help you?</h2>
            <form>
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="text" name="phone" placeholder="Phone Number">
                <input type="url" name="website" placeholder="Website">
                <textarea name="message" placeholder="What can we help you with?" required></textarea>
                <button type="submit">Send</button>
            </form>
        </div>
    </section>

<!-- agency section end here  -->


<!-- partners section start here  -->

    <section class="partners">
        <div class="text-content">
            <h2>Who We Are</h2>
            <h1>Your Trusted Partner in Digital Transformation</h1>
            <p>We're here to guide you through the ever-changing digital landscape, helping you achieve unparalleled growth and success.</p>
            <div class="content-flex">
                <div class="features">
                    <div class="feature">
                        <img src="./assets/images/Seo development/6th/lead.png" alt="Industry Insights Icon">
                        <p><strong>Industry Insights & Trends</strong></p>
                    </div>
                    <div class="feature">
                        <img src="./assets/images/Seo development/6th/3920920.png" alt="Focus Icon">
                        <p><strong>Focus on Core Business Activities</strong></p>
                    </div>
                </div>
                <div>

                    <ul class="details">
                        <li>Detailed Market & Category Insight</li>
                        <li>People insight to reach the right audience</li>
                        <li>Strategic media planning & growth strategy</li>
                        <li>Robust execution methodology</li>
                        <li>Detailed insight & reporting</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="image-content">
            <img src="./assets/images/meta ads/2nd/partner.png" alt="Team Presentation">
        </div>
    </section>

<!-- partners section end here  -->


<!-- cards section start here  -->

    <section class="cards-container">
        <div class="card">
            <div class="icon">🔍</div>
            <h3>Meta Certified Experts</h3>
            <p>Already have a Meta Ads account? We’ll dive deep into your current strategy and provide a detailed report, pinpointing areas where we can help you maximize your results on Facebook & Instagram.</p>
        </div>
        <div class="card">
            <div class="icon">💵</div>
            <h3>Fair Pricing</h3>
            <p> We believe in transparency with pricing. With our fixed fee model, you’ll know exactly what you’re paying for, based on your account performance or your specific goals.</p>
        </div>
        <div class="card">
            <div class="icon">🤝</div>
            <h3>Flexible Agreements</h3>
            <p>We offer flexibility in how we work together, starting with month-to-month options. Our goal is to exceed your expectations and build a lasting partnership with you.</p>
        </div>
        <div class="card">
            <div class="icon">📋</div>
            <h3>Meta Ads Audit</h3>
            <p>Our team is fully certified in Meta Ads, and we provide ongoing training to keep up with platform changes. We’re committed to ensuring your campaigns succeed with the latest insights and strategies.</p>
        </div>
        <div class="card">
            <div class="icon">👥</div>
            <h3>2x Meta Certified Campaign Managers</h3>
            <p>Every Meta Ads account we manage is supported by two certified experts. You’ll have dedicated access to our team, offering the support of a full-scale digital marketing department.</p>
        </div>
        <div class="card">
            <div class="icon">📈</div>
            <h3>Detailed Reporting</h3>
            <p>We believe in the power of clear reporting to track success. We provide regular updates on the performance of your Facebook campaigns, so you’re always informed about the progress of your account.</p>
        </div>
    </section>

<!-- cards section end here  -->


<!-- commitment section start here  -->

    <section class="commitment">
        <div class="left-section">
        <h4>WHY CHOOSE US</h4>
            <h1>Commitment, Quality, & Results</h1>
            <p><strong>We’re passionate about driving your business performance through smart strategies.</strong></p>
            <p>"Using data to create personalized, seamless experiences that lead to meaningful business growth."</p>
        </div>
        <div class="right-section">
            <div class="progress-item">
                <p>We Help Brands Thrive with a Results-Focused Approach</p>
                <span class="percentage">85%</span>
                <div class="progress-bar">
                    <div class="progress" style="width: 85%;"></div>
                </div>
            </div>
            <div class="progress-item">
                <p>Platform Expertise at Its Best</p>
                <span class="percentage">92%</span>
                <div class="progress-bar">
                    <div class="progress" style="width: 92%;"></div>
                </div>
            </div>
            <div class="progress-item">
                <p>Innovation That Delivers</p>
                <span class="percentage">83%</span>
                <div class="progress-bar">
                    <div class="progress" style="width: 83%;"></div>
                </div>
            </div>
            <div class="progress-item">
                <p>Crafting Full-Funnel Experiences</p>
                <span class="percentage">99%</span>
                <div class="progress-bar">
                    <div class="progress" style="width: 99%;"></div>
                </div>
            </div>
        </div>
    </section>

<!-- commitment section end here  -->


<!-- work section start here  -->

    <section class="work">
        <h1>We work for</h1>
        <p>Do you have a website in mind? Then, we're here for you! We work around the clock to transform your ideas into reality</p>
        <div class="grid-container">
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/chat app.avif" alt="Chat App" />
                <p>Chat App</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/fitness.png" alt="Fitness App" />
                <p>Fitness App</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/dating.avif" alt="Dating App" />
                <p>Dating App</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/job.png" alt="Job Portal" />
                <p>Job Portal</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/learning.avif" alt="Learning App" />
                <p>Learning App</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/vendor.png" alt="Multiple Vendors" />
                <p>Multiple Vendors</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/grocery.jpg" alt="Online Grocery" />
                <p>Online Grocery</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/cab.png" alt="Cab Service" />
                <p>Cab Service</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/travel.png" alt="Travel & Tourism" />
                <p>Travel & Tourism</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/real estate.jpg" alt="Real Estate" />
                <p>Real Estate</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/food delivery.jpg" alt="Food Delivery App" />
                <p>Food Delivery App</p>
            </div>
            <div class="grid-item">
                <img src="./assets/images/meta ads/work/product.png" alt="Product Management" />
                <p>Product Management</p>
            </div>
        </div>
    </section>

<!-- work section end here  -->


<!-- dedicated-team section start here  -->
 
    <section class="dedicated-team">
        <h1>Hire us as your dedicated team</h1>
        <div class="whole-content">
            <div class="team-image">
                <img src="./assets/images/meta ads/5th.jpg" alt="Team working" />
            </div>
            <div class="team-content">
                <p>We'll deploy a skilled team to build your product.</p>
                <ul>
                    <li>Time-centric pricing.</li>
                    <li>Works best for freelancers, business consultants, and agencies with
                        already set processes.
                    </li>
                </ul>
                <button class="know-more-btn">Know More →</button>
            </div>
        </div>
    </section>

<!-- dedicated-team section start here  -->


<!-- three-cards section start here  -->

    <section class="services">
        <h1>Our Meta Ads Services</h1>
        <p>
            Harness the full spectrum of advertising opportunities within the Meta
            ecosystem. Dive deep into the various facets of Meta advertising, tailored
            to engage, resonate, and deliver.
        </p>
        <div class="services-container">
            <div class="service-card" style="background-color: #1a2a48">
                <img src="./assets/images/meta ads/5th/audience.png" alt="Campaign Icon" />
                <h3>Campaign Strategy & Execution</h3>
                <p>
                    Crafting campaigns that don’t just get seen, but get results. Every ad
                    is a message, and we ensure yours is clear, compelling, and targeted.
                </p>
                <ul>
                    <li><b>Campaign Strategy & Execution:</b> Tailored strategies built around your unique goals.</li>
                    <li><b>Ad Creative Design:</b> Stunning visuals paired with compelling narratives.</li>
                    <li><b>Performance Tracking & Reporting:</b> Real-time insights to stay ahead of the curve.</li>
                </ul>
                </div>
                <div class="service-card">
                    <img src="./assets/images/meta ads/5th/7th.png" alt="Content Icon" />
                    <h3>Content & Creative Optimization</h3>
                    <p>
                        We dive deep into analytics to refine, finesse, and elevate your
                        campaigns.
                    </p>
                    <ul>
                        <li><b>Ad Creative A/B Testing:</b> Determine the most effective visuals and messages.</li>
                        <li><b>Multimedia Content Guidance:</b> Leverage visuals, videos, and interactive elements for deeper engagement.</li>
                        <li><b>Ad Copywriting & Refinement:</b> Words that inspire action and build brand loyalty.</li>
                    </ul>
                </div>
                <div class="service-card">
                <img src="./assets/images/meta ads/5th/target.png" alt="Targeting Icon" />
                <h3>Advanced Targeting & Retargeting</h3>
                <p>
                    Ensuring your ads reach the people who matter most. From fresh faces to
                    familiar ones, maximize every interaction.
                </p>
                <ul>
                    <li><b>Audience Segmentation:</b> Precise targeting based on behavior, interests, and more.</li>
                    <li><b>Dynamic Retargeting:</b> Reconnect with potential customers using data-driven strategies.</li>
                    <li><b>Lookalike Audience Creation:</b> Expand your reach to potential customers similar to your best ones.</li>
                </ul>
            </div>
        </div>
        <div class="cta-buttons">
            <button class="contact-btn">Contact Us</button>
            <button class="audit-btn">Get a Free Audit</button>
        </div>
    </section>

<!-- dedicated-team section start here  -->


<!-- three-cards section start here  -->

    <section class="three-cards">
        <div class="card">
            <img src="./assets/images/meta ads/6th/audience.png" alt="Icon 1" class="card-icon" />
            <p>
            Improved Target Audience, Increased Brand Awareness, And Targeted Drip
            Funnel Strategies: a Killer ROI
            </p>
        </div>
        <div class="card">
            <img src="./assets/images/meta ads/6th/marketing.png" alt="Icon 2" class="card-icon" />
            <p>
            Out-of-the-box Strategies, Compelling Ad Copy, High-Quality Ads, and
            Landing Pages: Skyrocket Conversions
            </p>
        </div>
        <div class="card">
            <img src="./assets/images/meta ads/6th/Strategy.png" alt="Icon 3" class="card-icon" />
            <p>
            A/B Testing, Data-based Optimization, Tracking and Reporting: Scalable
            Growth and Profits
            </p>
        </div>
    </section>

<!-- three-cards section end here  -->



<?php
  include_once "include/footer.php";
  ?>