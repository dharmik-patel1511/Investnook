<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <style>
       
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
    </style>
  </head>
  <body>
  <header>
        <div class="logo">
            <a href="#" style="font-size: 30px; color: beige;">INVE$TNOOK</a>
        </div>
        <div class="menu-toggle">
            <i class="fas fa-bars"></i>
        </div>
        <nav>
            <ul class="menu">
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
   
  </body>
</html>
