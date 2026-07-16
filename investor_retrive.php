<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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

        /* nav a:hover {
            border-bottom: 1px solid beige;
        } */

        .container {
            display: flex;
            justify-content: space-between;
            padding: 2%;
        }

        .investor-list {
            height: 700px;
            width: 350px;
            background-color: beige;
            padding: 20px;
            border-radius: 15px;
            overflow-x: hidden;
            overflow-y: auto;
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

        .investor-details {
            width: calc(65% - 20px);
            background-color: black;
            padding: 20px;
            border-radius: 18px;
            height: 700px;
        }

        .investor-card {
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

        .investor-card p {
            position: relative;
            bottom: 10px;
            left: 2px;
        }

        .investor-card img {
            width: 50px;
            /* Adjust the width of the image as needed */
            height: 50px;
            margin-right: 20px;
            border-radius: 200px;
            position: relative;
            top: -5px;
            /* To make it circular */
        }

        .investor-card:hover {
            background: rgb(214, 214, 192);
            border-radius: 18px;
            border-bottom: 0.5px solid black;
            border-top: 0.5px solid black;
            transition: all 0.5s ease-in;
        }

        .investor-details h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .investor-details p {
            /* font-size: 16px;
            line-height: 1.6; */

        }

        .add-button {
            padding: 15px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            font-size: 18px;
            text-decoration: none;
            transition: background-color 0.3s;
            margin-top: 20px;
        }

        .add-button:hover {
            background-color: #45a049;
        }

        .investor-photo {
            height: 150px;
            width: 150px;
            border-radius: 200%;
            position: relative;
            top: -480px;
            left: 15px;


        }

        .investor-details h1 {
            color: beige;
            position: relative;
            left: 10px;
            top: -480px;
        }

        .investor-name {
            color: beige;
            position: relative;
            left: 180px;
            bottom: 680px;
            font-size: 45px;
        }

        .horizontal-line {
            border: 0;
            height: 1px;
            background-color: beige;
            position: relative;
            top: -410px;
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
            height: 400px;
            background-color: beige;
            border-radius: 18px
        }

        .company-name {
            color: beige;
            position: relative;
            left: 185px;
            bottom: 760px;
            font-size: 20px;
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
            top: -360px;
            left: 53px;
        }

        .email-label {
            position: relative;
            top: -613px;
            left: 100px;
        }

        .email-value {
            position: relative;
            top: -581px;
            left: 58px;
        }

        .gstlabel1 {
            position: relative;
            top: -615px;
            left: 100px;
        }


        .gstrow1 {
            position: relative;
            top: -582px;
            left: 8px;
        }

        .label2 {
            position: relative;
            top: -550px;
            left: 500px;
        }


        .row2 {
            position: relative;
            left: 380px;
            top: -520px;
        }

        .label3 {
            position: relative;
            top: -920px;
            left: 500px;
        }

        .row3 {
            position: relative;
            left: 352px;
            top: -890px;
        }

        .label4 {
            position: relative;
            top: -795px;
            left: 500px;
        }


        .row4 {
            position: relative;
            left: 405px;
            top: -766px;
        }

        .label5 {
            position: relative;
            top: -748px;
            left: 500px;
        }


        .row5 {
            position: relative;
            left: 395px;
            top: -719px;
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
   <?php include "navbar.php"; ?>
    <div class="container">
        <div class="investor-list">
            <h1 class="tt">Investors</h1>
            <hr class="horizontal-line2">
            <a href="investorform.html">
                <img src="plus.svg" class="plus" alt="" />
            </a>
            <?php
            $server = "localhost";
            $user = "root";
            $password = "";
            $dbname = "Investnook";

            // Create connection
            $conn = new mysqli($server, $user, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // SQL query to retrieve data from the database
            $sql = "SELECT * FROM investor_database";
            $result = $conn->query($sql);

            // Check if there are any rows in the result set
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='investor-card' onclick=\"window.location.href='?id=" . $row["id"] . "'\">";
                    echo "<img src='" . $row["Photo"] . "' alt='img'>";
                    echo "<div>";
                    echo "<h2>" . $row['Name'] . "</h2>";
                    echo "<p><strong></strong> " . $row['C_Name'] . "</p>";

                    // Add other details as needed
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "No records found in the database.";
            }
            $conn->close();
            ?>
        </div>
        <div class="investor-details">
            <div class="rectangle"></div>
           

            <hr class="horizontal-line">
            <h1>Investor Details</h1>
            <?php
            if (isset($_GET['id'])) {
                $investor_id = $_GET['id'];

                // Create connection
                $conn = new mysqli($server, $user, $password, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // SQL query to retrieve data for the selected investor
                $sql = "SELECT * FROM investor_database WHERE id = $investor_id";
                $result = $conn->query($sql);

                // Check if there are any rows in the result set
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    echo "<div>";
                    echo "<img src='" . $row["Photo"] . "' alt='img' class='investor-photo'>";

                    echo "<p class='investor-name'>" . $row['Name'] . "</p>";

                    echo '<p><strong class="phone-label">Phone</strong> <span class="row-phone">' . $row['Phone'] . '</span></p>';

                    echo '<p><strong class="email-label">Email</strong> <span class="email-value">' . $row['Email'] . '</span></p>';

                    echo "<p class='company-name'>" . $row["C_Name"] . "</p>";

                    echo '<p><strong class="gstlabel1">GST Number</strong> <span class="gstrow1">' . $row["GST_Num"] . '</span></p>';

                    echo '<p><strong class="label2">Invested Company</strong> <span class="row2">' . $row["Invested_C"] . '</span></p>';
                    echo '<p><strong class="label3">GST Invested Amount</strong> <span class="row3">' . $row["Amount"] . '</span></p>';
                    echo '<p><strong class="label4">Investing Since</strong> <span class="row4">' . $row["Investing_year"] . '</span></p>';
                    echo '<p><strong class="label5">Area Of Interest</strong> <span class="row5">' . $row["AOI"] . '</span></p>';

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
                <li><a href="Home.html">Home</a></li>
                <li><a href="Learn.html">Learn</a></li>
                <li><a href="Events.html">Events</a></li>
                <li><a href="Investors Panel.html">Investors Panel</a></li>
                <li><a href="Products.html">Products</a></li>
                <li><a href="Signin.html">Sign-in</a></li>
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
                <a href="https://www.facebook.com"><i class="fa-brands fa-facebook" style="color: #000000;"></i></a>
                <a href="https://twitter.com"><i class="fa-brands fa-twitter" style="color: #000000;"></i></a>
                <a href="https://www.whatsapp.com"><i class="fa-brands fa-whatsapp" style="color: #000000;"></i></a>
                <a href="https://www.pinterest.com"><i class="fa-brands fa-pinterest" style="color: #000000;"></i></a>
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