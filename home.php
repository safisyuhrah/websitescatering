<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home Page</title>
  <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
  <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
  <link href='https://fonts.googleapis.com/css?family=Candara' rel='stylesheet'>
  <link href='https://fonts.googleapis.com/css?family=Allura' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #000;
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
      margin: 0;
      padding: 0;
      background-color: white;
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
      justify-content: center;
      align-items: center;
      height: 80vh;
      background: rgba(246, 235, 209, 0);
    }
    .header-content h1 {
      color: #fff; /* White font color */
      text-align: center;
      font-size: 20px; /* Smaller font size for h1 */
      font-family: 'Montserrat';
    }
    .header-content h2 {
      color: #fff; /* White font color */
      text-align: center;
      font-size: 100px; /* Larger font size for h2 */
      font-family: 'Montserrat';
      font-weight: bold;
    }
    .header-content p {
     font-size: 30px;
     line-height: 1.5;
     text-align: center; /* Center-align the paragraph text */
     color: #fff;
     font-weight: bold;
     font-family: 'Montserrat';
   }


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
    border: 2px solid #fff;
    font-family: 'Montserrat';
    font-size: 25px;
    background: transparent;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    display: inline-block;
    font-weight: bold;

  }
  .custom-btn a {
   display: inline-block; /* Make the link a block element */
   color: white; /* Set font color to black */
   text-decoration: none; /* Remove underlines */
   font-family: 'Montserrat'; /* Use a serif font */
   text-transform: uppercase; /* Convert text to uppercase */
 }
 .btn-4 {
  position: relative;
  color: #fff;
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
  border-top-color: #fff;
  border-left-color: #fff;
}
.btn-4:after{
 bottom: 0;
 right: 0;
 border-top-color: transparent;
 border-left-color: transparent;
 border-bottom-color: #fff;
 border-right-color: #fff;
}
.btn-4:hover:before,
.btn-4:hover:after {
  border-color: #fff;
  height: 100%;
  width: 100%;
}


.content {
  padding: 20px;
  display: flex;
  flex-direction: column;
  align-items: center; /* Center content horizontally */
  text-align: left; /* Center text within each element */
}
.content h1 {
  color: #000;
  text-align: center;
  font-size: 25px;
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
  color: #fff;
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
      <source src="image/food.mp4" type="video/mp4">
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
       <h1>ESTABLISHED 2007</h1>
       <h2>SALT CATERING</h2>
       <p>LOCALLY SOURCED. EXQUISITELY MADE.™</p>
       <div class="frame">
        <button class="custom-btn btn-4">
          <a href="contact.php">BOOK NOW</a>
        </button>
      </div>
    </div>
  </header>
  <br>
  <br>
  <br>
  <br>

  <div class="content">
    <img src="image/brand.jpg" width="400" height="150">
  </div>

  <br>
  <br>
  <br>
  <div class="content">
    <h1>WHAT MAKE US UNIQUE?</h1>
  </div>
  <br>
  <br>
  <br>
  <div class="catering-container" data-aos="fade-up">
    <div class="catering-section buffet">
      <img src="image/cust.jpg" alt="Compliant">
      <h2>Exceptional customer experience</h2>
      <p>Customer experience is our top priority as we believe that we are in the business of creating special moments for clients hence creating lasting and positive experiences are crucial.</p>
    </div>

    <div class="catering-section plated">
      <img src="image/eff.jpg" alt="Huminity">
      <h2>Efficiency</h2>
      <p>Our team is trained to be efficient. We take every order to heart and provide the best service to you. All you need to do is provide us with the details of your event and we will handle the rest!</p>
    </div>

    <div class="catering-section chinese">
      <img src="image/pro.jpg" alt="Integrity">
      <h2>Professionalism</h2>
      <p>SALT Catering strives to keep every event, be it private or corporate, exceptional and world class. Having a team of professionals, you can expect that 100% attention is provided to create a very memorable moment.</p>
    </div>
  </div>
  <br>
  <br>
  <br>
  <div class="content">
    <h1>TRUSTED BY</h1>
  </div>
  <br>
  <br>
  <br>
  <div class="catering-container" data-aos="fade-up">
    <div class="catering-section buffet">
      <img src="image/aia.jpg" alt="Compliant">
    </div>

    <div class="catering-section plated">
      <img src="image/airbus.jpg" alt="Huminity">
    </div>
    <div class="catering-section chinese">
      <img src="image/chanel.jpg" alt="Integrity">
    </div>
  </div>
  <div class="catering-container" data-aos="fade-up">
    <div class="catering-section buffet">
      <img src="image/cimb.jpg" alt="Compliant">
    </div>

    <div class="catering-section plated">
      <img src="image/digi.jpg" alt="Huminity">
    </div>
    <div class="catering-section chinese">
      <img src="image/fedex.jpg" alt="Integrity">
    </div>
  </div>

  <div class="catering-container" data-aos="fade-up">
    <div class="catering-section buffet">
      <img src="image/samsung.jpg" alt="Compliant">
    </div>

    <div class="catering-section plated">
      <img src="image/shell.jpg" alt="Huminity">
    </div>
    <div class="catering-section chinese">
      <img src="image/setia.jpg" alt="Integrity">
    </div>
  </div>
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

      <script>
        AOS.init();
      </script>

    </body>
    </html>
