<!DOCTYPE html>
<html lang="en">
<head>
    <body data-aos-easing="ease-in-out-sine" data-aos-duration="1200" data-aos-delay="0">
        <meta charset="UTF-8">
        <title>Events</title>
        <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
        <link href='https://fonts.googleapis.com/css?family=Candara' rel='stylesheet'>
        <link href='https://fonts.googleapis.com/css?family=Allura' rel='stylesheet'>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #FFFAF2;
                background-size: cover;
                background-repeat: no-repeat;
                background-attachment: fixed;
                margin: 0;
                padding: 0;
                background-color: white;
            }

            header {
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

            .content {
                padding: 20px;
                display: flex;
                flex-direction: column;
                align-items: center; /* Center content horizontally */
                text-align: left; /* Center text within each element */
            }
            .content h1 {
                color: #fff;
                text-align: center;
                font-size: 100px;
                font-family: 'Montserrat';
                font-weight: bold;
                text-transform: uppercase;
            }

            .content h2, h3 {
                font-size: 25px;
                font-weight: bold;
                margin: 20px 0;
                font-family: 'Montserrat';
                width: 70%; /* Set the width to occupy half the container */
                text-transform: uppercase;
                text-align: left;

            }

            .content p {
                font-size: 20px;
                margin: 20px 0;
                color: #424040;
                font-family: 'Candara', sans-serif;
                width: 70%; /* Set the width to occupy half the container */
                line-height: 1.5;
                text-transform: uppercases;
                text-align: left;
            }

            .second-content {
                font-family: Arial, sans-serif;
                background-image: url('image/gallery.jpg');
                background-size: cover;
                background-repeat: no-repeat;
                background-attachment: fixed;
                padding: 30px;
                overflow: hidden; 
            } 

            .second-content h1 {
                color: #fff;
                text-align: center;
                font-size: 100px;
                font-family: 'Montserrat';
                font-weight: bold;
            }

            .content-s {
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }

            .content-inner {
                text-align: left;
                width: 70%;
                margin-left: 200px;
            }

            .content-inner p {
                font-size: 20px;
                margin: 20px 0;
                color: black;
                font-family: 'Candara', sans-serif;
                width: 80%; 
                text-transform: uppercase;
            } 

            .content-inner h3 {
                font-size: 25px;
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
        .footer {
           background-color: #CDB79E;
           text-align: center;
           font-family: Arial, sans-serif;
           line-height: 1.5;
       }

       .center-content {
           display: flex;
           justify-content: space-between;
           align-items: center;
           flex-wrap: wrap;
           max-width: 800px;
           margin: 0 auto;
           text-align: left;
       }

       .center-content p {
           margin: 0;
       }

       .button-container {
          display: flex;
          justify-content: center; /* Center buttons horizontally */
          margin-bottom: 20px; /* Space between buttons and gallery */
      }

      .button-container button {
          padding: 10px 15px;
          margin: 0 10px; /* Space between buttons */
          cursor: pointer;
          background-color: #f2f2f2;
          border: 1px solid #ccc;
          border-radius: 5px;
      }

      .button-container button:hover {
          background-color: #e2e2e2;
      }
      .gallery {
          display: flex; /* Initially hide the gallery */
          flex-wrap: wrap;
          justify-content: center; /* Center images in the gallery */
          gap: 20px; /* Space between images */
      }

      .gallery-image {
          width: 250px; /* Increase image width */
          height: auto; /* Maintain aspect ratio */
          border-radius: 8px; /* Rounded corners for aesthetics */
          box-shadow: 0 4px 8px rgba(0,0,0,0.1); /* Subtle shadow for depth */
          transition: transform 0.3s ease-in-out; /* Smooth transformation */
      }

      .gallery-image:hover {
          transform: scale(1.05); /* Slightly enlarge images on hover */
          box-shadow: 0 6px 12px rgba(0,0,0,0.15); /* Enhance shadow on hover */
      }

      /* Responsive adjustments */
      @media (max-width: 768px) {
          .gallery-image {
            width: 100%; /* Full width images on smaller screens */
        }
    }

    .type--A{
      --line_color : #555555 ;
      --back_color : #FFECF6  ;
  }
  .type--B{
      --line_color : #1b1919 ;
      --back_color : #E9ECFF
  }
  .type--C{
      --line_color : #00135C ;
      --back_color : #DEFFFA 
  }
  .button{
    position : relative ;
    z-index : 0 ;
    width : 240px ;
    height : 56px ;
    text-decoration : none ;
    font-size : 14px ; 
    font-weight : bold ;
    color : var(--line_color) ;
    letter-spacing : 2px ;
    transition : all .3s ease ;
}
.button__text{
    display : flex ;
    justify-content : center ;
    align-items : center ;
    width : 100% ;
    height : 100% ;
}
.button::before,
.button::after,
.button__text::before,
.button__text::after{
    content : '' ;
    position : absolute ;
    height : 3px ;
    border-radius : 2px ;
    background : var(--line_color) ;
    transition : all .5s ease ;
}
.button::before{
    top : 0 ;
    left : 54px ;
    width : calc( 100% - 56px * 2 - 16px ) ;
}
.button::after{
    top : 0 ;
    right : 54px ;
    width : 8px ;
}
.button__text::before{
    bottom : 0 ;
    right : 54px ;
    width : calc( 100% - 56px * 2 - 16px ) ;
}
.button__text::after{
    bottom : 0 ;
    left : 54px ;
    width : 8px ;
}
.button__line{
    position : absolute ;
    top : 0 ;
    width : 56px ;
    height : 100% ;
    overflow : hidden ;
}
.button__line::before{
    content : '' ;
    position : absolute ;
    top : 0 ;
    width : 150% ;
    height : 100% ;
    box-sizing : border-box ;
    border-radius : 300px ;
    border : solid 3px var(--line_color) ;
}
.button__line:nth-child(1),
.button__line:nth-child(1)::before{
    left : 0 ;
}
.button__line:nth-child(2),
.button__line:nth-child(2)::before{
    right : 0 ;
}
.button:hover{
    letter-spacing : 6px ;
}
.button:hover::before,
.button:hover .button__text::before{
    width : 8px ;
}
.button:hover::after,
.button:hover .button__text::after{
    width : calc( 100% - 56px * 2 - 16px ) ;
}
.button__drow1,
.button__drow2{
    position : absolute ;
    z-index : -1 ;
    border-radius : 16px ;
    transform-origin : 16px 16px ;
}
.button__drow1{
    top : -16px ;
    left : 40px ;
    width : 32px ;
    height : 0;
    transform : rotate( 30deg ) ;
}
.button__drow2{
    top : 44px ;
    left : 77px ;
    width : 32px ;
    height : 0 ;
    transform : rotate(-127deg ) ;
}
.button__drow1::before,
.button__drow1::after,
.button__drow2::before,
.button__drow2::after{
    content : '' ;
    position : absolute ;
}
.button__drow1::before{
    bottom : 0 ;
    left : 0 ;
    width : 0 ;
    height : 32px ;
    border-radius : 16px ;
    transform-origin : 16px 16px ;
    transform : rotate( -60deg ) ;
}
.button__drow1::after{
    top : -10px ;
    left : 45px ;
    width : 0 ;
    height : 32px ;
    border-radius : 16px ;
    transform-origin : 16px 16px ;
    transform : rotate( 69deg ) ;
}
.button__drow2::before{
    bottom : 0 ;
    left : 0 ;
    width : 0 ;
    height : 32px ;
    border-radius : 16px ;
    transform-origin : 16px 16px ;
    transform : rotate( -146deg ) ;
}
.button__drow2::after{
    bottom : 26px ;
    left : -40px ;
    width : 0 ;
    height : 32px ;
    border-radius : 16px ;
    transform-origin : 16px 16px ;
    transform : rotate( -262deg ) ;
}
.button__drow1,
.button__drow1::before,
.button__drow1::after,
.button__drow2,
.button__drow2::before,
.button__drow2::after{
    background : var( --back_color ) ;
}
.button:hover .button__drow1{
    animation : drow1 ease-in .06s ;
    animation-fill-mode : forwards ;
}
.button:hover .button__drow1::before{
    animation : drow2 linear .08s .06s ;
    animation-fill-mode : forwards ;
}
.button:hover .button__drow1::after{
    animation : drow3 linear .03s .14s ;
    animation-fill-mode : forwards ;
}
.button:hover .button__drow2{
    animation : drow4 linear .06s .2s ;
    animation-fill-mode : forwards ;
}
.button:hover .button__drow2::before{
    animation : drow3 linear .03s .26s ;
    animation-fill-mode : forwards ;
}
.button:hover .button__drow2::after{
    animation : drow5 linear .06s .32s ;
    animation-fill-mode : forwards ;
}
@keyframes drow1{
    0%   { height : 0 ; }
    100% { height : 100px ; }
}
@keyframes drow2{
    0%   { width : 0 ; opacity : 0 ;}
    10%  { opacity : 0 ;}
    11%  { opacity : 1 ;}
    100% { width : 120px ; }
}
@keyframes drow3{
    0%   { width : 0 ; }
    100% { width : 80px ; }
}
@keyframes drow4{
    0%   { height : 0 ; }
    100% { height : 120px ; }
}
@keyframes drow5{
    0%   { width : 0 ; }
    100% { width : 124px ; }
}
.container{
    display: flex;
    justify-content: center; /* Center buttons horizontally */
    margin-bottom: 20px; 

}
.button:not(:last-child){
  margin-bottom : 64px ;
}

.footer {
  display: flex;
  flex-flow: row wrap;
  padding: 30px 30px 20px 30px;
  color: #2f2f2f;
  background-color: #E6E6DD;
  border-top: 1px solid #e5e5e5;
  margin-top: 100px;
  position: relative;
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
            <source src="image/event.mp4" type="video/mp4">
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
            <h1>TYPE OF EVENTS</h1>
        </div>
    </header>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="content-s" data-aos="fade-up">
        <div class="content-inner">
            <h3>CORPERATE</h3>
            <p>Planning an important business meeting with your partners? Impress them with lunch in Perfect Match. Perfect Match covers everything from business lunches, to custom team building programs and corporate parties. No matter of party size and occasion, our catering specialist will plan your event to meet your needs.</p>
        </div>
        <div class="picture-content" data-aos="fade-down">
            <img src="image/corporate.jpg" width="700" height="400">
        </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="content-s" data-aos="fade-up">
     <div class="picture2-content" data-aos="fade-down">
        <img src="image/wedding.jpg" width="700" height="400">
    </div>
    <div class="content-inner">
        <h3>WEDDING EVENTS</h3>
        <p>Celebrate your wedding event in beautiful atmosphere of Perfect Match. Exquisite & creative cousine, friendly atmosphere and highly professional staff will make your special day beautiful & enjoyable. You can select from couple of pre-made menus for every occasion that should please many different palates or work with us to create your own menu.</p>
    </div>
</div>
<br>
<br>
<br>
<br>
<br>
<br>
<div class="content-s" data-aos="fade-up">
    <div class="content-inner">
        <h3>PRIVATE PARTIES</h3>
        <p>Planning an important business meeting with your partners? Impress them with lunch in Perfect Match. Perfect Match covers everything from business lunches, to custom team building programs and corporate parties. No matter of party size and occasion, our catering specialist will plan your event to meet your needs.</p>
    </div>
    <div class="picture-content" data-aos="fade-down">
        <img src="image/private.jpg" width="700" height="400">
    </div>
</div>
<div class="content" data-aos="fade-up">
 <br>
 <br>
 <br>
 <br>
 <br>
 <h2>Sparking all the Passion in Celebrations with Experts in Event Catering Services in KL, Malaysia</h2>
 <p>Widely recognized for our experience and expertise in accommodating different types of events and their needs has made just the right choice as your provider of halal catering services in kl for your event. An expression of love, that is the result of the craft of all our cuisines you get to devour and indulge in, combined with elegant presentation to truly create an unforgettable experience for your guests.</p>

 <p>From elegant presentation to impeccable flavors, we go the extra mile to create an unforgettable dining experience for all your events, be it a small party or a grand corporate gathering as we provide small party catering malaysia and corporate events catering services for your intimate gatherings. Our team will curate a menu that perfectly suits your preferences and ensures a memorable experience for you and your guests.</p>

</div>
<div class="content" data-aos="fade-up">
    <h2>Celebrate Life and Love with Passionate and Skilled Professionals from Event Catering Services in KL, Malaysia</h2>
    <p>Creative presentations after the love affair of curating and preparing your dishes are our favourite things to do when it comes to the team of Perfect Match Catering Service. Able to accommodate the needs and preferences of a diverse guest list, you can wipe off your worries when it comes to your occasion, corporate meetings or celebration parties. Our team is highly passionate about transforming your event into something more than you imagined, all from only the experts of halal catering services company in the heart of KL!</p>
</div>
<br>
<br>
<br>
<br>
<br>
<br>
<div class="second-content">
    <h1>GALLERY</h1>
</div>
<br>
<br>
<br>
<div class="container">
  <a onclick="showGallery('all')" class="button type--A">
    <div class="button__text">All</div>
    <div class="button__line"></div>
    <div class="button__line"></div>
    <div class="button__drow1"></div>
    <div class="button__drow2"></div>
</a>

<a onclick="showGallery('festive')" class="button type--B">
    <div class="button__text">Festive</div>
    <div class="button__line"></div>
    <div class="button__line"></div>
    <div class="button__drow1"></div>
    <div class="button__drow2"></div>
</a>
<a onclick="showGallery('opening')" class="button type--C">
    <div class="button__text">Grand Opening</div>
    <div class="button__line"></div>
    <div class="button__line"></div>
    <div class="button__drow1"></div>
    <div class="button__drow2"></div>
</a>
<a onclick="showGallery('corporate')" class="button type--C">
    <div class="button__text">Corporate Events</div>
    <div class="button__line"></div>
    <div class="button__line"></div>
    <div class="button__drow1"></div>
    <div class="button__drow2"></div>
</a>
</a>
<a onclick="showGallery('tea')" class="button type--A">
    <div class="button__text">Teatime</div>
    <div class="button__line"></div>
    <div class="button__line"></div>
    <div class="button__drow1"></div>
    <div class="button__drow2"></div>
</a>
</a>
<a onclick="showGallery('wedding')" class="button type--B">
    <div class="button__text">Wedding</div>
    <div class="button__line"></div>
    <div class="button__line"></div>
    <div class="button__drow1"></div>
    <div class="button__drow2"></div>
</a>
</div>

<div id="gallery" class="gallery"></div>
<br>
<br>
<br>
<br>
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
            // Initialize gallery with 'all' images
    window.onload = showGallery('all');

    // Detect scroll and show all images if not already visible
    window.onscroll = function() {
      var galleryDiv = document.getElementById('gallery');
      if (galleryDiv.style.display === 'none') {
        showGallery('all');
    }
};

function showGallery(eventType) {
    var galleries = {
        all: [
          'image/festive1.jpg', 'image/festive2.jpg', 'image/festive3.jpg', 'image/festive4.jpg', 'image/festive5.jpg', 'image/festive6.jpg', 'image/festive7.jpg', 'image/festive8.jpg', 'image/festive9.jpg', 'image/festive10.jpg', 'image/festive11.jpg', 'image/festive12.jpg', 'image/festive13.jpg',
          'image/opening1.jpg', 'image/opening2.jpg', 'image/opening3.jpg', 'image/opening4.jpg', 'image/opening5.jpg', 'image/opening6.jpg', 'image/opening7.jpg', 'image/opening8.jpg', 'image/opening9.jpg', 'image/opening10.jpg',
          'image/opening11.jpg', 'image/opening12.jpg', 'image/opening13.jpg', 'image/corporate1.jpg', 'image/corporate2.jpg', 'image/corporate3.jpg', 'image/corporate4.jpg', 'image/corporate5.jpg', 'image/corporate6.jpg', 'image/corporate7.jpg', 'image/tea1.jpg', 'image/tea2.jpg', 'image/tea3.jpg', 'image/tea4.jpg', 'image/tea5.jpg', 'image/tea6.jpg', 'image/tea7.jpg', 'image/tea8.jpg', 'image/tea9.jpg', 'image/tea10.jpg', 'image/tea11.jpg', 'image/tea12.jpg', 'image/tea13.jpg', 'image/tea14.jpg', 'image/tea15.jpg', 'image/tea16.jpg', 'image/tea17.jpg', 'image/tea18.jpg', 'image/wedding1.jpg', 'image/wedding2.jpg', 'image/wedding3.jpg', 'image/wedding4.jpg', 'image/wedding5.jpg', 'image/wedding6.jpg', 'image/wedding7.jpg', 'image/wedding8.jpg', 'image/wedding9.jpg', 'image/wedding10.jpg', 'image/wedding11.jpg', 'image/wedding12.jpg', 'image/wedding13.jpg', 'image/wedding14.jpg', 'image/wedding15.jpg', 'image/wedding16.jpg', 'image/wedding17.jpg', 'image/wedding18.jpg', 'image/wedding19.jpg', 'image/wedding20.jpg'
          ],
        festive: ['image/festive1.jpg', 'image/festive2.jpg', 'image/festive3.jpg', 'image/festive4.jpg', 'image/festive5.jpg', 'image/festive6.jpg', 'image/festive7.jpg', 'image/festive8.jpg', 'image/festive9.jpg'],
        opening: ['image/opening1.jpg', 'image/opening2.jpg', 'image/opening3.jpg', 'image/opening4.jpg', 'image/opening5.jpg', 'image/opening6.jpg', 'image/opening7.jpg', 'image/opening8.jpg', 'image/opening9.jpg', 'image/opening10.jpg', 'image/opening11.jpg', 'image/opening12.jpg', 'image/opening13.jpg'],
        corporate: ['image/corporate1.jpg', 'image/corporate2.jpg', 'image/corporate3.jpg', 'image/corporate4.jpg', 'image/corporate5.jpg', 'image/corporate6.jpg', 'image/corporate7.jpg'],
        tea: ['image/tea1.jpg', 'image/tea2.jpg', 'image/tea3.jpg', 'image/tea4.jpg', 'image/tea5.jpg', 'image/tea6.jpg', 'image/tea7.jpg', 'image/tea8.jpg', 'image/tea9.jpg', 'image/tea10.jpg', 'image/tea11.jpg', 'image/tea12.jpg', 'image/tea13.jpg', 'image/tea14.jpg', 'image/tea15.jpg', 'image/tea16.jpg', 'image/tea17.jpg', 'image/tea18.jpg'],
        wedding: ['image/wedding1.jpg', 'image/wedding2.jpg', 'image/wedding3.jpg', 'image/wedding4.jpg', 'image/wedding5.jpg', 'image/wedding6.jpg', 'image/wedding7.jpg', 'image/wedding8.jpg', 'image/wedding9.jpg', 'image/wedding10.jpg', 'image/wedding11.jpg', 'image/wedding12.jpg', 'image/wedding13.jpg', 'image/wedding14.jpg', 'image/wedding15.jpg', 'image/wedding16.jpg', 'image/wedding17.jpg', 'image/wedding18.jpg', 'image/wedding19.jpg', 'image/wedding20.jpg']
    };

    // Get the gallery div and clear it
    var galleryDiv = document.getElementById('gallery');
    galleryDiv.innerHTML = '';

      // Make the gallery visible
    galleryDiv.style.display = 'flex';

      // Add images to the gallery
    (galleries[eventType] || galleries.all).forEach(function(imageSrc) {
        var img = document.createElement('img');
        img.src = imageSrc;
        img.classList.add('gallery-image');
        galleryDiv.appendChild(img);
    });
}

// Add images to the gallery
(galleries[eventType] || galleries.all).forEach(function(imageSrc, index) {
    var img = document.createElement('img');
    img.src = imageSrc;
    img.classList.add('gallery-image');
    img.setAttribute('data-aos', 'fade-up');
            img.setAttribute('data-aos-delay', index * 100); // Staggered effect for each image
            galleryDiv.appendChild(img);
        });

// Refresh AOS to recognize new elements
AOS.refresh();


</script>
</div>
</body>
</html>    