<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>T Softtech SEO Services</title>
  <style>

    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }


/* agency section css start here */

.agency {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 50px;
    margin: 0 auto;
    flex-wrap: wrap;
    background-color:#0A192F;
    color: white;
  }

  .agency .content {
      max-width: 40%;
      margin-left:25px;
  }

  .agency .content h1 {
      font-size: 2.8rem;
      margin-bottom: 20px;
  }

  .agency .content p {
      font-size: 1rem;
      line-height: 1.7;
  }

  .agency .form-container {
        display: flex;
        background-color: #0A192F;
        padding: 20px;
        border-radius: 10px;
        width: 40%;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        /* border: 2px solid #F97316; */
        margin-top: 20px;
        flex-direction: column;
        text-align: center;
            }

  .agency .form-container h2 {
    color: white;
      font-size: 1.5rem;
      margin-bottom: 15px;
      text-align: center;
  }

  .agency .form-container input, 
  .form-container textarea,
  .form-container button {
      width: 80%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 1rem;
      background-color: #f9f9f9;
      padding-right:0px
  }

  .agency .form-container input:focus, 
  .form-container textarea:focus {
      border-color: #F97316;
      outline: none;
      background-color: #fff;
  }

  .agency .form-container button {
      background-color: #F97316;
      color: #ffffff;
      font-size: 1rem;
      padding: 12px 0px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s ease;
      width: 82%;
  }

  .agency .form-container button:hover {
      background-color: #E3580C;
  }

  /* Mobile responsive design */
  @media screen and (max-width: 768px) {
    .agency  {
        flex-direction: column;
        padding: 20px;
    }

    .agency .content {
        max-width: 100%;
        margin-bottom: 20px;
    }

    .agency .form-container {
        width: 90%; /* Adjust form width */
        padding: 15px;
    }

    .agency .content h1 {
        font-size: 2rem;
    }

    .agency .form-container h2 {
        font-size: 1.3rem;
    }

    .agency .form-container input, 
    .form-container textarea{
        font-size: 0.7rem;
        padding: 8px; /* Reduce padding */
    }
  }

  @media screen and (max-width: 480px) {
      .agency .content h1 {
          font-size: 1.8rem;
      }

      .agency .form-container h2 {
          font-size: 1.2rem;
      }

      .agency .form-container input, 
      .form-container textarea
      {
          font-size: 0.75rem;
          padding: 7px; /* Further reduce padding */
      }

      .agency  {
          padding: 10px;
      }
}

/* agency section css end here */


/* need section css start here */

.need {
      max-width: 1200px;
      margin: 50px auto;
      padding-top: 5px;
  }

  .need .section-title {
      text-align: center;
      margin-bottom: 20px;
  }

  .need .section-title h1 {
      font-size: 2rem;
      margin-bottom: 40px;
  }

  .need .section-title p {
      font-size: 1rem;
      color: #555;
      padding:10px;
  }

  .need .content {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      align-items: center;
  }

  .need .content .image {
      flex: 1 1 40%;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 20px;
  }

  .need .content .image img {
      max-width: 80%;
      height: auto; /* Adjust image height */
      border-radius: 10px;
  }

  .need .content .text {
      flex: 1 1 55%;
      display: flex;
      flex-direction: column;
      justify-content: center;
  }

  .need .content .text ul {
      list-style: none;
      padding: 0;
  }

  .need .content .text ul li {
      display: flex;
      align-items: flex-start;
      margin-bottom: 15px;
      font-size: 1rem;
      line-height: 1.5;
      padding-right: 10px;
  }

  .need .content .text ul li i {
      margin-right: 10px;
      color: #F97316;
      font-size: 18px;
  }

  .need .content .text ul li img {
      margin-right: 10px;
      width: 20px;
      height: 20px;
  }

  /* Media Query for smaller screens */
  @media screen and (max-width: 768px) {
      .need .content {
          flex-direction: column;
          text-align: center;
      }

      .need .content .image,
      .content .text {
          flex: 1 1 100%;
      }

      .need .content .text ul li {
          justify-content: center;
      }
}

/* need section css end here */


/* expect section css start here */

.expect {
        text-align: center;
        background-color: #0073bf;
        padding: 30px;
        padding-top:50px;
        display:flex;
    }

    .expect .content h1 {
        color:white;
        font-size: 2em;
        margin-bottom: 45px;
        margin-top:0px;
        max-width:800px;
    }

    .expect .content {
        display: flex;
        flex-direction: column;
        align-items: center;
        width:50%;
    }

    .expect .image{
        width: 50%;
    }

    .image img {
        width: 300px;
        margin-bottom: 20px;
    }

    .expect .content .benefits {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        max-width: 800px;
        margin: 0 auto;
    }

    .content .benefits .benefit {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        color:white;
    }

    .benefits .benefit img {
        width: 40px;
        height: 40px;
        margin-bottom: 10px;
    }


    @media (max-width:900px) {
      .expect{
        display:block;
        padding:20px;
      }
      .expect .content {
        width:100%;
      }

      .expect .image{
        width: 100%;
        padding-top:20px;
        padding-bottom:20px;
      }
      .expect .content h1{
        max-width:800px;
      }
}

/* expect section css end here */


/* results section css start here */

.results {
    padding: 20px;
    max-width: 1300px;
    margin: 0 auto;
    text-align: center;
        margin-top: 25px;
  }

  .results .header{
    display:flex;
        margin-bottom: 20px;
        padding: 0px 20px;
  }

  .results .header h1 {
    font-size: 1.8rem;
    width:50%;
    padding-right:50px;
    /* text-align:start; */

  }

  .results .header p {
    font-size: 1.1rem;
    width:50%;
    line-height:1.6rem;
  }

  .results .services {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    justify-content: center;
    max-width:800px;
    margin: auto;
  }

  .results .service-item {
    display:flex;
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 8px;
    font-size: 1rem;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
    text-align:start;
  }

  .results .service-item:hover {
    transform: scale(1.05);
    background-color: #0073bf;
    color: white;
    border-color: #0073bf;
  }

  .results .service-item img{
    width: 50px;
    height:50px;
  }

  .results .service-item p{
    text-align:start;
    justify-content:center;
    margin-left: 10px
  }

  @media (max-width:900px){
    .results .header{
      display:block;
        padding: 0px 0px;
    }
    .results .header h1 {
      width: auto;
      padding-right: 0px
    }

    .results .header p {
      width: auto;
    }
}

/* results section css end here */


/* grow section css start here */

.grow {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
    margin-bottom:40px
  }

  .grow .header{
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
  }
  .grow .header h1 {
    font-size: 2rem;
    margin-bottom: 20px;
  }

  .grow .header p {
    font-size: 1rem;
    color: #666;
    margin-bottom: 15px;
  }

  .grow .features {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
  }

  .grow .feature-item {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 50%;
    width: 150px;
    height: 150px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
  }

  .grow .feature-item:hover {
    transform: scale(1.1);
  }

  .grow .feature-item img {
    width: 50px;
    height: 50px;
    margin-bottom: 10px;
  }

  .grow .feature-item h3 {
    font-size: 0.8rem;
    margin: 0;
    color: #333;
}

/* grow section css end here */


/* presence section css start here */

.presence {
    padding: 20px;
    max-width:1200px;
    margin: 0 auto;
    background-color:#ececec;
    margin-bottom:40px;
  }

  .presence h1 {
    font-size: 2rem;
    color: #333;
    margin-bottom: 20px;
    color:#0068a1;
  }

  .presence .city-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    /* gap: 20px; */
    max-width: 1200px;
    margin: 0 auto;
    background-color:white
  }

  .presence .city-item {
    background-color: #fff;
    padding: 15px;
    border: 1px solid #ddd;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: start;
  }
  .presence .city-item img {
    width: 60px;
    height: 60px;
    margin-bottom: 10px;
  }

  .presence .city-item p {
    margin: 0;
    font-size: 1rem;
    color: #0068a1;
    margin-left:10px;
  }

  @media(max-width:800px){
    .presence{
      width:auto
    } 
    .presence .city-grid {
    grid-template-columns: repeat(2, 1fr);
    }
}

/* presence section css end here */


/* marketing section css start here */

.marketing {
    padding: 10px;
    text-align: center;
    max-width:1220px;
    margin: auto;
    margin-bottom:30px;
    background: linear-gradient(to bottom, #e0f7fa, #ffffff);
  }

  .marketing h2 {
    margin-bottom: 40px;
    color: #333;
    font-size: 30px;
  }

  .marketing .services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
  }

  .marketing .service-item {
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    text-align: left;
  }

  .marketing .service-item h3 {
    color: #2c3e50;
    margin-bottom: 10px;
  }

  .marketing .service-item p {
    color: #555;
    line-height: 1.5;
  }

  @media(max-width:800px){
    .marketing .services-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }
  @media(max-width:500px){
    .marketing .services-grid {
      grid-template-columns: repeat(1, 1fr);
  }
}

/* marketing section css end here */


/* services section css start here */

.services {
    margin: 0 auto;
      width: 90%;
      max-width: 1200px;
      text-align: center;
      background: #fff;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
  }

  .services h1 {
      font-size: 2.2rem;
      margin-bottom: 20px;
      color: #333;
  }

  .services hr{
    width:5%;
    height: 1px;
    background-color:black;
    margin-bottom: 45px;
  }

  .services .grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 20px;
  }

  .services .service {
      color: #7a7a7a;
      padding: 15px;
      font-size: 1rem;
      transition: transform 0.3s, box-shadow 0.3s; 
      height: 120px;
      border: 0.7px solid #7a7a7a;
  }

  .services .service img{
    width:50px;
    height:50px;
  }

  .services .service p{
    padding: 0px 10px;
    margin-top:0px;
    line-height:1.3rem;
  }

  .services .service:hover {
      /* transform: translateY(-5px); */
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
      cursor: pointer;
  }

  @media(max-width:900px){
    .services .grid {
      grid-template-columns: repeat(4, 1fr);
    }
  }

  @media(max-width:600px){
    .services .grid {
      grid-template-columns: repeat(2, 1fr);
    }
}

/* services section css end here */


/* convinced section css start here */

.convinced {
    text-align: center;
    padding: 20px;
    max-width: 1000px;
    margin: auto;
  }

  .convinced h2 {
    font-size: 28px;
    margin-bottom: 12px;
    color: #333;
    margin-top:30px;
  }

  .convinced p {
    font-size: 16px;
    color: #555;
    margin-bottom: 25px;
  }

  .convinced .stories-grid {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .convinced .story-item {
    display: flex;
    gap: 15px;
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    padding: 15px;
    align-items: center;
  }

  .convinced .story-left,
  .story-right {
    flex: 1;
    margin-right:20px;
  }

  .convinced .story-left {
    text-align: center;
    background: linear-gradient(to bottom, #1e88e5, #1565c0);
    color: white;
    border-radius: 8px;
    padding: 15px;
    margin-right:20px;
    display:flex;
  }

  .convinced .story-left h3 {
    font-size: 22px;
    display:flex;
    align-items:center;
    margin-bottom: 10px;
  }

  .convinced .story-left p {
    font-size: 14px;
    margin-bottom: 10px;
  }

  .convinced .story-left img {
    width: 100%;
    max-width: 200px;
    border-radius: 8px;
  }

  .convinced .story-right h4 {
    font-size: 18px;
    color: #2c3e50;
    margin-bottom: 10px;
  }

  .convinced .story-right p {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
  }

  @media (max-width:800px){
    .convinced .story-left{
      flex-direction: column;
    }
    .convinced .story-left h3 {
      font-size: 18px;
      margin-top:10px;
      margin-bottom:15px;
    }
    .convinced .story-left img {
      width: 150px;
      height: 150px;
      border-radius: 8px;
      display:flex;
      align-self:center;
  }

  @media(max-width:550px){
    .convinced .story-item{
      flex-direction:column
    }
  }
}

/* convinced section css end here */


/* faq section css start here */

  .faq {
      max-width: 1000px;
      margin: 50px auto;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
    }

    .faq h2 {
      text-align: start;
      color: #333;
      margin-bottom: 20px;
    }

    .faq .faq-item {
      border-top: 1px solid #ddd;
    }

    .faq .faq-item:first-child {
      border-top: none;
    }

    .faq .faq-question {
      width: 100%;
      background-color: #0056b3;
      color: #fff;
      padding: 15px;
      font-size: 16px;
      text-align: left;
      border: none;
      cursor: pointer;
      outline: none;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .faq .faq-question::after {
      content: '\25bc';
      font-size: 12px;
    }

    .faq .faq-question.active::after {
      content: '\25b2';
    }

    .faq .faq-answer {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
      padding: 0 15px;
      background-color: #f1f1f1;
    }

    .faq .faq-answer p {
      margin: 10px 0;
      color: #555;
      font-size: 14px;
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
      .faq {
        padding: 15px;
      }

      .faq .faq-question {
        font-size: 14px;
        padding: 12px;
      }

      .faq .faq-answer p {
        font-size: 12px;
      }
    }

    @media (max-width: 480px) {
    .faq {
      margin: 20px auto;
      padding: 10px;
    }

    .faq h2 {
      font-size: 20px;
    }

    .faq .faq-question {
      font-size: 13px;
      padding: 10px;
    }

    .faq .faq-answer p {
      font-size: 11px;
    }
  }

/* faq section css end here */


  </style>
</head>

<body>

<!-- agency section start here -->

  <section class="agency">
      <div class="content">
          <p>Rated Excellent by 195+ Happy Customers</p>
          <h1>The Best SEO Services Agency in India</h1>
          <p>Our team of 37 SEO experts is ready to help you increase your traffic and get your website to the top of Google. Let's work together to achieve your goals.</p>
      </div>
      <div class="form-container">
          <h2>Get a Free Website Audit From Our SEO Specialists</h2>
          <form>
              <input type="text" placeholder="Name*" required>
              <input type="email" placeholder="Email*" required>
              <input type="tel" placeholder="Phone*" required pattern="^[0-9]{10}$" maxlength="10" title="Please enter a valid 10-digit phone number." oninput="this.value=this.value.replace(/[^0-9]/g,'');">
              <input type="url" placeholder="Enter Your Website URL" required>
              <textarea placeholder="Describe Your Needs" rows="4" required></textarea>
              <button type="submit">Free Website Audit</button>
          </form>
      </div>
  </section>

<!-- agency section end here -->


<!-- need section start here -->

  <section class="need">
      <div class="section-title">
          <h1>Why Does Your Business Need <span style="color: #F97316;">SEO Services in Delhi</span></h1>
          <p>Whether you are a small business or a medium-sized firm, without SEO services, you cannot present yourself in front of your targeted audience. Some more reasons have been given here:</p>
      </div>
      <div class="content">
          <div class="image">
              <img src="./assets/images/card-images/9.png" alt="SEO Analysis">
          </div>
          <div class="text">
              <ul>
                  <li><i class="fa fa-check-square"></i> You need to be on the 1st page: According to experts, 90% of people do not even go to the 2nd page. So, you need to be on the first page if you want to improve your ROI.</li>
                  <li><i class="fa fa-check-square"></i> Improve the online visibility of your business: By getting better online visibility, you can get recognized as a reliable brand and generate high volumes of leads and sales.</li>
                  <!-- You can add the rest of the list items below -->
                  <li><i class="fa fa-check-square"></i> Target the right audience: ‘Quality wins over Quantity’. It is even more relevant when it comes to website traffic. With our industry-focused SEO strategies, you can touch the untapped market and convert them into lifetime customers.</li>
                  <li><i class="fa fa-check-square"></i> Raise user experience: SEO is more than using the right keywords. To remain a loyal brand, you must provide your users with enhanced experiences so that they can ask you for more.</li>
                  <li><i class="fa fa-check-square"></i> Affordable yet comprehensive marketing: When compared to other traditional marketing methods, SEO is much more affordable and effective at the same time.</li>
              </ul>
          </div>
      </div>
  </section>

<!-- need section end here -->


<!-- expect section start here -->

  <section class="expect">
    <div class="image">
        <img src="./assets/images/card-images/9.png" alt="Laptop Graphic" />
    </div>
    <div class="content">
      <h1>What Can You Expect From TSofttech SEO Services!</h1>
      <div class="benefits">
        <div class="benefit"><img src="./assets/images/card-images/9.png" alt="Traffic Icon" /> More Traffic</div>
        <div class="benefit"><img src="./assets/images/card-images/9.png" alt="Revenue Icon" /> Increase Revenue</div>
        <div class="benefit"><img src="./assets/images/card-images/9.png" alt="Brand Icon" /> More Brand Awareness</div>
        <div class="benefit"><img src="./assets/images/card-images/9.png" alt="Growth Icon" /> More Business Growth</div>
        <div class="benefit"><img src="./assets/images/card-images/9.png" alt="Trust Icon" /> More Trust and Authority</div>
        <div class="benefit"><img src="./assets/images/card-images/9.png" alt="Leads Icon" /> More Leads</div>
      </div>
    </div>
  </section>

<!-- expect section end here -->


<!-- results section start here -->

  <section class="results">
    <div class="header">
      <h1>GET REAL RESULTS WITH COMMERCIAL ADS PPC SERVICES</h1>
      <p>
        Commercial Ads.Co is a top pay-per-click agency in Delhi NCR that uses
        cutting-edge digital marketing techniques to get remarkable outcomes.
        We optimise your return on investment and propel notable expansion by
        utilizing cutting-edge technologies and industry best practices.
      </p>
    </div>
    <div class="services">
      <div class="service-item">
        <img src="./assets/images/card-images/9.png" alt="">
        <p> Social Media Ads</p>
      </div>
      <div class="service-item">
        <img src="./assets/images/card-images/9.png" alt="">
        <p> Social Media Ads</p>
      </div>
      <div class="service-item">
        <img src="./assets/images/card-images/9.png" alt="">
        <p> Social Media Ads</p>
      </div>
      <div class="service-item">
        <img src="./assets/images/card-images/9.png" alt="">
        <p> Social Media Ads</p>
      </div>
      <div class="service-item">
        <img src="./assets/images/card-images/9.png" alt="">
        <p> Social Media Ads</p>
      </div>
      <div class="service-item">
        <img src="./assets/images/card-images/9.png" alt="">
        <p> Social Media Ads</p>
      </div>
      <div class="service-item">
        <img src="./assets/images/card-images/9.png" alt="">
        <p> Social Media Ads</p>
      </div>
      <div class="service-item">
        <img src="./assets/images/card-images/9.png" alt="">
        <p> Social Media Ads</p>
      </div>
      <div class="service-item">
        <img src="./assets/images/card-images/9.png" alt="">
        <p> Social Media Ads</p>
      </div>
    </div>
  </section>
  
<!-- results section end here -->


<!-- grow section start here -->

  <section class="grow">
    <div class="header">
      <h1>How Can We Help You Grow Your Business through SEO?</h1>
      <p>
        Just remember! Result-driven SEO does not just happen! It requires so many things including long-term commitment and robust strategies. But when you join your hands with Digital Markitors – a top SEO company in Delhi-NCR, you can expect stable and better results.
      </p>
      <p>
        Countless service providers are there charging a hefty amount but why pay even a single penny when the traffic is not relevant!! Our search engine optimisation services, on the other hand, are not just focused on keywords and helping people find you online but driving relevant traffic to your website. JUST THINK and decide what you want!
      </p>
    </div>
    <div class="features">
      <div class="feature-item">
        <img src="./assets/images/card-images/9.png" alt="SEO Icon">
        <h3>SEO</h3>
      </div>
      <div class="feature-item">
        <img src="./assets/images/card-images/9.png" alt="Improved Ranking Icon">
        <h3>Improved Ranking</h3>
      </div>
      <div class="feature-item">
        <img src="./assets/images/card-images/9.png" alt="Relevant Traffic Icon">
        <h3>Relevant Traffic</h3>
      </div>
      <div class="feature-item">
        <img src="./assets/images/card-images/9.png" alt="More Leads Icon">
        <h3>More Leads</h3>
      </div>
      <div class="feature-item">
        <img src="./assets/images/card-images/9.png" alt="Increased ROI Icon">
        <h3>Increased ROI</h3>
      </div>
    </div>
  </section>

<!-- grow section end here -->


<!-- presence section start here -->

  <section class="presence">
    <h1>Our Presence in Other Cities</h1>
    <div class="city-grid">
      <div class="city-item">
        <img src="noida-icon.png" alt="Noida">
        <p>Noida</p>
      </div>
      <div class="city-item">
        <img src="gurgaon-icon.png" alt="Gurgaon">
        <p>Gurgaon</p>
      </div>
      <div class="city-item">
        <img src="faridabad-icon.png" alt="Faridabad">
        <p>Faridabad</p>
      </div>
      <div class="city-item">
        <img src="mumbai-icon.png" alt="Mumbai">
        <p>Mumbai</p>
      </div>
      <div class="city-item">
        <img src="pune-icon.png" alt="Pune">
        <p>Pune</p>
      </div>
      <div class="city-item">
        <img src="bangalore-icon.png" alt="Bangalore">
        <p>Bangalore</p>
      </div>
      <div class="city-item">
        <img src="chennai-icon.png" alt="Chennai">
        <p>Chennai</p>
      </div>
      <div class="city-item">
        <img src="ahmedabad-icon.png" alt="Ahmedabad">
        <p>Ahmedabad</p>
      </div>
      <div class="city-item">
        <img src="hyderabad-icon.png" alt="Hyderabad">
        <p>Hyderabad</p>
      </div>
      <div class="city-item">
        <img src="chandigarh-icon.png" alt="Chandigarh">
        <p>Chandigarh</p>
      </div>
      <div class="city-item">
        <img src="jaipur-icon.png" alt="Jaipur">
        <p>Jaipur</p>
      </div>
      <div class="city-item">
        <img src="coimbatore-icon.png" alt="Coimbatore">
        <p>Coimbatore</p>
      </div>
      <div class="city-item">
        <img src="lucknow-icon.png" alt="Lucknow">
        <p>Lucknow</p>
      </div>
      <div class="city-item">
        <img src="kolkata-icon.png" alt="Kolkata">
        <p>Kolkata</p>
      </div>
    </div>
  </section>

<!-- presence section end here -->


<!-- marketing section start here -->

  <section class="marketing">
    <h2>Our Hyperlocal Marketing Services Comprehensive Solutions for Local Growth</h2>
    <div class="services-grid"> 
      <div class="service-item">
        <h3>Hyperlocal SEO Automation & Optimization</h3>
        <p>Streamline your local SEO efforts by automating repetitive tasks like keyword research, citation management, and page creation.</p>
        <p>Improve your SERP rankings for local and "near-me" searches to see a spike in your organic traffic.</p>
      </div>
      <div class="service-item">
        <h3>Customized Store Microsites & Geo-Targeted Ads</h3>
        <p>Create unique, localized store microsites to cater to specific regions or demographics, improving customer experience and search engine visibility.</p>
        <p>Reach customers precisely where they are located with geo-targeted ads.</p>
      </div>
      <div class="service-item">
        <h3>Enterprise Hyperlocal Marketing</h3>
        <p>We connect large businesses with customers at a local level, helping them increase their brand visibility, reach specific communities, and more.</p>
      </div>
      <div class="service-item">
        <h3>Google My Business (GMB) Optimization</h3>
        <p>Improve your local visibility and trustworthiness in order to attract potential customers.</p>
      </div>
      <div class="service-item">
        <h3>Review Management</h3>
        <p>Monitor and respond to online reviews in a timely manner to reinforce brand trust and credibility.</p>
      </div>
      <div class="service-item">
        <h3>Local Business Listings & Analytics</h3>
        <p>Manage and optimize your business listings across multiple platforms, track performance, and gain insights about customer behavior.</p>
      </div>
      <div class="service-item">
        <h3>Adjustable Product Cataloging</h3>
        <p>Easily manage and update your product catalog, including images, descriptions, and pricing, to ensure accuracy and consistency.</p>
      </div>
      <div class="service-item">
        <h3>Lead Flow Management & Reporting</h3>
        <p>Efficiently capture, manage, and nurture leads generated from your online and offline channels, providing detailed reporting on lead conversion rates and performance.</p>
      </div>
      <div class="service-item">
        <h3>Duplicate Listing Suppression</h3>
        <p>Identify and remove duplicate listings across online directories to maintain consistency and improve search engine rankings.</p>
      </div>
    </div>
  </section>

<!-- marketing section end here -->


<!-- services section start here -->

  <section class="services">
    <h1>Our Specialized Services</h1>
    <hr>
    <div class="grid">
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        <div class="service">
          <img src="./assets/images/card-images/9.png" alt="">
          <p> Digital Marketing Services</p>
        </div>
        
    </div>
  </section>

<!-- services section end here -->


<!-- convinced section start here -->

  <section class="convinced">
    <h2>Still Not Convinced?</h2>
    <p>Check Out More Success Stories</p>
    <div class="stories-grid">
      <div class="story-item">
        <div class="story-left">
          <h3>Increased 46% Bookings for a Popular Clinic</h3>
          <!-- <p>FOR A POPULAR CLINIC</p> -->
          <img src="./assets/images/card-images/9.png" alt="Clinic Booking">
        </div>
        <div class="story-right">
          <h4>Increased 46% Bookings for a Popular Clinic</h4>
          <p>
            In just six months, we increased the organic traffic for a highly popular clinic by 4 times using dedicated SEO techniques. We used guest posting strategies, relevant backlinks, and targeted traffic. As a result, consultation and treatment bookings increased by 46%.
          </p>
        </div>
      </div>

      <div class="story-item">
        <div class="story-left">
          <h3>Achieved 23% Increase in Quality Leads for a Real Estate Agency</h3>
          <!-- <p>FOR A REAL ESTATE AGENCY</p> -->
          <img src="./assets/images/card-images/9.png" alt="Real Estate Leads">
        </div>
        <div class="story-right">
          <h4>Achieved 23% Increase in Quality Leads for a Real Estate Agency</h4>
          <p>
            A renowned real estate agency wanted to increase its online visibility and attract more buyers. Using targeted SEO strategies and content marketing efforts, we doubled its traffic in three months and achieved a 23% rise in closed deals compared to the previous period.
          </p>
        </div>
      </div>

      <div class="story-item">
        <div class="story-left">
          <h3>400% Increase in Average Order Value for a Dry Fruit Company</h3>
          <!-- <p>FOR A DRY FRUIT COMPANY</p> -->
          <img src="./assets/images/card-images/9.png" alt="Dry Fruit Order Value">
        </div>
        <div class="story-right">
          <h4>400% Increase in Average Order Value for a Dry Fruit Company</h4>
          <p>
            After a thorough analysis, we identified key opportunities to increase AOV by 400% for a dry fruit company. By optimizing their website and using advanced search engine strategies, their profits grew significantly within just 90 days.
          </p>
        </div>
      </div>
    </div>
  </section>

<!-- convinced section end here -->


<!-- faq section start here -->

  <section class="faq">
      <h2>FAQs</h2>
      <div class="faq-item">
        <button class="faq-question">What are SEO Services?</button>
        <div class="faq-answer">
          <p>SEO services are the optimization techniques used to increase the visibility of a website in search engines.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Why is SEO Required for my Business in Delhi?</button>
        <div class="faq-answer">
          <p>SEO helps your business in Delhi reach local customers and stand out among competitors in search results.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-question">How Much Do SEO Services Cost in Delhi?</button>
        <div class="faq-answer">
          <p>The cost varies depending on the services you choose, typically ranging from affordable packages to premium solutions.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Why Do You Need an SEO Agency?</button>
        <div class="faq-answer">
          <p>An SEO agency provides expertise and resources to implement effective strategies that grow your online presence</br>An SEO agency provides expertise and resources to implement effective strategies that grow your online presence.</p>
        </div>
      </div>
  </section>

<!-- faq section end here -->


   <script>

  // faq js start here

    document.querySelectorAll('.faq-question').forEach(button => {
      button.addEventListener('click', () => {
        const answer = button.nextElementSibling;
        const isActive = button.classList.contains('active');

        // Collapse all open answers
        document.querySelectorAll('.faq-answer').forEach(answer => {
          answer.style.maxHeight = null;
        });
        document.querySelectorAll('.faq-question').forEach(button => {
          button.classList.remove('active');
        });

        // Expand the clicked question's answer if it was not active
        if (!isActive) {
          answer.style.maxHeight = answer.scrollHeight + 'px';
          button.classList.add('active');
        }
      });
    });

  // faq js end here

  </script>

</body>
</html>
