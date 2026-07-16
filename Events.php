<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>InvestNook</title>
  <link rel="stylesheet" href="style2.css" />
  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: black;
    }

    header {
      background-color: #333;
      padding: 10px 20px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo a {
      text-decoration: none;
      color: beige;
      font-size: 30px;
    }

    nav ul {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }

    nav li {
      margin-right: 20px;
    }

    nav a {
      text-decoration: none;
      color: white;
      font-size: 16px;
    }

    nav a:hover {
      border-bottom: 2px solid beige;
    }

    .header {
      color: white;
      text-align: center;
      padding: 20px;
    }

    .contents p {
      text-align: center;
      margin-top: 20px;
      font-size: 18px;
      color: white;
    }

    .button-container {
      margin-top: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .button1,
    .button2,
    .button3 {
      margin: 10px 0;
      height: 50px;
      width: 200px;
      font-size: 16px;
      border-radius: 25px;
    }

    .partners h2 {
      margin-top: 20px;
      text-align: center;
    }

    .Partner-logos {
      margin-top: 10px;
      display: flex;
      justify-content: center;
      margin-bottom: 50px;
    }

    img {
      margin: 0 10px;
      height: 30px;
      width: 30px;
    }

    .footer {
      background-color: black;
      color: white;
      text-align: center;
      padding: 20px;
    }

    .footer a {
      color: white;
    }

    .partners {
      margin-top: 20px;
    }
    .menu-toggle {
  display: none;
  cursor: pointer;
  position: absolute;
  top: 10px;
  right: 10px; /* Adjust the right position to your preference */
}
   /* Media query for smaller screens */
@media only screen and (max-width: 768px) {
  nav ul {
    display: none;
    flex-direction: column;
    position: absolute;
    top: 50px;
    left: 0;
    width: 100%;
    background-color: #333;
  }

  nav ul.show {
    display: flex;
  }

  nav li {
    text-align: center;
    margin: 10px 0;
    margin-right: 0;
  }

  header {
    padding: 10px;
  }

  .menu-icon {
    display: block;
    font-size: 24px;
    cursor: pointer;
    position: absolute;
    top: 10px;
    right: 10px;
  }

  nav.show {
    display: flex;
  }
}

.menu-icon {
  display: none;
}


    .menu-icon {
      display: none;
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
    /*  */
    @media only screen and (max-width: 768px) {
    nav ul {
        flex-direction: column;
        text-align: center;
      }

      nav li {
        margin-right: 0;
        margin-bottom: 10px;
      }

      .menu-toggle {
        display: block;
      }

      .menu {
        display: none;
        background: #333;
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        padding: 10px;
        right: 0;
      }

      .menu.active {
        display: flex;
      }
    }

    header {
      background-color: #333;
      padding: 10px 0;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo a {
      text-decoration: none;
      color: beige;
      font-size: 30px;
    }

    nav ul {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }

    nav li {
      margin-right: 20px;
    }

    nav a {
      text-decoration: none;
      color: white;
      font-size: 16px;
    }

    nav a:hover {
      border-bottom: 2px solid beige;
    }
  </style>
</head>
<body>
<?php include"navbar.php"; ?>
  <div class="header">
    <h1>InvestNook Virtual Event</h1>
  </div>

  <div class="contents">
    <p>
      This Allows Investors And Small Businesses To Create And Join Virtual
      Events
    </p>
    <div class="button-container">
      <button class="button1" onclick="create_event()">
        Create an Event
      </button>
      <button class="button2" onclick="join_event()">Join an Event</button>
      <div class="eventdetails">
        <button class="button3" onclick="eventdetails()">
          Event Details
        </button>
      </div>
    </div>
  </div>

  <div class="partners">
    <h2>Our Supported Virtual Event Partners</h2>
    <div class="Partner-logos">
      <a href="https://zoom.us/"
        ><img src="zoom.jpg" height="50px" width="50px" alt="zoom"
      /></a>
      <a href="https://meet.google.com/"
        ><img src="gmeet.jpg" height="50px" width="50px" alt="gmeet"
      /></a>
      <a
        href="https://www.microsoft.com/en-in/microsoft-teams/group-chat-software"
        ><img src="teams.jpg" height="50px" width="50px" alt="teams"
      /></a>
    </div>
  </div>

  <footer>
    <div class="row">
      <div class="col">
        <h1>InvestNook.</h1>
      </div>
      <div class="col">
        <h3>Office <div class="underline"><span></span></div></h3>
        <p>k10 Atlantis Tower</p>
        <p>Genda Circle</p>
        <p>Vadodara, Pin-390023, Gujarat</p>
        <p class="email">InvestNook.10@gmail.com</p>
        <h4>+91 - 0123456789</h4>
      </div>
      <div class="col">
        <h3>Links <div class="underline"><span></span></div></h3>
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
        <h3>Newsletter <div class="underline"><span></span></div></h3>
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

  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script>
    $(document).ready(function () {
      $(".menu-toggle").click(function () {
        $(".menu").toggleClass("active");
      });
    });
 
    function create_event() {
      window.location.href = "EventForm.html";
    }

    function join_event() {
      var choice = prompt(
        "Enter the platform where you want to join the virtual meeting"
      );
      if (choice == "zoom") {
        window.location.href = "https://zoom.us/";
      }

      if (choice == "gmeet" || choice == "googlemeet") {
        window.location.href = "https://meet.google.com/";
      }
      if (choice == "teams" || choice == "ms teams") {
        window.location.href =
          "https://www.microsoft.com/en-in/microsoft-teams/group-chat-software";
      }
    }

    function eventdetails() {
      window.location.href = "eventdetails.php";
    }
  </script>
</body>
</html>
