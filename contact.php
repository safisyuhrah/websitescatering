<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quote Page</title>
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

        header {
            position: relative;
        }

        #background-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 90%;
            background-image: url('image/backcontact.jpg'); /* Replace 'your-background-image.jpg' with your image file path */
                background-size: cover;
                background-repeat: no-repeat;
                background-attachment: fixed;
                z-index: -1;
                background-color: rgba(0, 0, 0, 0.5);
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
                height: 95vh;
                background: rgba(246, 235, 209, 0);
            }
            .header-content h2 {
                color: #fff; /* White font color */
                text-align: center;
                font-size: 110px; /* Larger font size for h2 */
                font-family: 'Montserrat';
                font-weight: bold;
                margin-top: 150px;
            }
            .header-content p {
                font-size: 25px;
                line-height: 1.5;
                text-align: center; /* Center-align the paragraph text */
                color: #fff;
                font-weight: bold;
                font-family: 'Montserrat';
            }

            .container {
              display: flex;
              justify-content: space-between;
              margin: 20px;
          }

          .contact-info {
              width: 48%; /* Adjusts to give some space between the columns */
              padding: 1%;
          }

          .container h1 {
            color: #fff;
            text-align: center;
            font-size: 100px;
            font-family: 'Montserrat';
            font-weight: bold;
        }

        .container h2 {
            font-size: 25px;
            font-weight: bold;
            margin: 20px 0;
            font-family: 'Montserrat';
            width: 70%; /* Set the width to occupy half the container */
            text-align: center;
            text-transform: uppercase;
        }

        .container p {
            font-size: 20px;
            margin: 20px 0;
            color: #424040;
            font-family: 'Candara', sans-serif;
            width: 70%; /* Set the width to occupy half the container */
            line-height: 1.5;
            text-align: center;
            align-items: center;
            text-transform: uppercase;
        }

        .form-container {
            margin: 0 auto; /* Center the form in the page */
            font-size: 18px;
            font-family: 'Montserrat';
            color: #424040;
            text-align: left;
            align-items: center;
            width: 48%; /* Adjusts to give some space between the columns */
            padding: 1%;
        }

        .form-container h1 {
           font-size: 25px;
           line-height: 1.5;
           text-align: center; /* Center-align the paragraph text */
           color: #000;
           font-weight: bold;
           font-family: 'Montserrat';
       }

       .form-group label {
        display: block;
        margin-bottom: 20px;
    }

    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="tel"],
    .form-group input[type="date"],
    .form-group input[type="number"],
    .form-group input[type="time"] 
    {
        width: 80%;
        padding: 20px;
        border: 1px solid #ddd; 
        border-radius: 4px;
        font-family: 'Candara', sans-serif ;
        font-size: 16px;
    }

    .custom-btn-sub {
      display: inline-block;
      border: 2px solid white;
      color: black;
      text-decoration: none;
      font-family: 'Montserrat';
      background-color: white;
      font-size: 20px;
      text-transform: uppercase;
      padding: 5px 15px; /* Adjust padding as needed */
      cursor: pointer; /* Add cursor style to indicate it's clickable */
  }

/* Add any additional styling for the button, like hover effects, etc. */
.custom-btn-sub:hover {
  background-color: #FFFFFF;
  color: ##FFFFFF;
}

.form-group h3 {
    color: black; /* White font color */
    text-align: left;
    font-size: 25px; /* Larger font size for h2 */
    font-family: 'Montserrat';
    font-weight: bold;
}

.form-group select {
    padding: 20px;
    width: 80%;
    font-family: 'Candara', sans-serif;
    font-size: 16px;
    border: 1px solid #ddd; 
    border-radius: 4px;
}

.form-group textarea {
    padding: 20px;
    width: 80%;
    font-family: 'Candara', sans-serif;
    font-size: 16px;
    border: 1px solid #ddd; 
    border-radius: 4px;
    min-height: 100px;
    resize: vertical;
}
.form-group label {
    margin: 20px;
}

.form-group p {
    font-size: 18px;
    line-height: 1.5;
    text-align: left; /* Center-align the paragraph text */
    color: #000;
    font-weight: bold;
    font-family: 'Montserrat';

}
.form-group h2 {
    color: #737373; /* White font color */
    text-align: center;
    font-size: 50px; /* Larger font size for h2 */
    font-family: 'Montserrat';
    font-weight: bold;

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
  width: 350px;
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
.btn-4:after{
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
        <div id="background-image"></div>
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
        <br>
        <br>
        <br>
        <br>
        <br><br>
        <br><br><br><br><br>
        <h2>CONTACT US</h2>
    </div>
</header>

<div class="container">
  <div class="contact-info" data-aos="fade-up">
    <h2>Who We Are</h2>
    <p>Salt Catering is comprised of a team of seasoned catering professionals who specialize in catering services for a wide range of occasions, including birthday parties, weddings, canapé buffets, social gatherings, and corporate events, primarily offering Halal cuisine. We proudly serve the Kuala Lumpur and Klang Valley regions. Please don't hesitate to get in touch with us if you need any assistance or have inquiries regarding your catering or event requirements.</p>
    <br>
    <br>
    <br>
    <br>
    <h2><i class="fa fa-map-marker" style="font-size:20px"></i> LOCATED US
    </h2>
    <p>UNIT 246 & 248, JALAN HULUBALANG 27/KS07</p>
    <p>TAMAN SENTOSA, 41200 KLANG, SELANGOR </p>
    <br>
    <br>
    <br>
    <br>
    <h2><i class="fa fa-phone" style="font-size:20px"></i> CONTACT</h2>
    <p>LINE 1: +6013-288 8278</p>
    <p>LINE 2: +6013-886 2868</p>
    <p>OFFICE: +603-5166 7013</p>
    <p>EMAIL: info@inspirationfnbgroup.com </p> 
    <br>
    <br>
    <br>
    <br>
    <h2><i class="fa fa-clock-o" style="font-size:20px"></i> OFFICE BUSSINESS HOURS</h2> 
    <p>MONDAY - FRIDAY : 9AM-6PM</p>
    <p>SATURDAY - SUNDAY : 9AM-1PM</p>
    <br>
    <br>
    <br>
    <br>
    <h2>We accept payment by</h2>
    <br>
    <p><img src="image/bank.jpg"></p> 
</div>

<div class="form-container">
    <h1>REQUEST QOUTE FORM</h1>
    <form action="form_process.php" method="post">
        <div class="form-group">
            <h3>Event Details</h3>
            <label for="occasion">Occasion: <span style="color: red;">*</span></label>
            <select name="occasion" id="occasion" required>
                <option value="" disabled selected>Occasion</option>
                <option value="weddingday">Wedding Events</option>
                <option value="corporate">Corporate</option>
                <option value="parties">Private Parties</option>
                <option value="weddingday">Social Events</option>
                <option value="corporate">Religious Celebrations</option>
                <option value="parties">Outdoor Events</option>
            </select>

            <label for="date">Event Date: <span style="color: red;">*</span></label>
            <input type="date" name="date" id="date" placeholder="Date" required>
            <br>

            <label for="time">Event Time: <span style="color: red;">*</span></label>
            <input type="time" name="time" id="time" placeholder="Time" required>

            <label for="eventAddress">Event Address: <span style="color: red;">*</span></label>
            <textarea type="text" name="eventAddress" id="eventAddress" placeholder="Event Address" required></textarea>

            <label for="location">Location <span style="color: red;">*</span></label>
            <select name="location" id="location" placeholder="Location" required>
                <option value="" disabled selected>Location</option>
                <option value="Kuala Lumpur">Kuala Lumpur</option>
                <option value="Selangor">Selangor</option>
            </select>

            <label for="budget">Budget/Pax (RM): <span style="color: red;">*</span></label>
            <input type="number" name="budget" id="budget" min= "1" placeholder="Budget" required oninput="calculateTotalBudget()">

            <label for="numberofpax">Number Of Pax: <span style="color: red;">*</span></label>
            <input type="number" name="numberofpax" id="numberofpax" min= "1" placeholder="Number Of Pax" required oninput="calculateTotalBudget()">

            <label for="totalbudget">Total Budget (RM):</label>
            <input type="text" name="totalbudget" id="totalbudget" readonly>

            <h3>Contact Details</h3>
            <label for="contactPerson">Contact Person: <span style="color: red;">*</span></label>
            <input type="text" name="contactPerson" id="contactPerson" placeholder="Contact Person" required>

            <label for="companyName">Company Name: <span style="color: red;">*</span></label>
            <input type="text" name="companyName" id="companyName" placeholder="Company Name">

            <label for="email">Email: <span style="color: red;">*</span></label>
            <input type="email" name="email" id="email" placeholder="Email" required>

            <label for="contactNumber">Contact Number: <span style="color: red;">*</span></label>
            <input type="tel" name="contactNumber" id="contactNumber" placeholder="Contact Number" required>

            <h3>Other Details</h3>
            <label for="specialRequest">Special Request:</label>
            <textarea type="text" name="specialRequest" id="specialRequest" placeholder="Have something in your mind about the occasion? LET US KNOW!"></textarea>

            <label for="promoCode">PROMO CODE:</label>
            <input type="text" name="promoCode" id="promoCode" placeholder="PROMO CODE">

            <label for="subscribe">Subscribe to our newsletter <input type="checkbox" name="subscribe" id="subscribe"></label>

            <p>Note: In the event your chosen caterer is not available, we will assist in forwarding your request to other caterers.</p>

            <form action="form_process.php" method="post">
              <!-- Your form fields go here -->
              <div class="frame">
                <button class="custom-btn btn-4">
                    <input type="submit" name="submit" value="Submit for FREE Quote" class="custom-btn btn-4">
                </button>
            </div>
        </form>

    </form>
</div>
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

<script>
    AOS.init();

    function calculateTotalBudget() {
            // Get the values from the input fields
        var numberOfPax = parseInt(document.getElementById('numberofpax').value);
        var budgetPerPax = parseFloat(document.getElementById('budget').value);

            // Calculate the total budget
        var totalBudget = numberOfPax * budgetPerPax;

            // Display the total budget in the "Total Budget" input field
            document.getElementById('totalbudget').value = totalBudget.toFixed(2); // Format to two decimal places
        }
    </script>
</body>
</html>