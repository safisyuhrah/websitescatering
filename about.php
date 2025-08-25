<!DOCTYPE html>
<html lang="en">
<head>
    <body data-aos-easing="ease-in-out-sine" data-aos-duration="1200" data-aos-delay="0">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>About Us</title>
        <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
        <link href='https://fonts.googleapis.com/css?family=Candara' rel='stylesheet'>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
        <link href='https://fonts.googleapis.com/css?family=Allura' rel='stylesheet'>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

        <style>
            body {
                font-family: Arial, sans-serif;
                background-size: cover;
                background-repeat: no-repeat;
                background-attachment: fixed;
                margin: 0;
                padding: 0;
                background-color: white;
            }

            .wazer {
                color: #FFFFFF;
                display: flex;
                justify-content: center;
                flex-direction: column;
                align-items: center;
                padding: 10px;
                font-family: 'Roboto Mono', monospace;
            }

            .wave {
                float: left;
                margin: 20px;
                animation: wave ease-in-out 0.5s infinite alternate;
                transform-origin: center -36px;
                align-items: center;
                background: #000000;
                color: #FFFFFF;
                display: flex;
                justify-content: center;
                flex-direction: column;
                align-items: center;
                padding: 10px;
                font-family: 'Roboto Mono', monospace;
            }

            .wave:hover {
                animation-play-state: paused;
                cursor: pointer;
            }

            .wave img {
               border: 5px solid #f8f8f8;
               display: block;
               width: 200px;
               height: 250px;
           } 

           .wave figcaption {
            text-align: center;
        }

        .wave:after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 1.5px solid #ffffff;
            top: -10px;
            left: 50%;
            border-bottom: none;
            border-right: none;
            transform: rotate(35deg);
        }

        .wave:before {
         content: '';
         position: absolute;
         top: -23px;
         left: 50%;
         display: block;
         height: 44px;
         width: 47px;
         background-image: url(https://cdn.hashnode.com/res/hashnode/image/upload/v1602040503586/FW6g79WBY.png);
         background-size: 20px 20px;
         background-repeat: no-repeat;
         z-index: 16;
     }

     @keyframes wave {
         0% { transform: rotate(10deg); }
         100% { transform: rotate(-10deg); }
     }

     header 
     {
        position: relative;
    }

    #background-video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 110%;
        object-fit: cover;
        z-index: -1;
    }

    .header {
        background-color: rgba(246, 235, 209, 0);
        padding: 15px 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: 'Montserrat';
        color: #3C393F;
    }

    .header-links {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 0 20px;
    }

    .header-links .logo {
        width: 150px;
        height: 150px;
    }

    .header-links nav ul {
        list-style: none;
        padding: 0;
        display: flex;
    }

    .header-links nav ul li {
        margin-left: 20px;
    }

    .header-links nav ul li:first-child {
        margin-left: 0;
    }

    .header-links nav ul li a {
        color: #fff;
        text-decoration: none;
        font-weight: bold;
        font-size: 20px;
        text-transform: uppercase;
    }

    .header-links nav ul li:last-child {
        margin-right: 0;
    }

    .header-links nav ul li:nth-child(2) {
        margin-left: 20px;
    }

    .header-links nav ul li:nth-child(4) {
        margin-left: 20px;
    }

    .header-content {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 80vh;
        background: rgba(246, 235, 209, 0);
    }

    .header-content h1 {
        color: #fff;
        float: left;
        font-size: 100px;
        font-family: 'Montserrat';
        font-weight: bold;
    }

    .content-s {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        margin-top: calc(-1 * var(--gutter-y));
        margin-right: calc(-.5 * var(--gutter-x));
        margin-left: calc(-.5 * var(--gutter-x));
    }

    .content-inner {
        text-align: left;
        width: 90%;
        margin-left: 200px;
    }

    .content-inner p {
        font-size: 20px;
        margin: 20px 0;
        color: black;
        font-family: 'Candara', sans-serif;
        width: 80%; 
        text-transform:uppercase ;
        line-height: 1.5;
    } 

    .content-inner h3 {
        font-size: 24px;
        font-weight: bold;
        margin: 20px 0;
        font-family: 'Montserrat';
        width: 80%;
    }

    .picture-content {
      text-align: right;
      width: 70%;
      margin-right: 100px;
  }

  .picture2-content {
    text-align: right;
    width: 70%;
    margin-left: 100px;
}
h1 {
    color: #fff;
    text-align: center;
    font-size: 100px;
    font-family: 'Montserrat';
    font-weight: bold;
}
.second-content {
    font-family: Arial, sans-serif;
    background-image: url('image/catering.jpg');
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;
    padding: 30px;
    overflow: hidden; 
} 
.container {
    --bs-gutter-x: 1.5rem;
    --bs-gutter-y: 0;
    width: 100%;
    padding-right: calc(var(--bs-gutter-x) * .5);
    padding-left: calc(var(--bs-gutter-x) * .5);
    margin-right: auto;
    margin-left: auto;
    font-family: 'Montserrat';
}
.text-center {
    text-align: center!important;
    font-family: 'Montserrat';
    text-transform: uppercase;
}

.text-sm-center {
    text-align: center!important;
}

.text-start {
    text-align: left!important;
}

.justify-content-center {
    justify-content: center!important;
}

.flex-wrap {
    flex-wrap: wrap!important;
}

.d-flex {
 display: flex!important;
}
*, ::after, ::before {
    box-sizing: border-box;
}

user agent stylesheet
div {
    display: b
    .top-logo {
        text-align: center;
        margin-left: 20px; /* Add margin to separate them vertically */
    }

}
.top-logo img {
    max-width: 100px;
    width: 100%;
    height: 100px;
    object-fit: contain;
    transition: all .3s;
    display: block;
    margin: auto;
}
.top-logo p {
    font-size: 20px; 
    width: 250px; 
    padding: 0 7px;
    margin-bottom: 0;
    font-family: 'Oswald', sans-serif;
    font-weight: 400;
    letter-spacing: 0.5px;
    line-height: 1.5;
}
footer-link {
    color: #111;
    text-shadow: 0 0 0 #959595;
}
a 
{
    text-decoration: none;
    transition: all .3s;
}
a 
{
    color: var(--bs-link-color);
    text-decoration: underline;
}
*, ::after, ::before {
    box-sizing: border-box;
    user agent stylesheet

    a:-webkit-any-link {
        color: -webkit-link;
        cursor: pointer;
        text-decoration: underline;
    }
    .box:before {
        content: '';
        position: absolute;
        top: 0;
        left: -400px;
        width: 100%;
        height: 100%;
        background-color: rgba(246, 235, 209, 0);
        transform: skewX(-30deg);
        transition: 0.3s;
    }

    .catering-container {
        display: flex;
        width: 100%;
        text-transform: uppercase;
    }

    .catering-section {
        flex: 1; /* Each section takes up equal space */
        text-align: center;
        padding: 20px;
    }

    .catering-section img {
        width: 20%; /* Make image responsive */
        height: auto;
        max-height: 100px; /* You can set a max height */
        margin-bottom: 10px;
    }

    .catering-section h2 {
        font-size: 25px;
        font-weight: bold;
        margin: 20px 0;
        font-family: 'Montserrat';
        width: 100%; 
        align-items: center;

    }

    .catering-section p {
        font-size: 20px;
        margin: 50px;
        color: black;
        font-family: 'Candara', sans-serif;
        width: 80%;
        text-align: left;
        align-items: center;
        line-height: 1.5;

    }

    .footer {
      display: flex;
      flex-flow: row wrap;
      padding: 30px 30px 20px 30px;
      color: #2f2f2f;
      background-color: #E6E6DD;
      border-top: 1px solid #e5e5e5;
  }

  .footer > * {
      flex:  1 100%;
  }

  .footer__addr {
      margin-right: 1.25em;
      margin-bottom: 2em;
  }

  .footer__logo {
      font-family: 'Pacifico', cursive;
      font-weight: 400;
      text-transform: lowercase;
      font-size: 1.5rem;
  }

  .footer__addr h2 {
      margin-top: 1.3em;
      font-size: 15px;
      font-weight: 400;
  }

  .nav__title {
      font-weight: 400;
      font-size: 15px;
  }

  .footer address {
      font-style: normal;
      color: #000;
  }

  .footer__btn {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 36px;
      max-width: max-content;
      background-color: rgb(33, 33, 33, 0.07);
      border-radius: 100px;
      color: #2f2f2f;
      line-height: 0;
      margin: 0.6em 0;
      font-size: 1rem;
      padding: 0 1.3em;
  }

  .footer ul {
      list-style: none;
      padding-left: 0;
  }

  .footer li {
      line-height: 2em;
  }

  .footer a {
      text-decoration: none;
  }

  .footer__nav {
      display: flex;
      flex-flow: row wrap;
  }

  .footer__nav > * {
      flex: 1 50%;
      margin-right: 1.25em;
  }

  .nav__ul a {
      color: #000;
  }

  .nav__ul--extra {
      column-count: 2;
      column-gap: 1.25em;
  }

  .legal {
      display: flex;
      flex-wrap: wrap;
      color: #000;
  }

  .legal__links {
      display: flex;
      align-items: center;
  }

  .heart {
      color: #2f2f2f;
  }

  @media screen and (min-width: 24.375em) {
      .legal .legal__links {
        margin-left: auto;
    }
}

@media screen and (min-width: 40.375em) {
  .footer__nav > * {
    flex: 1;
}

.nav__item--extra {
    flex-grow: 2;
}

.footer__addr {
    flex: 1 0px;
}

.footer__nav {
    flex: 2 0px;
}
}

</style>
</head>
<body>
    <header>
        <video autoplay loop muted playsinline id="background-video">
            <source src="image/chef.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="header">
                <div class="header-links">
                    <img src="image/logo.png" alt="Logo" class="logo">
                    <nav>
                        <ul>
                           <li><a href="home.php">HOME</a></li>
                           <li><a href="about.php">ABOUT US</a></li>
                           <li><a href="menus.php">MENUS</a></li> 
                           <li><a href="event.php">EVENTS</a></li>
                           <li><a href="service.php">OUR SERVICE</a></li>  
                           <li><a href="contact.php">CONTACT US</a></li>
                           <li><a href="admin_page.php">ADMIN PAGE</a></li>
                       </ul>
                   </nav>
               </div>
           </div>
           <div class="header-content">
            <h1>ABOUT US</h1>
        </div>
    </header>
    <br>
    <br>
    <br>
    <div class="content-s" data-aos="fade-left">
        <div class="content-inner">
            <h3>OUR STORY & CORE VALLUES</h3>
            <p>Salt Catering is a halal-certified catering service known for its elegant presentation and meticulously crafted delicious food offerings. We serve both corporate and private clients, with a significant clientele in the wedding and corporate sectors. Our customer base ranges from micro-enterprises to medium-sized companies and large corporations, with whom we have built long-standing relationships over the years. Our team is highly trained in delivering exceptional customer service, consistently surpassing our customers' expectations. This commitment to excellence is one of Salt Catering's core values. Regardless of the occasion, we always aim to deliver exceptional experiences to your doorstep.</p>
        </div>
        <div class="picture-content" data-aos="fade-down">
            <img src="image/story.jpg" width="700" height="400">
        </div>
    </div>
    <br>
    <br>
    <br>
    <div class="catering-container" data-aos="fade-up">
      <div class="catering-section buffet">
        <img src="image/compliant.png" alt="Compliant">
        <h2>Compliant & Disciplined</h2>
        <p>Having a detail-oriented team just simply shows that we care. We care about the simplest up to the most complicated details of every customer’s requirements to ensure that we provide them with the best services and that their expectations are met.</p>
    </div>

    <div class="catering-section plated">
        <img src="image/huminity.jpg" alt="Huminity">
        <h2>Humility</h2>
        <p>We keep our feet on the ground and treat other people with respect and courtesy. Regardless of what we have become and what we have achieved, it is always important to look back and pay it forward. We acknowledge mistakes and improve from there. We owe our success to each individual in our team and to our customers who stayed with us all these years.</p>
    </div>

    <div class="catering-section chinese">
        <img src="image/integrity.jpg" alt="Integrity">
        <h2>Integrity</h2>
        <p>Salt Catering always ensures that everyone in the organization understands the value of Integrity. This is wholeheartedly being practiced and embraced within and outside working hours. We believe that each Saltian portrays an example and a model of what Salt Catering is in the society and what we are as a family.</p>
    </div>
</div>

<div class="catering-container" data-aos="fade-up">
    <div class="catering-section buffet">
        <img src="image/wow.jpg" alt="wow">
        <h2>Be a Wow Inside & Out</h2>
        <p>We are committed to exceed customer’s expectations by consistently providing awesome customer service experience. This is as if we are going on a first date with them. Every event is one of a kind and we are vowed to always make each customer feel special in different ways. Salt Catering does not only satisfy customers… we WOW them!</p>
    </div>

    <div class="catering-section plated">
        <img src="image/embrace.jpg" alt="Embrace">
        <h2>Embrace Growth & Innovate</h2>
        <p>We believe that the necessities of people varies and changes from time to time and we are dedicated to address our customers’ needs. This involves taking risks and stepping out of our comfort zones. We know that there is always something to enhance and we can always be better each and every day.</p>
    </div>

    <div class="catering-section chinese">
        <img src="image/share.jpg" alt="Share and Care">
        <h2>Share & Care</h2>
        <p>“Put yourself in other person’s shoes” is the first thing that we always have in mind when dealing or talking to customers, colleagues, and to all the people we meet everyday. We will treat others as how we want to be treated. We care for the environment we live in. Taking care of it is nothing less than taking care of one another.</p>
    </div>
</div>
<br>
<br>
<br>
<div class="container">
    <div class="text-sm-center text-start d-flex justify-content-center flex-wrap">
        <div class="top-logo aos-init aos-animate" data-aos="fade-up">
            <a href="https://tallypress.com/malaysia-top-10s/malaysias-top-10-food-caterers/" class="footer-link box">
                <img src="image/top1.png">
            </a>
            <p class="text-center">Malaysia's Top 10<br>Food Caterer</p>
        </div>
        <div class="top-logo aos-init aos-animate" data-aos="fade-up">
            <a href="https://tallypress.com/malaysia-top-10s/top-10-western-food-catering-services-kl-and-selangor/" class="footer-link box">
                <img src="image/top1.png">
            </a>
            <p class="text-center">Top 10 Western Food<br>Catering Services</p>
        </div>
        <div class="top-logo aos-init aos-animate" data-aos="fade-up">
            <a href="https://www.feedmyguest.com/providerDetails/perfectmatchcatering" class="footer-link box">
                <img src="image/top-2.png" class="top-logo2" alt="catering company in malaysia">
            </a>
            <p class="text-center">Top<br>Caterer</p>
        </div>
        <div class="top-logo aos-init aos-animate" data-aos="fade-up">
            <a href="https://www.recommend.my/businesses/the-perfect-match-catering-services-3430" class="footer-link box">
                <img src="image/top-3.png" class="top-logo2">
            </a>
            <p class="text-center">Recommended<br>Caterer</p>
        </div>
        <div class="top-logo aos-init aos-animate" data-aos="fade-up">
            <a href="https://www.funempire.com/my/blog/catering-kl-selangor/" class="footer-link box">
                <img src="image/top-4.png" alt="catering halal kl">
            </a>
            <p class="text-center">Best<br>Malaysia</p>
        </div>
    </div>
</div>
<br>
<br>
<br>
<br>
<br>
<br>
<div class="w3-content w3-display-container" style="max-width:800px; margin: 0 auto;">
  <img class="mySlides" src="image/img1.jpg" style="width:100%">
  <img class="mySlides" src="image/img2.jpg" style="width:100%">
  <img class="mySlides" src="image/img3.jpg" style="width:100%">
  <div class="w3-center w3-container w3-section w3-large w3-text-white w3-display-bottommiddle" style="width:100%">
    <div class="w3-left w3-hover-text-khaki" onclick="plusDivs(-1)">&#10094;</div>
    <div class="w3-right w3-hover-text-khaki" onclick="plusDivs(1)">&#10095;</div>
    <span class="w3-badge demo w3-border w3-transparent w3-hover-white" onclick="currentDiv(1)"></span>
    <span class="w3-badge demo w3-border w3-transparent w3-hover-white" onclick="currentDiv(2)"></span>
    <span class="w3-badge demo w3-border w3-transparent w3-hover-white" onclick="currentDiv(3)"></span>
</div>
</div>
<br>
<br>
<br>
<br>
<br>
<br>

<div class="second-content">
    <h1>STAFF</h1>
</div>

<br>
<br>
<br>
<div class="content-s">
    <h2>OWNER</h2>
</div>

<div class="wazer">
 <div style="margin-top: 20px;">

  <figure class="wave">
    <img src="image/alia.jpg" alt="rajni"></img>
    <figcaption>ALIA IMAN</figcaption>
</figure>

<figure class="wave">
    <img src="image/faris.jpg" alt="chuck"></img>
    <figcaption>FARIS IMAN</figcaption>
</figure>
</div>
</div>

<div class="content-s">
    <h2>MANAGER</h2>
</div>

<div class="wazer">
 <div style="margin-top: 20px;">

  <figure class="wave">
    <img src="image/abdullah.jpg" alt="rajni"></img>
    <figcaption>ABDULLAH</figcaption>
    <figcaption>MANAGER</figcaption>
</figure>

<figure class="wave">
    <img src="image/amira.jpg" alt="chuck"></img>
    <figcaption>AMIRA SAM</figcaption>
    <figcaption>ASSISTANT MANAGER</figcaption>
</figure>
</div>
</div>


<div class="content-s">
    <h2>CHEF</h2>
</div>

<div class="wazer">
 <div style="margin-top: 20px;">

  <figure class="wave">
    <img src="image/resyam.jpg" alt="rajni"></img>
    <figcaption>RESYAM KHAN</figcaption>
    <figcaption>EXECUTIVE CHEF</figcaption>
</figure>

<figure class="wave">
    <img src="image/kim.jpg" alt="chuck"></img>
    <figcaption>DANI KIM</figcaption>
    <figcaption>HEAD CHEF</figcaption>
</figure>

<figure class="wave">
    <img src="image/belle.jpg" alt="chan"></img>
    <figcaption>ISSABELLE</figcaption>
    <figcaption>SOUS CHEF</figcaption>
</figure>

<figure class="wave">
    <img src="image/syasya.jpg" alt="bean"></img>
    <figcaption>SYASYA ZAIN</figcaption>
    <figcaption>PASTRY CHEF</figcaption>
</figure>
</div>
</div>

<div class="content-s">
    <h2>PLANNER</h2>
</div>

<div class="wazer">
 <div style="margin-top: 20px;">

  <figure class="wave">
    <img src="image/zara.jpg" alt="rajni"></img>
    <figcaption>ZARA MALIK</figcaption>
    <figcaption>EXPEDITOR</figcaption>
</figure>

<figure class="wave">
    <img src="image/amanda.jpg" alt="chuck"></img>
    <figcaption>AMANDA TAHIR</figcaption>
    <figcaption>BOOK KEEPER</figcaption>
</figure>

<figure class="wave">
    <img src="image/william.jpg" alt="chuck"></img>
    <figcaption>WILLIAM WONG</figcaption>
    <figcaption>ASSISTANT</figcaption>
</figure>
</div>
</div>

<div class="content-s">
    <h2>DELIVERY</h2>
</div>

<div class="wazer">
 <div style="margin-top: 20px;">

  <figure class="wave">
    <img src="image/richard.jpg" alt="rajni"></img>
    <figcaption>RICHARD</figcaption>
    <figcaption>DELIVERY DRIVER</figcaption>
</figure>
</div>
</div>
<br>
<br>
<br>
<footer class="footer" data-aos="fade-up">
  <div class="footer__addr">
    <img src="image/logo2.png" width="150" height="150">
    <h2>Good food bring people together</h2>
</div>

<ul class="footer__nav">
    <li class="nav__item">
      <h2 class="nav__title">MEDIA</h2>
      <ul class="nav__ul">
        <li><i class="fa fa-facebook-square" style="font-size:20px"></i></li>
        <li><i class="fa fa-instagram" style="font-size:20px"></i></li>
        <li><i class="fa fa-twitter-square" style="font-size:20px"></i></li>
    </ul>

    <li class="nav__item nav__item--extra">
      <h2 class="nav__title">SITEMAP</h2>
      <ul class="nav__ul nav__ul--extra">
        <li>
         <li><i class="fa fa-home" style="font-size:16px"></i> <a href="home.php">HOME</a></li>
         <li><i class="fa fa-cutlery" style="font-size:16px"></i> <a href="about.php">ABOUT US</a></li>
         <li><i class="fa fa-file" style="font-size:16px"></i> <a href="menus.php">MENUS</a></li> 
         <li><i class="fa fa-building" style="font-size:16px"></i><a href="event.php">EVENTS</a></li>
         <li><i class="fa fa-smile-o" style="font-size:16px"></i> <a href="service.php">OUR SERVICE</a></li>  
         <li><i class="fa fa-phone" style="font-size:16px"></i> <a href="contact.php">CONTACT US</a></li>
     </ul>
 </li>

 <li class="nav__item">
  <h2 class="nav__title">CONTACT US</h2>

  <ul class="nav__ul">
    <li><i class="fa fa-map-marker" style="font-size:16px"></i> UNIT 246 & 248, JALAN HULUBALANG 27/KS07</li>
    <li><i class="fas fa-map-marker-alt"></i>TAMAN SENTOSA, 41200 KLANG, SELANGOR </li>
    <li><i class="fa fa-phone" style="font-size:16px"></i> +6013-288 8278</li>
    <li><i class="fa fa-phone" style="font-size:16px"></i>+603-5166 7013</li>
    <li><i class="fa fa-envelope" style="font-size:16px"></i> info@inspirationfnbgroup.com</li>
    <li><i class="fa fa-clock-o" style="font-size:16px"></i> MONDAY - FRIDAY : 9AM-6PM</li>
    <li><i class="fa fa-clock-o" style="font-size:16px"></i> SATURDAY - SUNDAY : 9AM-1PM</li>
</ul>
</li>
</ul>

<div class="legal">
    <p>&copy; 2024 SALT. Catering All rights reserved.</p>
</footer>

<script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>

<script>
  AOS.init();

  var slideIndex = 1;
  showDivs(slideIndex);

  function plusDivs(n) {
      showDivs(slideIndex += n);
  }

  function currentDiv(n) {
      showDivs(slideIndex = n);
  }

  function showDivs(n) {
      var i;
      var x = document.getElementsByClassName("mySlides");
      var dots = document.getElementsByClassName("demo");
      if (n > x.length) {slideIndex = 1}
          if (n < 1) {slideIndex = x.length}
              for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";  
            }
            for (i = 0; i < dots.length; i++) {
                dots[i].className = dots[i].className.replace(" w3-white", "");
            }
            x[slideIndex-1].style.display = "block";  
            dots[slideIndex-1].className += " w3-white";
        }
    </script>

</body>
</html>
