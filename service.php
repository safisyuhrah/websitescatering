<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Service</title>
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Candara' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <link href='https://fonts.googleapis.com/css?family=Tangerine' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
            padding: 0;
            background-color: white;
            overflow-x: hidden
            display: grid;
            height: 100vh;
            grid-template-rows: auto 1fr auto;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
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
            padding-top: 60px; /* Adjust this value as needed */
            margin: 10px;
        }

        .header-content h1 {
            color: #fff;
            text-align: center;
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

        h1 {
            color: #fff; /* White font color */
            text-align: center;
            font-size: 100px; /* Larger font size for h2 */
            font-family: 'Montserrat';
            font-weight: bold;
        }

        .content h2 {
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
            color: black;
            font-family: 'Candara', sans-serif;
            width: 70%; /* Set the width to occupy half the container */
            text-align: left;
        }

        * {box-sizing: border-box}
        body {font-family: Verdana, sans-serif; margin: 0}

        .second-content {
            font-family: Arial, sans-serif;
            background-image: url('image/testimoni.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            padding: 80px;
        } 
        
  .slideshow-container {
    position: relative;
    background: #f1f1f1f1;
  }

  .mySlides {
    display: none;
    padding: 80px;
    text-align: center;
    font-size: 1.5em;
    animation: fadeIn 2s ease-in-out; /* Add this line for animation */
  }

  @keyframes fadeIn {
    0% {
      opacity: 0;
    }
    30% {
      opacity: 0.3;
    }
    60% {
      opacity: 0.6;
    }
    100% {
      opacity: 1;
    }
  }

  .prev, .next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    margin-top: -30px;
    padding: 16px;
    color: #888;
    font-weight: bold;
    font-size: 20px;
    border-radius: 0 3px 3px 0;
    user-select: none;
    display: none;
  }

  .next {
    position: absolute;
    right: 0;
    border-radius: 3px 0 0 3px;
  }

  .prev:hover, .next:hover {
    background-color: rgba(0, 0, 0, 0.8);
    color: white;
  }

  .dot-container {
    text-align: center;
    padding: 30px;
    background: #ddd;
    display: none;
  }

  .dot {
    cursor: pointer;
    height: 15px;
    width: 15px;
    margin: 0 2px;
    background-color: #bbb;
    border-radius: 50%;
    display: inline-block;
    transition: background-color 0.6s ease;
    display: none;
  }

  .active, .dot:hover {
    background-color: #717171;
  }

  q {font-style: italic;}

  .author {color: cornflowerblue;}

    .frame {
     width: 90%;
     margin: 40px auto;
     text-align: center;
 }
 button {
  margin: 20px;
  outline: none;
}

.custom-btn {
  width: 230px;
  height: 100px;
  padding: 10px 25px;
  border: 2px solid #000;
  font-family: 'Montserrat';
  font-size: 25px;
  background: white;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  display: inline-block;
  font-weight: bold;

}

.custom-btn a {
   display: inline-block; /* Make the link a block element */
   border: 2px solid white; 
   color: black; /* Set font color to black */
   text-decoration: none; /* Remove underlines */
   font-family: 'Montserrat'; /* Use a serif font */
   text-transform: uppercase; /* Convert text to uppercase */
}
.btn-4 {
  position: relative;
  color: #000;
  z-index: 2;
  line-height: 40px;
  padding: 0;

}
.btn-4:hover{
  border: none;
}

.btn-4:before,

.btn-4:after {
  position: absolute;
  content: "";
  width: 0%;
  height: 0%;
  border: 2px solid;
  z-index: -1;
  transition: all 0.3s ease;
}
.btn-4:before {
  top: 0;
  left: 0;
  border-bottom-color: transparent;
  border-right-color: transparent;
  border-top-color: #000;
  border-left-color: #000;
}

.btn-4:after {
 bottom: 0;
 right: 0;
 border-top-color: transparent;
 border-left-color: transparent;
 border-bottom-color: #000;
 border-right-color: #000;
}

.btn-4:hover:before,
.btn-4:hover:after {
  border-color: #000;
  height: 100%;
  width: 100%;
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
    text-transform: uppercase;
}

.picture-content {
  text-align: right;
  width: 70%;
  margin-right: 100px;
}

.head {
   font-size: 120px;
   font-family: 'Tangerine';
   animation: blinker 1.5s linear infinite;
   text-align: center;
}

@keyframes blinker {
   0% {
    opacity: 1;
}
50% {
    opacity: 0;
}
100% {
    opacity: 1;
}
}

.catering-container {
    display: flex;
    width: 100%;
}

.catering-section {
    flex: 1; /* Each section takes up equal space */
    text-align: center;
    padding: 20px;
    background: #fff;
    display: inline-block;
    margin: 55px 75px 30px;
    padding: 15px 15px 30px;
    text-align: center;
    text-decoration: none;
    -webkit-box-shadow: 0 4px 6px rgba(0, 0, 0, .3);
    -moz-box-shadow: 0 4px 6px rgba(0, 0, 0, .3);
    box-shadow: 0 4px 6px rgba(0, 0, 0, .3);
    -webkit-transition: all .20s linear;
    -moz-transition: all .20s linear;
    transition: all .20s linear;
    z-index: 0;
    position: relative;
}

.catering-section:after {
  color: #333;
  font-size: 25px;
  content: attr(title);
  position: relative;
  top: 15px;
}

.catering-section img {
    width: 100%; /* Make image responsive */
    height: auto;
    max-height: 300px; /* You can set a max height */
    margin-bottom: 10px;
    display: block;
}
.catering-section:hover {
    -webkit-transform: scale(1.2);
    -moz-transform: scale(1.2);
    transform: scale(1.2);
    z-index: 10;
    -webkit-box-shadow: 0 10px 20px rgba(0, 0, 0, .7);
    -moz-box-shadow: 0 10px 20px rgba(0, 0, 0, .7);
    box-shadow: 0 10px 20px rgba(0, 0, 0, .7);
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
    text-transform: uppercase;
}

.footer {

  display: flex;
  flex-flow: row wrap;
  padding: 30px 20px;
  color: #2f2f2f;
  background-color: #E6E6DD;
  border-top: 1px solid #e5e5e5;
  margin-top: auto;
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
</style>
</head>
<body>
    <header>
        <video autoplay loop muted playsinline id="background-video">
            <source src="image/review.mp4" type="video/mp4">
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
            <h1>OUR<br>SERVICES</h1>
        </div>
    </header>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="content-s" data-aos="fade-right">
        <div class="content-inner">
            <h3>HERE OUR SERVICES</h3>
            <p>At Salt Catering, our utmost priority is to ensure that you always receive the finest quality of service. Our team specializes in Corporate Event Catering, offering a wide range of options to cater to your specific needs. From casual buffet serving to elegant traditional Chinese banquets to sophisticated upscale dome services, we also provide individual Western plated sit-down meals for a personalized dining experience. Rest assured, we are dedicated to delivering excellence in every aspect of our catering services.</p>
        </div>
        <div class="picture-content" data-aos="fade-left">
            <img src="image/service.jpg" width="700" height="400">
        </div>
    </div>
    <div class="head">
        <h4>Type Of Catering</h4>
    </div>
    <div class="catering-container" data-aos="fade-up">
      <div class="catering-section buffet">
        <a title="Buffet Catering">
            <img src="image/buffet.jpg" alt="Buffet Catering">
            <h2>BUFFET CATERING</h2>
            <p>Buffet style catering offers a versatile and interactive dining experience for your event where guests have the freedom to explore an array of delectable dishes displayed on beautifully arranged tables.</p>
        </a>
    </div>

    <div class="catering-section plated">
        <img src="image/plated.jpg" alt="Individual Plated Meals">
        <h2>INDIVIDUAL PLATED WESTERN</h2>
        <p>Elevate your event with individually plated Western meals. Guests savour meticulously crafted dishes, beautifully presented on their own plates. Each guest enjoys a personalized dining experience with attention to detail and exquisite flavours.</p>
    </div>

    <div class="catering-section chinese">
        <img src="image/chinese.jpg" alt="Chinese Course Meal">
        <h2>CHINESE COURSE MEAL</h2>
        <p>Experience the essence of Chinese cuisine through a traditional dining style where a delightful sequence of dishes is thoughtfully served, each showcasing its distinctive flavors and characteristics.</p>
    </div>
</div>

<div class="catering-container" data-aos="fade-up">
    <div class="catering-section buffet">
        <img src="image/dome.jpg" alt="Dome Serving">
        <h2>DOME SERVING</h2>
        <p>Buffet style catering offers a versatile and interactive dining experience for your event where guests have the freedom to explore an array of delectable dishes displayed on beautifully arranged tables.</p>
    </div>

    <div class="catering-section plated">
        <img src="image/canape.jpg" alt="Canape">
        <h2>CANAPE</h2>
        <p>Elevate your event with individually plated Western meals. Guests savour meticulously crafted dishes, beautifully presented on their own plates. Each guest enjoys a personalized dining experience with attention to detail and exquisite flavours.</p>
    </div>

    <div class="catering-section chinese">
        <img src="image/livestall.jpg" alt="Action Live Stall">
        <h2>ACTION LIVE STALL</h2>
        <p>Experience the essence of Chinese cuisine through a traditional dining style where a delightful sequence of dishes is thoughtfully served, each showcasing its distinctive flavors and characteristics.</p>
    </div>
</div>
<br>
<br>
<br>
<br>
<br>
<div class="content" data-aos="fade-up">

    <h2>Halal Catering Services in KL, Malaysia - Buffet and Everything Else You Need</h2>
    <p>Attested as one of the best catering services in KL, Perfect Match — catering company in malaysia utmost priority is to ensure that you always receive the finest quality of service. Specialists in all forms of events, we offer a wide range of options alongside menu choices assured to suit your specific event needs.</p>

    <p>In KL, Malaysia our event catering services cover a casual buffet catering to traditional Chinese banquets and sophisticated upscale dome services. We also provide plated sit-down meals per Western individual style to curate a personalised dining experience. Rest assured that with us, you get to be at ease and enjoy your time with excellent delivery in every aspect of our catering services.</p>

</div>
<div class="content" data-aos="fade-up">
    <h2>Savor the Finest: Buffet Catering Malaysia Delights All Tastes!</h2>
    <p>Conveniently situated in the heart of KL, our catering services present a diverse and extensive range of menus, providing you with a delightful array of options to choose from. Whether you're planning an intimate gathering, a corporate event, or a grand celebration, we have meticulously curated menus that cater to a wide range of preferences and dietary requirements.</p>

    <p>With our team of experienced experts, you'll find a friendly and knowledgeable group of professionals eager to assist you with every aspect of your event catering. From menu selection to personalized recommendations, we are committed to ensuring that your catering malaysia experience is nothing short of exceptional.</p>
</div>

<div class="frame">
  <button class="custom-btn btn-4">
      <a href="contact.php">BOOK NOW</a>
  </button>
</div>
<br>
<br>
<div>
    <div class="second-content">
        <h1>TESTIMONIALS</h1>
    </div>
    <div class="mySlides">
        <q>Our company recently used this catering service for a large conference, and we were thoroughly impressed. The catering team efficiently handled a diverse range of dietary preferences and allergies, ensuring everyone was accommodated. The quality of the food was exceptional, and the service was seamless. The attention to detail and professionalism of the staff made a positive impression on our clients and employees alike.</q>
        <p class="author">- Michael Taylor (Company Representative)</p>
    </div>

    <div class="mySlides">
        <q>We marked our 20th anniversary with an intimate gathering, and the selected catering service surpassed expectations. The diverse menu featured exquisite flavors, showcasing the chef's meticulous attention to detail in every dish. The attentive service staff promptly met our guests' needs, enhancing the delightful culinary experience. This celebration was truly elevated by the combination of flavorful cuisine and impeccable service, adding to the joy of our milestone celebration. The overall experience was a testament to the success and warmth of our two decades together.</q>
        <p class="author">- Lisa and Mark Johnson</p>
    </div>

    <div class="mySlides">
        <q>Our wedding day was made even more magical with the outstanding catering service we chose. The menu options were not only diverse but also tailored to our preferences, creating a truly personalized dining experience for our guests. The culinary creations were a work of art, and the presentation was impeccable. The service team's professionalism and warmth added to the overall charm of our wedding, making it a day to remember.</q>
        <p class="author">- Amanda White</p>
    </div>

    <a class="prev" onclick="plusSlides(-1)">❮</a>
    <a class="next" onclick="plusSlides(1)">❯</a>

</div>

<div class="dot-container">
  <span class="dot" onclick="currentSlide(1)"></span>
  <span class="dot" onclick="currentSlide(2)"></span>
  <span class="dot" onclick="currentSlide(3)"></span>
</div>

<script>
  var slideIndex = 1;
  showSlides(slideIndex);

  function plusSlides(n) {
    clearInterval(slideInterval); // Clear the interval when manual navigation occurs
    showSlides(slideIndex += n);
  }

  function currentSlide(n) {
    clearInterval(slideInterval); // Clear the interval when manual navigation occurs
    showSlides(slideIndex = n);
  }

  function showSlides(n) {
    var i;
    var slides = document.getElementsByClassName("mySlides");
    var dots = document.getElementsByClassName("dot");
    if (n > slides.length) {slideIndex = 1}
    if (n < 1) {slideIndex = slides.length}
    for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
    }
    for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
    }
    slides[slideIndex - 1].style.display = "block";
    dots[slideIndex - 1].className += " active";

    // Automatically advance to the next slide after 15 seconds
    slideInterval = setInterval(function () {
      plusSlides(1);
    }, 7000);
  }

  // Initial call to start the slideshow
  var slideInterval = setInterval(function () {
    plusSlides(1);
  }, 15000);
</script>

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
<script>
    AOS.init();
</script>
</body>
</html>