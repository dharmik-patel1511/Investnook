<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details</title>
    <!-- <link rel="stylesheet" href="home.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            margin: 20px;
        }

        .event-container {
            max-width: 800px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-top: 5vh;
            color: white;
        }

        p {
            margin: 5px 0;
            color: white;
        }

        .eventdetail {
            text-align: center;
            font-size: 20px;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            /* Ensure you have imported the Inter font */
            background-color: black;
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


        .container {
            display: flex;
            justify-content: space-between;
            padding: 2%;
        }

        .Event-list {
            width: 30%;
        }

        .Event-details {
            width: 65%;
        }

        .Event-list,
        .Event-details {
            background-color: #333;
            padding: 20px;
            border-radius: 8px;
        }

        .event-card {
            cursor: pointer;
            padding: 10px;
            margin-bottom: 10px;
            background-color: #444;
            border-radius: 4px;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
        }


        .event-card:hover {
            background-color: #555;
        }

        .Event-details h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .Event-details p {
            font-size: 16px;
            line-height: 1.6;
        }

        .event-card img {
            width: 100px;
            /* Adjust the width of the image as needed */
            height: auto;
            margin-right: 20px;
            border-radius: 50%;
            /* To make it circular */
        }
    </style> -->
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

        .Event-list {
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

        .Event-details {
            width: calc(65% - 20px);
            background-color: black;
            padding: 20px;
            border-radius: 18px;
            height: 700px;
        }

        .Event-card {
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

        .Event-card p {
            position: relative;
            bottom: 10px;
            left: 2px;
        }

        .Event-card img {
            width: 50px;
            /* Adjust the width of the image as needed */
            height: 50px;
            margin-right: 20px;
            border-radius: 200px;
            position: relative;
            top: -5px;
            /* To make it circular */
        }

        .Event-card:hover {
            background: rgb(214, 214, 192);
            border-radius: 18px;
            border-bottom: 0.5px solid black;
            border-top: 0.5px solid black;
            transition: all 0.5s ease-in;
        }

        .Event-details h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .Event-details p {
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

        .Event-photo {
            height: 150px;
            width: 150px;
            border-radius: 200%;
            position: relative;
            top: -450px;
            left: 15px;


        }

        .Event-details h1 {
            color: beige;
            position: relative;
            left: 10px;
            top: -470px;
        }

        .Event-name {
            color: beige;
            position: relative;
            left: 180px;
            bottom: 600px;
            font-size: 45px;
        }

        .horizontal-line {
            border: 0;
            height: 1px;
            background-color: beige;
            position: relative;
            top: -400px;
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
            top: -450px;
            left: 100px;
        }

        .row-phone {
            position: relative;
            color: black;
            top: -420px;
            left: 53px;
        }

        .email-label {
            position: relative;
            top: -613px;
            left: 100px;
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
            left: 8px;
        }

        .label2 {
            position: relative;
            top: -600px;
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
            left: 380px;
            top: -570px;
        }

        .label3 {
            position: relative;
            top: -920px;
            left: 500px;
        }

        .rectangle6 {
            position: relative;
            top: -86px;
            left: 500px;
            height: 25px;
            border-radius: 18px;
            width: 90px;
            background-color: black;
            opacity: 0.5;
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

        .rectangle7 {
            position: relative;
            top: -115px;
            left: 500px;
            height: 25px;
            border-radius: 18px;
            width: 45px;
            background-color: black;
            opacity: 0.5;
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
            left: 395px;
            top: -719px;
        }
        .trans{
            background-color: transparent!important;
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
    <header>
        <div class="logo">
            <a href="#" style="font-size: 30px; color: beige;">INVE$TNOOK</a>
        </div>
        <nav>
            <ul>
                <li><a href="Home.php">Home</a></li>
                <li><a href="investor_retrive.php">Investor Panel</a></li>
                <li><a href="Product_retrive.php">Products</a></li>
                <li><a href="Events.php">Events</a></li>
                <li><a href="Learn.php">Learn</a></li>
                <li><a href="login.html">Sign In</a></li>
                <li><a href="signup.html">Sign Up</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>


    <div class="container">
        <!-- <div class="eventdetail"> -->
            <!-- </div> -->
            <div class="Event-list">
            <h1 class="tt">Virtual Event</h1>
            <hr class="horizontal-line2">
            <a href="EventForm.html">
                <img src="plus.svg" class="plus" alt="" />
            </a>
            <?php
            $server = "localhost";
            $user = "root";
            $pssd = "";
            $dbname = "investnook";

            // Create a connection
            $conn = new mysqli($server, $user, $pssd, $dbname);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT * FROM event";

            // Execute the query
            $result = $conn->query($sql);

            // Check if there are rows in the result set
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='Event-card' onclick=\"window.location.href='?id=" . $row["E_id"] . "'\">";
                    echo "<img src='" . $row["event_logo"] . "' alt='img'>";
                    echo "<div>";
                    echo "<h2>" . $row['E_Name'] . "</h2>";
                    echo "<p><strong>Business Institution:</strong> " . $row['B_I_Name'] . "</p>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "No results found";
            }
            // Close the connection
            $conn->close();
            ?>
        </div>
        <div class="Event-details">
        <div class="rectangle"></div>

            <hr class="horizontal-line">
            <h1>Event Details</h1>
            <?php
            $server = "localhost";
            $user = "root";
            $pssd = "";
            $dbname = "investnook";
            if (isset($_GET['id'])) {
                $Event_id = $_GET['id'];

                // Create connection
                $conn = new mysqli($server, $user, $pssd, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // SQL query to retrieve data for the selected investor
                $sql = "SELECT * FROM event WHERE E_id = $Event_id";
                $result = $conn->query($sql);

                // Check if there are any rows in the result set
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    echo "<div>";
                    echo "<img class='Event-photo' src='" . $row["event_logo"] . "' alt='img'>";

                    echo "<p class='Event-name'> " . $row['E_Name'] . "</p>";
                    echo '<p><strong class="phone-label">Category</strong> <span class="row-phone">'  . $row['Category']. '</span></p>';

                    echo '<p><strong class="email-label">Name</strong> <span class="email-value">' . $row['B_I_Name'] . '</span></p>';

                    echo '<p style="
                    margin-top: 6rem;
                "><strong class="label2">Events Platform :</strong> <span class="row2"> ' . $row["M_Platform"] . '</span></p>';

                    echo '<p><strong class="label5">Meeting Id:</strong> <span style="left:425px;top:-727px;" class="row5">' . $row["meet_id"] . '</span></p>';
                    echo "</div>";
                } else {
                    echo "No details found for the selected Event.";
                }
                $conn->close();
            } else {
                echo "Click on an Event to see details.";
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