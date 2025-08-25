<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Page</title>
  <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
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
      height: 80%;
      background-image: url('image/test.jpg'); /* Replace 'your-background-image.jpg' with your image file path */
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
        height: 100vh;
        background: rgba(246, 235, 209, 0);
      }
      .header-content h2 {
        color: #fff; /* White font color */
        text-align: center;
        font-size: 100px; /* Larger font size for h2 */
        font-family: 'Montserrat';
        font-weight: bold;
        margin-top: 200px;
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

      /* Styling for the fieldset */
      fieldset {
        border: 2px solid black; /* Border color */
        border-radius: 5px; /* Rounded corners */
        padding: 20px; /* Padding inside the fieldset */
        background-color: #E6E6DD; /* Beige background color */
        margin: 0 auto; /* Center the fieldset horizontally */
        width: 20%; /* Set a specific width for the fieldset (adjust as needed) */
      }

      /* Styling for the legend (fieldset title) */
      legend {
        font-size: 18px; /* Font size for the legend */
        font-weight: bold; /* Bold text for the legend */
        color: black; /* Text color for the legend */
        padding: 5px 10px; /* Padding around the legend text */
        border: 1px solid black; /* Border for the legend */
        border-radius: 5px; /* Rounded corners for the legend */
        background-color: #ffffff; /* Background color for the legend */
        margin-left: 10px; /* Add some space between the legend and the fieldset border */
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
.centered-content {
  font-size: 20px;
  font-weight: bold;
  margin-right: 40px;
  padding: 50px;
}

.form-container {
    width: 100%; /* Increase this value to make the box wider */
    margin: 0 auto; /* Centers the box horizontally */
}
fieldset {
  padding-left: 70px;
  padding-right: 70px;
}
table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px; /* Adjust the margin as needed */
    }

    th, td {
      border: 1px solid #ddd;
      padding: 8px;
      text-align: left;
    }

    th {
      background-color: #f2f2f2;
    }

    /* Add space between order IDs */
    td:first-child {
      padding-right: 20px; /* Adjust the padding as needed */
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
         </ul>
       </nav>
     </div>
   </div>
   <div class="header-content">
    <h2>ADMIN PAGE</h2> 

  </div>
</header>

<div class="form-container">
  <fieldset>
    <legend style='text-align: center;'> CATERING DATABASE </legend>

    <?php
        // Check if the form was submitted
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "catering_service";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
   }
   if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Your existing PHP code for handling form submission
   }

    // Assuming you have already connected to the database with $conn
    // Create an SQL statement to retrieve all data from table orders
   $sql = "SELECT * FROM catering_requests";
   $result = mysqli_query($conn, $sql);

   if (mysqli_num_rows($result) > 0) {
    echo "<table>";
    // Output data of each row
    // First, print the table headers
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>Contact Person</th>";
    echo "<th>Contact Number</th>";
    echo "<th>Number of Pax</th>";
    echo "<th>Event Date</th>";
    echo "<th>Location</th>";
    echo "<th>Total Budget</th>";
    echo "</tr>";
            // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>";
      echo "<td>" . $row['id'] . "</td>" ;
      echo "<td>" . $row['contact_person'] . "</td>";
      echo "<td>" . $row['contact_number'] . "</td>";
      echo "<td>" . $row['number_of_pax'] . " people" . "</td>";
      echo "<td>" . $row['event_date'] . "</td>";
      echo "<td>" . $row['location'] . "</td>";
      echo "<td>" . "RM". $row['total_budget'] . "</td>";
      echo "</tr>";
    }
    echo "</table>";
  } else {
    echo "0 results";
  }
  ?>
</fieldset>
</div>
<br>
<br>
<br>
<br>
<div class="frame">
  <button class="custom-btn btn-4">
    <a href="home.php">HOME</a>
  </button>
</div>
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