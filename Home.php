<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>InvestNook.</title>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@2.0.0/dist/iconify-icon.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.6.1/gsap.js"></script>
    <script src="https://kit.fontawesome.com/85bda651b8.js"></script>
    <link rel="stylesheet" href="home1.css" />
    <script src="home.js"></script>
    <style>
      * {
  margin: 0;
  padding: 0;
}
body {
  background-color: #000;
  color: #fff;
  width: 100%;
  height: 100vh;
  overflow: auto;
  overflow-x: hidden;
}

.animation {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 100px;
  font-family: "Monument";
  font-weight: bolder;
  width: 100%;
  height: 100vh;
  color: beige;
}
.txt {
  position: absolute;
  display: flex;
  align-items: center;
  text-align: start;
  font-size: 60px;
  font-family: "Dx Sitrus";
  width: 100%;
  height: 100vh;
  opacity: 0;
  left: 40px;
  /* background: linear-gradient(90deg, beige 0%, #00ffff 100%); */
  background-color: beige;
  -webkit-background-clip: text;
  background-clip: none;
  -webkit-text-fill-color: transparent;
}
.move {
  position: relative;
  top: 350px;
  left: 10px;
  z-index: -1;
  opacity: 0;
  border-radius: 300px;
}
.link {
  position: absolute;
  top: 1.7px;
  right: 300px;
  width: 800px;
  height: 78px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.link .ul {
  list-style: none;
  display: flex;

  opacity: 0;
}
.link .ul li {
  margin: 10px 13px;
  padding: 10px;
}
.link .ul li a {
  text-decoration: none;
  color: beige;
  font-size: 18px;
  font-family: "Monument";
}
.animation1 {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 100px;
  font-family: "Monument";
  font-weight: bolder;
  width: 100%;
  height: 100vh;
}
.anim .btn {
  opacity: 0;
}
.btn {
  border: 1.5px solid beige;
  color: beige;
  padding: 7px 10px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  cursor: pointer;
  border-radius: 20px;
  position: relative;
  overflow: hidden;
  top: 280px;
  left: 40px;
}
.btn span {
  font-family: "IBM Plex Sans", sans-serif;
  position: relative;
  z-index: 1;
}
.btn:hover {
  color: black;
}
.btn::before {
  content: "";
  position: absolute;
  top: var(--y);
  left: var(--x);
  transform: translate(-50%, -50%);
  width: 0px;
  height: 0px;
  border-radius: 50%;
  background: beige;
  transition: width 0.5s, height 0.5s;
}
.btn:hover::before {
  width: 300px;
  height: 300px;
}
.rectangle {
  position: relative;
  display: inline-block;
  height: 400px;
  width: 300px;
  background-color: #f5f5dc;
  border-radius: 30px;
  left: 965px;
  top: -78px;
  opacity: 0;
  z-index: -1;
}
.half-circle {
  position: relative;
  left: 767px;
  bottom: 1055px;
  opacity: 0;
  z-index: 1;
}
.half-circle2 {
  height: 680px;
  position: relative;
  top:  -500px;
  left: 930px;
  width: 390px;
  background: #f5f5dc;
  border-radius: 20px;
  background-color: #151515;
  opacity: 0;
  background-image: radial-gradient(
      #8c8a84 0.7000000000000001px,
      transparent 0.7000000000000001px
    ),
    radial-gradient(#8c8a84 0.7000000000000001px, #000 0.7000000000000001px);
  background-size: 28px 28px;
  background-position: 0 0, 14px 14px;
  box-shadow: 0px 0px 40px 0px #8c8a84;
}
.com {
  height: 130px;
  width: 320px;
  border-radius: 20px;
  position: relative;
  top: 30px;
  left: 100px;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(200px);
  border: 0.5px solid #454545;
  box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.37);
}
.comt {
  color: beige;
  position: relative;
  top: 30px;
  left: 30px;
  font-size: 50px;
}
.comtt {
  color: rgba(245, 245, 220, 0.644);
  position: relative;
  left: 160px;
  top: 35px;
}
.com2 {
  height: 130px;
  width: 200px;
  border-radius: 20px;
  position: relative;
  top: 60px;
  left: 220px;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(200px);
  border: 0.5px solid #454545;
  box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.37);
}
.comtt2 {
  color: rgba(245, 245, 220, 0.644);
  position: relative;
  left: 70px;
  top: 35px;
}
.com3 {
  height: 130px;
  width: 200px;
  border-radius: 20px;
  position: relative;
  top: 90px;
  left: 220px;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(200px);
  border: 0.5px solid #454545;
  box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.37);
}
.com4 {
  height: 130px;
  width: 320px;
  border-radius: 20px;
  position: relative;
  top: 120px;
  left: 100px;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(200px);
  border: 0.5px solid #454545;
  box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.37);
}
.comtt3 {
  color: rgba(245, 245, 220, 0.644);
  position: relative;
  left: 115px;
  top: 35px;
}
.x66 {
  position: relative;
  top: -75px;
  left: 775px;
  height: 300px;
  width: 300px;
  z-index: 1;
  background: linear-gradient(
    135deg,
    rgba(255, 255, 255, 0.1),
    rgba(255, 255, 255, 0)
  );
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(200px);
  border-radius: 500px;
  border: 1px solid rgba(255, 255, 255, 0.18);
  box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.37);
  opacity: 0;
}
.trust {
  position: relative;
  justify-content: center;
  align-items: center;
  color: beige;
  bottom: 600px;
  left: 650px;
  font-weight: larger;
  opacity: 0.4;
}
img {
  width: 100px;
  height: 100px;
}
.slider {
  margin-top: 70px;
  position: relative;
  bottom: 700px;
  padding: 8em 2em;
}
.slide-track {
  width: 70%;
  display: flex;
  position: relative;
  left: 200px;
  gap: 8em;
  overflow: hidden;
  animation: scroll-left-to-right 20s linear infinite;
}

@keyframes scroll-left-to-right {
  0% {
    transform: translateX(0);
  }
  100% {
    transform: translateX(-100%);
  }
}
.ci {
  display: flex;
  position: relative;
  justify-content: center;
}
.c1 {
  background-color: #f5f5db;
  background-image: linear-gradient(315deg, black 0%, beige 74%);
  height: 400px;
  width: 400px;
  border-radius: 50%;
  position: relative;
  top: -300px;
  left: 990px;
  opacity: 0.6;
}
.c2 {
  background-color: #f5f5db;
  background-image: linear-gradient(315deg, black 0%, beige 74%);

  height: 250px;
  width: 250px;
  border-radius: 50%;
  position: relative;
  top: -200px;
  opacity: 0.6;
}
.c3 {
  background-color: #f5f5db;
  background-image: linear-gradient(315deg, black 0%, beige 74%);

  height: 150px;
  width: 150px;
  border-radius: 50%;
  position: relative;
  top: 300px;
  left: 80px;
  opacity: 0.6;
}
.c4 {
  background-color: #f5f5db;
  background-image: linear-gradient(315deg, black 0%, beige 74%);

  height: 200px;
  width: 200px;
  border-radius: 50%;
  position: relative;
  top: 450px;
  left: 200px;
  opacity: 0.6;
}
.c5 {
  background-color: #f5f5db;
  background-image: linear-gradient(315deg, black 0%, beige 74%);

  height: 400px;
  width: 400px;
  border-radius: 50%;
  position: relative;
  right: 950px;
  top: 200px;
  opacity: 0.6;
}
.rice {
  width: 500px;
  height: 150px;
  padding: 30px;
  margin: 30px;
  position: relative;
  left: 130px;
  right: 250px;
  bottom: 600px;
  background: linear-gradient(
    135deg,
    rgba(255, 255, 255, 0.1),
    rgba(255, 255, 255, 0)
  );
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(200px);
  border-radius: 30px;
  border: 1px solid rgba(255, 255, 255, 0.18);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
}
.r {
  font-family: "IBM Plex Sans", sans-serif;
  color: beige;
  position: relative;
  bottom: 20px;
  font-size: large;
}
.ar {
  position: relative;
  display: flex;
  bottom: 10px;
  right: 10px;
}
.m3 {
  font-family: "IBM Plex Sans", sans-serif;
  color: beige;
  position: relative;
  font-size: large;
  bottom: 30px;
  left: 150px;
  bottom: 120px;
  letter-spacing: 1px;
}

.main {
  width: 250px;
  height: 400px;
  background-color: beige;
  border-right: 1px solid #000;
  border-bottom: 1px solid #000;
  padding: 30px;
  margin: 30px;
  background: linear-gradient(
    135deg,
    rgba(255, 255, 255, 0.1),
    rgba(255, 255, 255, 0)
  );
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border-radius: 30px;
  border: 1px solid rgba(255, 255, 255, 0.18);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
  position: relative;
  bottom: 600px;
  left: 130px;
  right: 250px;
}
.m {
  font-family: "IBM Plex Sans", sans-serif;
  color: beige;
  position: relative;
  font-size: large;
  bottom: 20px;
}
.la {
  position: relative;
  justify-content: center;
  display: flex;
  bottom: 10px;
}
.m2 {
  position: relative;
  text-align: center;
  color: beige;
  font-family: "IBM Plex Sans", sans-serif;
  letter-spacing: 1px;
  top: 20px;
}

.side1 {
  width: 700px;
  height: 270px;
  background-color: beige;
  border-bottom: 1px solid #000;
  border-right: 1px solid #000;
  padding: 30px;
  margin: 30px;
  background: linear-gradient(
    135deg,
    rgba(255, 255, 255, 0.1),
    rgba(255, 255, 255, 0)
  );
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border-radius: 30px;
  border: 1px solid rgba(255, 255, 255, 0.18);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
  position: relative;
  bottom: 962px;
  left: 470px;
}
.s11 {
  font-family: "IBM Plex Sans", sans-serif;
  color: beige;
  position: relative;
  font-size: large;
  bottom: 265px;
}
.s12 {
  font-family: "IBM Plex Sans", sans-serif;
  color: beige;
  position: relative;
  font-size: large;
  bottom: 50px;
  letter-spacing: 1px;
  text-align: center;
}
.ean {
  position: relative;
  display: flex;
  bottom: 40px;
  justify-content: center;
}
.side2 {
  width: 450px;
  height: 150px;
  background-color: #f6c;
  border-right: 1px solid #000;
  border-bottom: 1px solid #000;
  padding: 30px;
  margin: 30px;
  background: linear-gradient(
    135deg,
    rgba(255, 255, 255, 0.1),
    rgba(255, 255, 255, 0)
  );
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border-radius: 30px;
  border: 1px solid rgba(255, 255, 255, 0.18);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
  position: relative;
  bottom: 1696px;
  left: 725px;
  right: 250px;
}
.sa {
  position: relative;
  display: flex;
  bottom: 27px;
  right: 40px;
}
.s24 {
  font-family: "IBM Plex Sans", sans-serif;
  color: beige;
  position: relative;
  font-size: large;
  bottom: 180px;
  left: 165px;
  letter-spacing: 1px;
}
.s22 {
  font-family: "IBM Plex Sans", sans-serif;
  color: beige;
  position: relative;
  font-size: large;
  bottom: 218px;
}
.st {
  color: beige;
  font-family: "IBM Plex Sans", sans-serif;
  font-size: 140px;
  position: absolute;
  top: 40px;
  left: 560px;
  letter-spacing: -8px;
}
.aaa {
  position: relative;
  top: -320px;
}
.at {
  font-size: 150px;
  font-family: "IBM Plex Sans", sans-serif;
  color: beige;
  display: flex;
  position: relative;
  align-items: center;
  justify-content: center;
  min-width: 280px;
  bottom: 500px;
  z-index: 1;
}
.at span {
  position: relative;
}
.at span::before {
  content: "Honestly";
  color: black;
  animation: words 20s infinite;
}
.at span::after {
  content: "";
  position: absolute;
  width: calc(100% + 8px);
  height: 100%;
  background-color: beige;
  border-left: 2px solid beige;
  right: -8px;
  animation: cursor 0.5s infinite, typing 20s steps(14) infinite;
}
@keyframes cursor {
  to {
    border-left: 2px solid black;
  }
}
@keyframes words {
  0%,
  20% {
    content: "Thoughtfully.";
  }
  21%,
  40% {
    content: "Actively.";
  }
  41%,
  60% {
    content: "Transparently.";
  }
  61%,
  80% {
    content: "Humanly.";
  }
  81%,
  100% {
    content: "Openly.";
  }
}
@keyframes typing {
  10%,
  15%,
  30%,
  35%,
  50%,
  55%,
  70%,
  75%,
  90%,
  95% {
    width: 0;
  }
  5%,
  20%,
  25%,
  40%,
  45%,
  60%,
  65%,
  80%,
  85% {
    width: calc(100% + 8px);
  }
}
.horizontal-line2 {
  border: none; /* Remove default border */
  height: 2px; /* Set height of the line */
  width: 1300px;
  background-color: black; /* Set color of the line */
  margin: 20px 0; /* Add some margin for spacing */
  position: relative;
  bottom: 900px;
  z-index: 1;
  left: 70px;
}
.wa {
  height: 700px;
  width: 100%;
  background-color: beige;
  position: relative;
  bottom: 1100px;
  border-radius: 80px;
}
.wealth {
  font-size: 20px;
  font-family: "Courier New", Courier, monospace;
  color: black;
  font-weight: lighter;
  position: relative;
  left: 70px;
  bottom: 880px;
  z-index: 1;
}
.fl {
  position: relative;
  bottom: 300px;
}
.headdd {
  color: beige;
  position: relative;
  justify-content: center;
  text-align: center;
  bottom: 1300px;
  font-size: 30px;
  margin-top: 200px;
}
.square {
  width: 350px;
  height: 400px;
  border-radius: 40px;
  position: relative;
  bottom: 1100px;
left: 100px;
  background-color: beige;
}
.in {
  position: relative;
  top: 30px;
  left: 40px;
  color: #000;
}
.inn {
  font-size: 38px;
  position: relative;
  top: 95px;
  color: #000;
}
.horizontal-line22 {
  border: none;
  height: 1px;
  width: 270px;
  background-color: black;
  position: relative;
  top: 84px;
  left: -40px;
}
.innn {
  position: relative;
  top: 130px;
  line-height: 25px;
}
.tommy {
  height: 100px;
  width: 100px;
  position: relative;
  left: 170px;
  bottom: 150px;
}
.square2 {
  width: 350px;
  height: 400px;
  border-radius: 40px;
  position: relative;
  background-color: beige;
  bottom: 1500px;
  left: 650px;
}
.in {
  position: relative;
  top: 30px;
  left: 40px;
}
.inn {
  font-size: 38px;
  position: relative;
  top: 95px;
}
.horizontal-line22 {
  border: none;
  height: 1px;
  width: 270px;
  background-color: black;
  position: relative;
  top: 84px;
  left: -40px;
}
.innn {
  position: relative;
  top: 130px;
  line-height: 25px;
}
.tom {
  height: 100px;
  width: 100px;
  position: relative;
  left: 140px;
  bottom: 150px;
}
.tom1 {
  height: 100px;
  width: 100px;
  position: relative;
  left: 100px;
  bottom: 149px;
}
.square3 {
  width: 350px;
  height: 400px;
  border-radius: 40px;
  position: relative;
  bottom: 1900px;
  left: 1200px;
  background-color: #f5f5dc;
}
.in {
  position: relative;
  top: 30px;
  left: 40px;
}
.inn3 {
  font-size: 38px;
  position: relative;
  top: 95px;
}
.horizontal-line22 {
  border: none;
  height: 1px;
  width: 270px;
  background-color: black;
  position: relative;
  top: 84px;
  left: -40px;
}
.innn {
  position: relative;
  top: 130px;
  line-height: 25px;
}
.tom {
  height: 100px;
  width: 100px;
  position: relative;
  left: 180px;
  bottom: 150px;
}
footer {
  width: 100%;
  position: relative;
  bottom: 0;
  color: black;
  background-color: beige;
  border-top-left-radius: 125px;
  padding: 100px 0px 30px;
  font-size: 13px;
  font-family: "Courier New", Courier, monospace;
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
.h33 {
  position: relative;
  left: -38px;
}
.email {
  width: fit-content;
  border-bottom: 1px solid #ccc;
  margin: 20px 0;
}
ul li {
  list-style: none;
  margin-bottom: 15px;
}
ul li a {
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
  text-align: center;
}


</style>
  </head>
  <body>
    <div class="animation">INVE$TNOOK.</div>
    <div class="txt">
      The Ultimate Platform <br />For Investors & <br />
      Start Ups.
    </div>
    <div class="link">
      <ul class="ul">
        <li><a href="Home.php">Home</a></li>
        <li><a href="Learn.php">Learn</a></li>
        <li><a href="investor_retrive.php">Investor Panel</a></li>
        <li><a href="Events.php">Events</a></li>
        <li><a href="Product_retrive.php">Products</a></li>
      </ul>
    </div>
    <div class="move">
      <script
        src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs"
        type="module"
      ></script>

      <dotlottie-player
        src="https://lottie.host/3d20de88-b664-4e54-aa90-49d92a48c9e7/8dXOxLuF3n.json"
        background="transparent"
        speed="1"
        style="width: 300px; height: 300px"
        loop
        autoplay
      ></dotlottie-player>
    </div>
    <div class="anim">
      <a href="signup.html" class="btn"><span>Get Started</span></a>
      <script>
        const btn = document.querySelector(".btn");
        btn.onmousemove = function (e) {
          const x = e.pagex - btn.offsetleft;
          const y = e.pagey - btn.offsettop;

          btn.style.setproperty("--x", x + "px");
          btn.style.setproperty("--y", y + "px");
        };
      </script>
    </div>
    <div class="x66"></div>
    <div class="half-circle2">
      <div class="com">
        <h1 class="comt">
          $117M
        </h1>
        <p class="comtt">
          Assets On Platform.
        </p>
      </div>
      <div class="com2">
        <h1 class="comt">
          85k+
        </h1>
        <p class="comtt2">
          Active Investors.
        </p>
      </div>
      <div class="com3">
        <h1 class="comt">
          12k+
        </h1>
        <p class="comtt2">
          Active Startups.
        </p>
      </div>
      <div class="com4">
        <h1 class="comt">
          $8M
        </h1>
        <p class="comtt3">
          Raised By Active Startups.
        </p>
      </div>
    </div>
    <div class="half-circle">
      <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> 

    <dotlottie-player src="https://lottie.host/973ca8f5-4dcf-4b92-8aa9-a43faf29fa64/MyVjtxxdFW.json" background="transparent" speed="0.6" style="width: 300px; height: 300px;" loop autoplay></dotlottie-player>
    </div>
    <script>
      const tl = gsap.timeline();
      tl.to(".animation", {
        fontSize: "24px",
        position: "absolute",
        height: "80px",
        width: "250px",
        duration: 3,
        delay: 2,
      });
      tl.to(".txt", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
      tl.to(".ul", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
      tl.to(".btn", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
      tl.to(".move", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
      tl.to(".half-circle2", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
      tl.to(".x66", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
      tl.to(".half-circle", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
      tl.to(".rectangle", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
      tl.to(".rectangle2", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
      tl.to(".rectangle3", {
        opacity: 1,
        duration: 0.8,
        stagger: 0.25,
      });
    </script>
    
    <div class="trust">
      <p class="sharks">Trusted By #Sharks.</p>
    </div>
    <div class="slider">
  <div class="slide-track">
    <div class="slide">
      <img src="https://cdn.freebiesupply.com/images/large/2x/starbucks-logo-black-and-white.png" alt="">
    </div>
    <div class="slide">
      <img src="https://cdn.freebiesupply.com/logos/large/2x/general-electric-black-logo-png-transparent.png" alt="">
    </div>
    <div class="slide">
      <img src="https://cdn.freebiesupply.com/logos/large/2x/nfl-logo-png-transparent.png" alt="">
    </div>
    <div class="slide">
      <img src="https://cdn.freebiesupply.com/logos/large/2x/general-electric-black-logo-png-transparent.png" alt="">
    </div>
    <div class="slide">
      <img src="https://cdn.freebiesupply.com/images/large/2x/starbucks-logo-black-and-white.png" alt="">
    </div>
  </div>
</div>
<script>
  const slideTrack = document.querySelector('.slide-track');
  slideTrack.addEventListener('animationend', () => {
    slideTrack.style.animation = 'scroll-right-to-left 20s linear infinite'; // Restart animation on animation end
  });
</script>


    
    <div class="aaa">
    <div class="ci">
      <div class="c1"></div>
      <div class="c2"></div>
      <div class="c3"></div>    
      <div class="c4"></div>
      <div class="c5"></div>
  </div>
          <div class="rice">
              <p class="r">
                  Investors Panel
              </p>
              <div class="ar">
                  <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> 
  
      <dotlottie-player src="https://lottie.host/52d7a0c1-b9d2-48ee-9079-731d7ff5a9a0/eKfOvIWI9f.json" background="transparent" speed="1" style="width: 150px; height: 150px;" loop autoplay></dotlottie-player>
              </div>
              <p class="m3">
                  Take control of your financial future and  <br> unlock the potential of your investments.
              </p> 
          </div>
          <div class="main">
              <p class="m">
                  Learn
              </p>
              <div class="la">
                  <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> 
  
      <dotlottie-player src="https://lottie.host/ec3f7145-16a9-4feb-8192-ee216e9a1c52/fAd1n56FcE.json" background="transparent" speed="1" style="width: 250px; height: 250px;" loop autoplay></dotlottie-player>
              </div> 
              <p class="m2">
                  Seamless integration across devices for on-the-go learning.
              </p> 
          </div>
          <div class="side1">
              <div class="ean">
                  <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> 
  
      <dotlottie-player src="https://lottie.host/e3d83336-5405-4fb4-b490-e8e53cee0162/26ksxOqoBD.json" background="transparent" speed="1" style="width: 250px; height: 250px;" loop autoplay></dotlottie-player>
              </div>
              <p class="s11">
                  EVENTS
              </p>
              <p class="s12">
                  Experience the power of face-to-face communication, no matter where you are. Let's redefine how you connect and collaborate!
              </p>
          </div>
          <div class="side2">
              <div class="sa">
                  <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> 
  
      <dotlottie-player src="https://lottie.host/25e04fa2-a44c-4fa0-bcf4-1650d85975c2/m24mXuoLfQ.json" background="transparent" speed="1" style="width: 200px; height: 200px;" loop autoplay></dotlottie-player>
              </div>
              <p class="s22">
                  PRODUCTS
              </p>
              <p class="s24">
                  Start browsing now and discover <br> the perfect buisness<br> for your investments!
              </p>
          </div>
          <div class="side3">
              <p class="st">
                  SERVICES
              </p>
          </div>
      </script>
      </div>
    </div>
    <div class="fl">
    <div class="at">
      <span></span>
  </div>
  <div class="wealth">
      <p>
          This is how your wealth should be treated.
      </p>
  </div>
  <hr class="horizontal-line2">
  <div class="wa">
  </div>
</div>
<div class="headdd">
  <h1>How It Works?</h1>
</div>
<div class="square">
  <div class="in">
    <p>
      Step 1
    </p>
    <p class="inn">
      Login.
    </p>
    <hr class="horizontal-line22">
    <p class="innn">
      Simply navigate to our website and click<br> on the "Login" button located at the <br>top right corner of the page.
    </p>
    <img src="prenium.jpg" alt="" class="tommy">
  </div>
</div>
<div class="square2">
  <div class="in">
    <p>
      Step 2
    </p>
    <p class="inn">
      Register.
    </p>
    <hr class="horizontal-line22">
    <p class="innn">
      Unlock access to exclusive features <br> and content available only to <br>registered users.
    </p>
    <img src="dynamic-color.jpg" alt="" class="tom">
    <img src="dynamic-color1.jpg" alt="" class="tom1">
    
  </div>
</div>
<div class="square3">
  
  <div class="in">
    <p>
      Step 3
    </p>
    <p class="inn3">
      Start Funding.
    </p>
    <hr class="horizontal-line22">
    <p class="innn">
      Choose the funding option that best <br>suits your budget  and <br>preferences.
    </p>
    <img src="dynamic-color3.jpg" alt="" class="tom">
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
          <h3 class="h33">Links <div class="underline"><span></span></div></h3>
          <ul>
              <li><a href="Home.html">Home</a></li>
              <li><a href="Learn.html">Learn</a></li>
              <li><a href="Events.html">Events</a></li>
              <li><a href="Investors Panel.html">Investors Panel</a></li>
              <li><a href="Products.html">Products</a></li>
              <li><a href="Signin.html">Sign-in</a></li>
              <li><a href="aboutus.html">About Us</a></li>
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
  </body>
</html>
