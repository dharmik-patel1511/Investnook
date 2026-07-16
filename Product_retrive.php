<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InvestNook</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: black;
            overflow-x: hidden;
        }

        header {
            background-color: #000;
            padding: 20px 0;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo a {
            text-decoration: none;
            color: beige;
            font-size: 30px;
            position: relative;
            left: 20px;
        }

        .menu-toggle {
            display: none;
            cursor: pointer;
            position: absolute;
            top: 10px;
            right: 10px;
        }

        nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
            position: relative;
            right: 390px;
        }

        nav li {
            margin: 10px 13px;
        }

        nav a {
            text-decoration: none;
            color: beige;
            font-size: 18px;
        }


        .container {
            display: flex;
            justify-content: space-between;
            padding: 2%;
            margin-bottom: 200px;
        }

        .product-list {
            height: 700px;
            width: 350px;
            background-color: beige;
            padding: 20px;
            border-radius: 15px;
            overflow-x: hidden;
            overflow-y: auto;
            margin-top: -100px;
        }

        .tt {
            position: relative;
            color: black;
            font-size: 30px;
            top: -10px;
            left: 7px;
        }

        .plus {
            position: relative;
            left: 300px;
            top: -75px;
            transition: transform 0.2s;
            z-index: 1;
        }

        .plus:hover {
            transform: scale(1.5);
        }

        .product-details {
            width: calc(65% - 20px);
            background-color: black;
            padding: 20px;
            border-radius: 18px;
            height: 700px;
            margin-top: -100px;
        }

        .product-card {
            cursor: pointer;
            padding: 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            font-weight: 100;
            height: 70px;
            width: 105%;
            transition: transform 0.2s;
            margin-bottom: 30px;
            position: relative;
            right: 18px;
        }

        .product-card p {
            position: relative;
            bottom: 10px;
            left: 2px;
        }


        .product-card img {
            width: 50px;
            /* Adjust the width of the image as needed */
            height: 50px;
            margin-right: 20px;
            border-radius: 200px;
            position: relative;
            top: -5px;
        }


        .product-card:hover {
            background: rgb(214, 214, 192);
            border-radius: 18px;
            border-bottom: 0.5px solid black;
            border-top: 0.5px solid black;
            transition: all 0.5s ease-in;
        }

        .product-details h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .product-details p {
            /* font-size: 16px;
            line-height: 1.6; */
        }

        .add-button,
        .Invest_btn {
            width: 120px;
            font-size: 14px;
            display: inline-block;
            margin-top: 20px;
            margin-right: 10px;
            /* Adjust the margin as needed */
        }

        .Invest_btn button {
            padding: 10px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            cursor: pointer;
            width: 100%;
            /* Adjust width to take full available space */
            font-size: 14px;
        }

        .Invest_btn button:hover {
            background-color: #45a049;
        }





        /* added styles */
        .product-photo {
            height: 150px;
            width: 150px;
            border-radius: 200%;
            position: relative;
            top: -480px;
            left: 15px;
        }

        .product-details h1 {
            color: beige;
            position: relative;
            left: 10px;
            top: -550px;
        }

        .product-name {
            color: beige;
            position: relative;
            left: 180px;
            bottom: 650px;
            font-size: 45px;
        }

        .horizontal-line {
            border: 0;
            height: 1px;
            background-color: beige;
            position: relative;
            top: -480px;
        }

        .horizontal-line2 {
            border: 0;
            height: 1px;
            background-color: black;
            position: relative;
            top: -24px;
        }

        .rectangle {
            position: relative;
            top: 200px;
            left: 37px;
            width: 800px;
            height: 500px;
            background-color: beige;
            border-radius: 18px
        }

        .company-name {
            color: beige;
            position: relative;
            left: 185px;
            bottom: 860px;
            font-size: 20px;
        }

        .rectangle2 {
            position: relative;
            top: -68px;
            left: 90px;
            height: 25px;
            border-radius: 18px;
            width: 100px;
            background-color: black;
            opacity: 0.5;
        }

        .phone-label {
            position: relative;
            color: black;
            top: -400px;
            left: 100px;
        }

        .row-phone {
            position: relative;
            color: black;
            top: -370px;
            left: -10px;
        }

        .rectangle3 {
            position: relative;
            top: -14px;
            left: 90px;
            height: 25px;
            border-radius: 18px;
            width: 230px;
            background-color: black;
            opacity: 0.5;
        }

        .gstlabel1 {
            position: relative;
            top: -615px;
            left: 100px;
        }

        .rectangle4 {
            position: relative;
            top: 40px;
            left: 90px;
            height: 25px;
            border-radius: 18px;
            width: 145px;
            background-color: black;
            opacity: 0.5;
        }

        .gstrow1 {
            position: relative;
            top: -582px;
            left: 19px;
        }

        .label2 {
            position: relative;
            top: -808px;
            left: 500px;
        }

        .rectangle5 {
            position: relative;
            top: -143px;
            left: 500px;
            height: 25px;
            border-radius: 18px;
            width: 230px;
            background-color: black;
            opacity: 0.5;
        }

        .row2 {
            position: relative;
            left: 450px;
            top: -775px;
        }

        .label3 {
            position: relative;
            top: -920px;
            left: 500px;
        }

        .rectangle6 {
            position: relative;
            top: -249px;
            left: 500px;
            height: 25px;
            border-radius: 18px;
            width: 90px;
            background-color: black;
            opacity: 0.5;
        }

        .row3 {
            position: relative;
            left: 391px;
            top: -890px;
        }

        .label5 {
            position: relative;
            top: -916px;
            left: 101px;
        }

        .rectangle8 {
            position: relative;
            top: -57px;
            left: 500px;
            height: 25px;
            border-radius: 18px;
            width: 90px;
            background-color: black;
            opacity: 0.5;
        }

        .row5 {
            position: relative;
            left: 42px;
            top: -884px;
        }

        .trans {
            background-color: transparent !important;
        }

        .button-container {
            display: flex;
            justify-content: space-evenly;
            margin-top: 2%;
        }

        .showdetail_btn button,
        .Invest_btn button {
            padding: 10px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            cursor: pointer;
            width: 120px;
            font-size: 14px;
        }

        .showdetail_btn button:hover,
        .Invest_btn button:hover {
            background-color: #45a049;
        }

        .top-right-button {
            position: fixed;
            top: 10px;
            right: 20px;
            padding: 15px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            font-size: 18px;
        }

        .top-right-button:hover {
            background-color: #45a049;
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
    </style>
</head>

<body>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var razorpayKey = 'YOUR_RAZORPAY_KEY_ID';

        function initiatePayment(productId, fundRequired) {
            var options = {
                key: razorpayKey,
                amount: fundRequired * 100,
                currency: 'INR',
                name: "InvestNook",
                description: 'Investment in Startup',
                image: 'https://your-company-logo-url.png',
                order_id: '',
                handler: function (response) {
                    if (response.razorpay_payment_id) {
                        alert('Payment successful! Payment ID: ' + response.razorpay_payment_id);
                        // You may want to perform additional actions, such as updating the database
                    } else {
                        alert('Payment failed!');
                    }
                },
            };

            var rzp = new Razorpay(options);
            rzp.open();
        }

        function redirectToLogin() {
            var confirmLogin = confirm('Please login before investing. Do you want to login now?');
            if (confirmLogin) {
                window.location.href = 'login.html';
            }
        }
    </script>
    <?php include "navbar.php"; ?>
    <h1 style="font-size: 50px; text-align: center;">Current Startups To Invest</h1>
    <div class="container">
        <div class="product-list">



            <h1 class="tt">Products</h1>
            <hr class="horizontal-line2">
            <a href="Productsform.html">
                <img src="plus.svg" class="plus" alt="" />
            </a>
            <?php
            $server = "localhost";
            $user = "root";
            $pssd = "";
            $dbname = "investnook";

            $conn = new mysqli($server, $user, $pssd, $dbname);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT * FROM product_table";
            $result = $conn->query($sql);

            if ($result === false) {
                die("Error in query: " . $conn->error);
            }

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='product-card' onclick=\"window.location.href='?id=" . $row["Product_id"] . "'\">";

                    echo "<img src='" . $row["Company_logo"] . "' alt='Companylogo'>";
                    echo "<div>";
                    echo "<h2>" . $row["Product_Name"] . "</h2>";
                    echo "<p><strong>Company Name:</strong> " . $row["Company_Name"] . "</p>";
                    echo "<p ><strong>Fund Required (in Rs)</strong> <span >" . $row["Fund_Required"] . "</span></p>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "No records found in the database.";
            }
            $conn->close();
            ?>
        </div>
        <div class="product-details">
            <div class="rectangle"></div>
            <hr class="horizontal-line">
            <h1>Product Details</h1>
            <?php
            if (isset($_GET['id'])) {
                $product_id = $_GET['id'];

                // Create connection
                $conn = new mysqli($server, $user, $pssd, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // SQL query to retrieve data for the selected investor
                $sql = "SELECT * FROM product_table WHERE Product_id  = $product_id";
                $result = $conn->query($sql);

                // Check if there are any rows in the result set
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    echo "<div>";
                    echo "<img src='" . $row["Product_Photo"] . "'alt='img' class='product-photo'>";

                    echo "<p class='product-name'>" . $row['Product_Name'] . "</p>";

                    echo '<p ><strong class="phone-label">Company Name</strong> <span class="row-phone">' . $row['Company_Name'] . '</span></p>';

                    echo '<p><strong class="gstlabel1">Description</strong> <span class="gstrow1">' . $row["Product_Description"] . '</span></p>';

                    echo '<p style="
                    margin-top: 5.9rem;
                "><strong class="label2">Phone</strong> <span class="row2">' . $row["Contact"] . '</span></p>';
                    echo '<p style="margin-top: 11rem;"><strong class="label3">Fund Required</strong> <span class="row3">' . $row["Fund_Required"] . '</span></p>';
                    echo '<p><strong style="
                    top: -881px;
                " class="label3">Equity</strong> <span style="
                top: -850px;
                left: 451px;
            " class="row3">' . $row["Equity_Offered"] . '</span></p>';
                    echo '<p><strong class="label5">UPI No.</strong> <span class="row5">' . $row["Small_Business_UPI"] . '</span></p>';
                    echo "</div>";
                    echo "<div class='button-container'>";

                    echo "<button style='
               top: 1;
  position: absolute;
  top: 800px;
  left: 680px;
  top: 800px;
  left: 680px;
  background-color: #4CAF50;
  color: white;
  padding: 10px 20px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  border-radius: 5px;
  border: none;
  cursor: pointer;
  transition: background-color 0.3s
  position: absolute;
           ' class='button' type='button' onclick=\"";
                    echo isset($_SESSION['user_id']) ? "initiatePayment('" . $row["Product_id"] . "', " . $row["Fund_Required"] . ")" : "redirectToLogin()";
                    echo "\">Invest</button>";
                    echo "</div>";

                } else {
                    echo "No details found for the selected investor.";
                }
                $conn->close();
            } else {
                echo "Click on an investor to see details.";
            }
            ?>
        </div>
    </div>
    <footer>
        <div class="row">
            <div class="col">
                <h1>InvestNook.</h1>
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
                    <li><a href="Home.html">Home</a></li>
                    <li><a href="Learn.html">Learn</a></li>
                    <li><a href="Events.html">Events</a></li>
                    <li><a href="Investors Panel.html">Investors Panel</a></li>
                    <li><a href="Products.html">Products</a></li>
                    <li><a href="Signin.html">Sign-in</a></li>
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
                    <a href="https://www.facebook.com"><i class="fa-brands fa-facebook" style="color: #000000;"></i></a>
                    <a href="https://twitter.com"><i class="fa-brands fa-twitter" style="color: #000000;"></i></a>
                    <a href="https://www.whatsapp.com"><i class="fa-brands fa-whatsapp" style="color: #000000;"></i></a>
                    <a href="https://www.pinterest.com"><i class="fa-brands fa-pinterest"
                            style="color: #000000;"></i></a>
                </div>
            </div>
        </div>
        <hr>
        <p class="copyright">InvestNook © 2024 - All Rights Reserved.</p>
    </footer>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Toggle menu on menu icon click
            var menuToggle = document.querySelector(".menu-toggle");
            menuToggle.addEventListener("click", function () {
                var menu = document.querySelector(".menu");
                menu.classList.toggle("active");
            });
        });
    </script>
</body>

</html>