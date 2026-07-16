<?php
session_start();
?>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>InvestNook</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <style>
      body {
      font-size: 16px;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: black;
    }

    .main-content {
      text-align: center;
      margin: 2vw;
      font-size: 2vw;
      color: white;
    }

    .flexvideo {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 2vw;
      padding: 2vw;
      background-color: #fff;
      box-shadow: 0 0 1vw rgba(0, 0, 0, 0.1);
      border-radius: 1vw;
      margin: 2vw;
    }

    .flexvideo iframe {
      width: calc(33.33% - 2vw);
      height: 22.5vw;
      border: none;
      margin-bottom: 2vw;
    }
 

    footer {
      width: 100%;
      position: absolute;
      bottom: 0;
      color: black;
      background-color: beige;
      border-top-left-radius: 125px;
      padding: 100px 0px 30px;
      font-size: 13px;
      position: relative;
      font-family: "Courier New", Courier, monospace;
      margin-top: 5px;
    }

    .row {
      width: 85%;
      margin: auto;
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      justify-content: space-between;
    }

    .col {
      flex-basis: 25%;
      padding: 10px;
    }

    .col h1 {
      position: relative;
      bottom: -90px;
    }

    .col:nth-child(2),
    .col:nth-child(3) {
      flex-basis: 15%;
    }

    .col h3 {
      width: fit-content;
      margin-bottom: 40px;
      position: relative;
    }

    .email {
      width: fit-content;
      border-bottom: 1px solid #ccc;
      margin: 20px 0;
    }

    .social-icons .fab {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      text-align: center;
      line-height: 40px;
      font-size: 20px;
      color: #000;
      background-color: palegreen;
      margin-right: 15px;
      cursor: pointer;
    }

    hr {
      width: 90%;
      border: 0;
      border-bottom: 1px solid #ccc;
      margin: 20px auto;
    }

    .copyright {
      text-align: center;
    }

    footer ul li {
      list-style: none;
      margin-bottom: 15px;
    }

    footer ul li a {
      text-decoration: none;
      color: black;
      position: relative;
      left: -38px;
    }

    form {
      padding-bottom: 15px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #ccc;
      margin-bottom: 50px;
    }

    form.far {
      font-size: 18px;
      margin-right: 10px;
    }

    form input {
      width: 100%;
      background: transparent;
      color: #ccc;
      border: 0;
      outline: none;
    }

    form button {
      background: transparent;
      border: 0;
      outline: none;
      cursor: pointer;
    }

    form button .fas {
      font-size: 16px;
      color: #ccc;
    }

    /* Video iframes */
    @media (max-width: 768px) {
      .flexvideo iframe {
        width: 100%;
      }
    }
  </style>
</head>

<body>
  <?php include "navbar.php"; ?>

  <div class="main-content">
    <h1>Learn with InvestNook</h1>
    <p>Explore educational videos to enhance your knowledge.</p>
  </div>

  <div class="flexvideo">
    <!-- Video 1 -->
    <iframe width="560" height="315" src="https://www.youtube.com/embed/dJQn4DqzMVQ?si=2aFqqb74-wYfRjh9"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>
    <!-- Video 2 -->
    <iframe width="560" height="315" src="https://www.youtube.com/embed/FZygrBPSaV0?si=SAtCHL0827pjTriS"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>
    <!-- Video 3 -->
    <iframe width="560" height="315" src="https://www.youtube.com/embed/Qa_4c9zrxf0?si=Z-zE4C-ls2KwDVAU"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>

    <!-- Repeat the above block for the next set of three videos -->

    <!-- Video 4 -->
    <iframe width="560" height="315" src="https://www.youtube.com/embed/fCW-Ulm_2HM?si=rP-VNBtk73Bjjhbd"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>
    <!-- Video 5 -->
    <iframe width="560" height="315" src="https://www.youtube.com/embed/Cc0VVWbhGNs?si=OqPqnHVPYKbXDXFP"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>
    <!-- Video 6 -->
    <iframe width="560" height="315" src="https://www.youtube.com/embed/Z8zzYjV8r04?si=ntvYMLHAueeGfUIj"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>

    <!-- Repeat the above block for the next set of three videos -->

    <!-- Video 7 -->
    <iframe width="560" height="315" src="https://www.youtube.com/embed/Rf4rU1hwQXc?si=x2Bm03txtQMqUpgf"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>
    <!-- Video 8 -->
    <iframe width="560" height="315" src="https://www.youtube.com/embed/H5zw7xaEILc?si=niX_oG3iywZ9OsQ1"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>
    <!-- Video 9 -->
    <iframe width="560" height="315" src="https://www.youtube.com/embed/U2-vDG54Btc?si=MPaPSZgOhspgipmm"
      title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      allowfullscreen></iframe>
  </div>

  <footer>
    <div class="row">
      <div class="col">
        <h1>InvestNook.</h1>
      </div>


      <div class="col">
        <h3>More To Learn(Blogs) <div class="underline"><span></span></div>
        </h3>
        <ul>
          <li><a href="https://www.google.com/amp/s/www.benchmarkone.com/blog/small-business-financial-blogs/amp/">www.benchmarkone.com</a></li>
          <li><a href="https://www.linkedin.com/pulse/9-best-financial-blogs-small-business-owners-armando-armendariz">www.linkedin.com</a></li>
          <li><a href="https://business.feedspot.com/small_business_blogs/">feedspot.com</a></li>
          <li><a href="https://www.jotform.com/blog/best-small-business-blogs/">www.jotform.com</a></li>
        </ul>
      </div>





      <div class="col">
        <h3>Office <div class="underline"><span></span></div>
        </h3>
        <p>k10 Atlantis Tower</p>
        <p>Genda Circle</p>
        <p>Vadodara, Pin-390023, Gujarat</p>
        <p class="email">InvestNook.10@gmail.com</p>
        <h4>+91 - 0123456789</h4>
      </div>
      <div class="col">
        <h3>Links <div class="underline"><span></span></div>
        </h3>
        <ul>
          <li><a href="Home.php">Home</a></li>
          <li><a href="Learn.php">Learn</a></li>
          <li><a href="Events.php">Events</a></li>
          <li><a href="investor_retrive.php">Investors Panel</a></li>
          <li><a href="Product_retrive.php">Products</a></li>
          <li><a href="login.html">Log-in</a></li>
          <li><a href="signup.html">Sign-Up</a></li>
        </ul>
      </div>
      <div class="col">
        <h3>Newsletter <div class="underline"><span></span></div>
        </h3>
        <form>
          <i class="fa-regular fa-envelope" style="color: #000000;"></i>
          <input type="email" placeholder="Enter Your Email-id" required>
          <button type="submit"><i class="fa-solid fa-arrow-right" style="color: #000000;"></i></button>
        </form>
        <div class="social-icons">
          <i class="fa-brands fa-facebook" style="color: #000000;"></i>
          <i class="fa-brands fa-twitter" style="color: #000000;"></i>
          <i class="fa-brands fa-whatsapp" style="color: #000000;"></i>
          <i class="fa-brands fa-pinterest" style="color: #000000;"></i>
        </div>
      </div>
    </div>
    <hr>
    <p class="copyright">InvestNook © 2024 - All Rights Reserved.</p>
  </footer>
 

</body>

</html>
