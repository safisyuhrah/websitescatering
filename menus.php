<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menus</title>
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Candara' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        header {
            position: relative;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Montserrat';
            padding: 15px 20px; /* Adjust padding as needed */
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
            margin-right: 20px; /* Add some spacing between logo and links */
        }

        .header-links nav ul {
            list-style: none;
            padding: 0;
            display: flex;
        }

        .header-links nav ul li {
            margin-left: 20px;
        }

        .header-links nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            font-size: 20px;
            text-transform: uppercase;
        }

        .header-content {
           display: flex;
            justify-content: center;
            align-items: center;
            height: 85vh;
            background: rgba(246, 235, 209, 0);
            color: #fff

        }

        .header-content h1 {
            color: #fff;
            font-size: 100px;
            font-family: 'Montserrat';
            font-weight: bold;
            margin-bottom: 200px;
        }

        .slideshow-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .mySlides {
            display: none;
            width: 100%;
            height: auto;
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
        }

        .content h2, h3 {
            font-size: 25px;
            font-weight: bold;
            font-family: 'Montserrat';
            width: 70%; /* Set the width to occupy half the container */
            text-align: left;
            text-transform: uppercase;
            margin-top: 100px;

        }

        .content p {
            font-size: 20px;
            margin: 20px 0;
            color: #424040;
            font-family: 'Candara', sans-serif;
            width: 70%; /* Set the width to occupy half the container */
            line-height: 1.5;
            text-align: left;
            align-items: center;
            text-transform: uppercase;
        }
        .second-content {
            font-family: Arial, sans-serif;
            background-image: url('image/buffetmenu.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            padding: 30px;
            overflow: hidden; 
        } 
        .second-content h1 {
            color: #fff; /* White font color */
            text-align: center;
            font-size: 100px; /* Larger font size for h2 */
            font-family: 'Montserrat';
            font-weight: bold;
        }
       .pricing-table {
            max-width: 1000px;
            margin: 50px auto;
            border-collapse: collapse;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            font-family: 'Montserrat';
            text-transform: uppercase;
          }
          .pricing-table th, 
          .pricing-table td {
            padding: 15px;
            text-align: left;
          }
          .pricing-table th {
            background-color: lightgrey; /* Beige color */
            color: black; /* Black text */
            font-size: 20px;
            letter-spacing: 1px;
          }
          .pricing-table td {
            background-color: white; /* White background */
            color: black; /* Black text */
          }
          .pricing-table .note {
            background-color: beige; /* Beige note background */
            font-size: 16px;
            text-align: center;
            font-style: italic;
          }
          .pricing-table .price {
            font-size: 18px;
            color: black; /* Black price text */
            font-weight: 600;
          }
          .pricing-table .combination {
            background-color: lightgrey; /* Beige combination background */
            color: black; /* Black combination text */
            font-weight: 600;
          }
          .pricing-table tr:nth-child(even) td {
            background-color: white; /* White background for even rows */
          }
          .pricing-table tr:last-child td {
            border-bottom: none;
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

        .content-h {
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center; /* Center content horizontally */
            text-align: left; /* Center text within each element */
        }
        .content-h h1 {
            color: #000;
            text-align: center;
            font-size: 25px;
            font-family: 'Montserrat';
            font-weight: bold;
            text-transform: uppercase;
        }


        .content-h p {
            font-size: 20px;
            margin: 20px 0;
            color: #424040;
            font-family: 'Candara', sans-serif;
            width: 70%; /* Set the width to occupy half the container */
            line-height: 1.5;
            text-transform: uppercases;
            text-align: center;
        }

        .lunch {
            font-family: 'Montserrat';
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            color: #333;
            text-transform: uppercase;
        }
                    .menu-header {
            text-align: center;
            margin-bottom: 30px;
          }

          .menu-header h1 {
            font-size: 24px;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 5px;
          }

          .menu-header .price {
            font-size: 28px;
            font-weight: bold;
          }

          .menu-header .min-pax {
            font-size: 18px;
            margin-top: 5px;
          }

          .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
          }

          .menu-section {
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
          }

          .menu-section h2 {
            font-size: 20px;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 10px;
          }

          .menu-section ul {
            list-style: none;
            padding: 0;
          }

          .menu-section ul li {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 5px;
            position: relative;
          }

          .menu-section ul li::before {
            content: '•';
            margin-right: 5px;
            color: #000; /* bullet color */
            font-weight: bold;
          }

          .menu-section ul li.star-item::after {
            content: '★';
            color: #000; /* star color */
            font-size: 18px;
            margin-left: 5px;
          }

          .menu-footer {
            text-align: center;
            font-style: italic;
            margin-top: 30px;
          }
          .image-grid {
          display: grid;
          grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
          grid-auto-rows: auto;
          grid-gap: 10px;
          margin: 0 auto;
          max-width: 900px; /* Adjust this value based on your preference */
        }

        .grid-item {
          position: relative;
          overflow: hidden;
        }

        .grid-item img {
          width: 100%;
          height: auto;
          display: block;
          transition: transform 0.3s ease;
        }

        .grid-item:hover img {
          transform: scale(1.1);
        }
          .menu-title {
            text-align: center;
            text-transform: uppercase;
            font-size: 36px;
            margin-bottom: 5px;
          }

          .menu-subtitle {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
          }

          .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
          }

          .menu-item {
            text-align: center;
          }

          .menu-item img {
            width: 100%;
            height: auto;
            max-width: 200px; /* Adjust based on your needs */
            margin-bottom: 10px;
          }

          .menu-item h3 {
            text-transform: uppercase;
            margin-bottom: 10px;
          }

          .menu-item p {
            margin: 0;
            padding: 0;
          }

          .price {
            font-weight: bold;
            margin-top: 10px;
          }

          @media (max-width: 768px) {
            .menu-grid {
              grid-template-columns: 1fr;
            }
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

            



    </style>
</head>
<body>
    <header>
        <div class="slideshow-container">
            <div class="mySlides fade">
                <img src="image/image1.jpg" style="width:100%;" alt="Image 1">
            </div>
            <div class="mySlides fade">
                <img src="image/image2.jpg" style="width:100%;" alt="Image 1">
            </div>
            <div class="mySlides fade">
                <img src="image/image3.jpg" style="width:100%;" alt="Image 2">
            </div>
            <div class="mySlides fade">
                <img src="image/image4.jpg" style="width:100%;" alt="Image 2">
            </div>
        </div>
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
        <br><br>
        <div class="header-content">
            <h1>MENUS</h1>
        </div>
    </header>
    <div class="content" data-aos="fade-up">
        <h2>A CATERING SERVIVE FOR ANY SIZE OR BUDGET</h2>
        <p>our elegant style of catering can be tailored to events of any size or budget</p> 

        <p>We are committed to using halal ingredients due to their alignment with ethical, sustainable practices and their adherence to our cultural and religious values. Supporting local halal producers not only boosts our community's economy but also ensures the freshness and superior taste of our dishes, making for a truly fantastic dining experience.</p>
    </div>
    <div class="content" data-aos="fade-up">
        <h2>Variations of Delicious Halal Menu Choices - Event Catering in KL, Malaysia</h2>
        <p>Party all halal with only the best cuisine your event can ask for! From the elaborate menu choices you get to pick according to your type of event, including corporate halal catering or wedding catering services, you would have all the energy you need to keep going all day long. Bites, appetizers, desserts and main dishes to your preferences with various menu selections suiting your event and budget make it a smooth process when it comes to hiring a halal event catering company when you’re in KL, Malaysia.</p> 
    </div>
        <div class="content" data-aos="fade-up">
        <h2>KL's Dedicated Event Catering Services with Fresh & Tempting Halal Menu Selections</h2>
        <p>Fresh from ingredients to presentation, the meals will appeal to all your five senses, leaving a magical imprint as part of your event. Have your guests experience mouth-filling tasty foods of our specialized buffet halal catering menu that get their momentum up throughout your event, and this is all possible with Perfect Match menu options giving you the flexibility to choose what pleases your need. A pleasure for us as a prominent and reliable event caterers to make a wholesome memory lasting for you.</p>  
        <p>With SALT. Catering as your chosen catering partner, you gain the freedom to explore our diverse menu options, granting you the flexibility to curate a dining selection that perfectly pleases your needs and preferences. Let us delight your senses and delight in the pleasure of being part of your extraordinary event!</p>
    </div>

    <br>
    <br>
    <br>
    <br>
    <div class="second-content">
        <h1>BUFFET</h1>
    </div>
    <br>
    <br>
    <table class="pricing-table">
  <thead>
    <tr>
      <th colspan="2">Pricing (ex SST)</th>
      <th>Combination 2 or More Corporate Packages</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td class="note" colspan="2">Min 50 pax. Prices inclusive of manpower, melamine plates & cups, simple buffet line setup (Monday - Friday only)</td>
      <td class="note">AM / Lunch / PM Buffet</td>
    </tr>
    <tr>
      <td rowspan="4" class="price">AM / Lunch / PM Buffet</td>
      <td class="price">Morning (AM) Break - RM22.00</td>
      <td class="price combination">Lunch A + AM or PM - RM50.00</td>
    </tr>
    <tr>
      <td class="price">Afternoon (PM) Break - RM22.00</td>
      <td class="price combination">Lunch B + AM or PM - RM58.00</td>
    </tr>
    <tr>
      <td class="price">Lunch A - RM28.00</td>
      <td class="price combination">Lunch A + AM + PM - RM65.00</td>
    </tr>
    <tr>
      <td class="price">Lunch B - RM38.00</td>
      <td class="price combination">Lunch B + AM + PM - RM78.00</td>
    </tr>
  </tbody>
</table>
 <br>
    <br>
    <br>
    <br>
    <div class="content-h">
    <h1>Morning (AM) Break  - RM22*/pax</h1>
        <p>earliest at 9am (9am - 11.30am only)</p>
        </div>
<div class="content-s" data-aos="fade-up">
    <div class="content-inner">
        <h3>Exclusive Breakfast</h3>
        <p>Baked Croissants</p>
        <p>Steamed Dim Sum Siew Mai</p>
        <p>Nasi Lemak</p>
        <p>Mee Goreng Mamak</p>
        <p>Mini Muffin</p>
        <p>Hot Coffee & Tea</p>
        <p>Fresh Chilled Juice</p>
    </div>
    <div class="picture-content" data-aos="fade-down">
        <img src="image/breakfast.svg" width="700" height="400">
    </div>
</div>
 <br>
    <br>
    <br>
    <br>
    <br>
    <br>
<div class="content-h">
    <h1>Afternoon (PM) Break  - RM22*/pax</h1>
        <p>(2pm - 4.30pm only)</p>
        </div>
         <div class="content-s" data-aos="fade-up">
         <div class="picture2-content" data-aos="fade-down">
        <img src="image/tea.svg" width="700" height="400">
    </div>
    <div class="content-inner">
        <h3>Exclusive Tea break</h3>
        <p>Roti Jala</p>
        <p>Fried Mee Hoon</p>
        <p>Dumplings</p>
        <p>Egg Mayo Sandwich</p>
        <p>Mini Donut</p>
        <p>Hot Coffee & Tea</p>
        <p>Fresh Chilled Juice</p>
    </div>
</div>
<br>
    <br>
    <br>
    <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>LUNCH A</h1>
        <p>RM28*/Pax</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Carb</h2>
    <ul>
      <li>Steamed White Rice</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Vegetables</h2>
    <ul>
      <li>Egg Drop Japanese Tofu</li>
      <li>Roasted Seasonal Vegetables</li>
      <li class="star-item">Garden Salad (Pesticide Free)</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Chicken</h2>
    <ul>
      <li>Curry Chicken w/ Potato</li>
      <li class="star-item">Classic Chicken Rendang</li>
      <li>Ayam Goreng Berempah</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Fish/Seafood</h2>
    <ul>
      <li>Sweet & Sour Fish Fillet</li>
      <li>Kong Po Fish Fillet</li>
      <li>Deep Fried Fish Fillet with Red Sauce</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Sides</h2>
    <ul>
      <li>Malaysian Omelette</li>
      <li>Thai Style Tofu</li>
      <li>Signature Curry Puffs</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Dessert</h2>
    <ul>
      <li>Assorted Western Mini Cakes</li>
      <li>Assorted Tropical Fruits</li>
      <li>Nyonya Kuih</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Beverage</h2>
    <ul>
      <li>Assorted Cordial Juice</li>
    </ul>
  </div>
</div>
</div>
<br>
    <br>
    <br>

<div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>LUNCH B</h1>
        <p>RM38*/Pax</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Carb</h2>
    <ul>
      <li>Steamed White Rice</li>
      <li>Nasi Hujan Panas</li>
      <li>Olive Herb Rice</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Vegetables</h2>
    <ul>
      <li>Egg Drop Japanese Tofu</li>
      <li>Roasted Seasonal Vegetables</li>
      <li class="star-item">Garden Salad (Pesticide Free)</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Chicken</h2>
    <ul>
      <li>Curry Chicken w/ Potato</li>
      <li class="star-item">Classic Chicken Rendang</li>
      <li>Ayam Goreng Berempah</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Fish/Seafood</h2>
    <ul>
      <li>Sweet & Sour Fish Fillet</li>
      <li>Kong Po Fish Fillet</li>
      <li>Deep Fried Fish Fillet with Red Sauce</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Seafood</h2>
    <ul>
      <li>Sambal Sotong</li>
      <li>Sotong Masak Kicap Berempah</li>
      <li class="star-item">Thai Style Spicy Squid</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Soup</h2>
    <ul>
      <li>Cream of Chicken & Corn Soup</li>
      <li>Clear Soup</li>
      <li>Wild Mushroom Soup</li>
    </ul>
  </div>
  
  <div class="menu-section">
    <h2>Sides</h2>
    <ul>
      <li>Malaysian Omelette</li>
      <li>Thai Style Tofu</li>
      <li>Signature Curry Puffs</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Dessert</h2>
    <ul>
      <li>Assorted Western Mini Cakes</li>
      <li>Assorted Tropical Fruits</li>
      <li>Nyonya Kuih</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Beverage</h2>
    <ul>
      <li>Assorted Cordial Juice</li>
    </ul>
  </div>
</div>
</div>
<br>
    <br>
    <br>
    <br>
    <br>
    <br>
     <div class="second-content">
        <h1>CANAPE</h1>
    </div>
     <br>
    <br>
    <br>
    <br>
    <br> 
    <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>Canape A RM40.00</h1>
        <p>(8 Items) 280g </p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Savoury</h2>
    <ul>
      <li>Seafood & Prawn Tartlet</li>
      <li>Chicken Katsu Mantou w Caramelized Onion</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Cold</h2>
    <ul>
      <li>Mushroom Duxelle Nibbles</li>
      <li>Smoked Salmon Mousse Tartlet</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Sweet</h2>
    <ul>
      <li>Strawberry Panna Cotta</li>
      <li>Assorted Western Mini Cakes</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Beverage</h2>
    <ul>
      <li>Ice Peach Tea</li>
      <li>Iced Detox Water with Fruit Slices</li>
    </ul>
  </div>
</div>
</div>
<br>
    <br>
    <br>

<div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>Canape B RM58.00</h1>
        <p>(10 Items) 365g</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Savoury</h2>
    <ul>
      <li>Seafood & Prawn Tartlet</li>
      <li>Mini Soft Shell Crab Bao</li>
      <li>Tuna Tataki</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Cold</h2>
    <ul>
      <li>Mushroom Duxelle Nibbles</li>
      <li>Smoked Salmon Mousse Tartlet</li>
      <li>Potato Croquette with Sour Cream</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Sweet</h2>
    <ul>
      <li>Assorted Les Chous Chous</li>
      <li>Mini Mango Cheesecake in Cups</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Beverage</h2>
    <ul>
      <li>Ice Peach Tea</li>
      <li>Iced Detox Water with Fruit Slices</li>
    </ul>
  </div>
</div>
</div>
  <br>
    <br>
    <br>
    <br>
    <br> 
     <div class="second-content">
        <h1>DOME</h1>
    </div>
    <br>
    <br>
    <br>
    <br>
    <div class="image-grid">
  <div class="grid-item"><img src="image/dome1.jpg" alt="Image 1 description"></div>
  <div class="grid-item"><img src="image/dome2.jpg" alt="Image 2 description"></div>
  <div class="grid-item"><img src="image/dome3.jpg" alt="Image 3 description"></div>
  <div class="grid-item"><img src="image/dome4.jpg" alt="Image 4 description"></div>
  <div class="grid-item"><img src="image/dome5.jpg" alt="Image 5 description"></div>
  <div class="grid-item"><img src="image/dome6.jpg" alt="Image 6 description"></div>
</div>
<br>
    <br>
    <br>
    <br>
    <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>Dome Special RM388* per table</h1>
        <p>Price inclusive of servers & basic table setup with melamine & stainless steel cutleries</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Carb</h2>
    <ul>
      <li>Steamed White Rice</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Vegetables (select one)</h2>
    <ul>
      <li>Acar Jelata</li>
      <li>Stir Fried Seasonal Mixed Vegetables</li>
      <li>Garlic Butter Seasonal Vegetables</li>
      <li>Egg Drop Japanese Tofu</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Chicken (select one)</h2>
    <ul>
      <li>Classic Chicken Rendang</li>
      <li>Ayam Masak Merah</li>
      <li>Chicken Curry w Potato</li>
      <li>Sweet & Sour Chicken</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Fish (select one)</h2>
    <ul>
      <li>Kam Heong Fish Fillet</li>
      <li>Fish Fillet w Thai sauce </li>
      <li>Deep Fried Fish Fillet with Red Sauce</li>
      <li>Sweet & Sour Fish Fillet</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Seafood (select one)</h2>
    <ul>
      <li>Sambal Sotong</li>
      <li>Sotong Masak Kicap Berempah</li>
      <li>Thai Style Spicy Squid</li>
      <li>Spicy Kam Heong Mixed Seafood</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Premium (select one)</h2>
    <ul>
      <li>Lamb Curry</li>
      <li>Sambal Prawn</li>
      <li>Thai Style Prawn</li>
      <li>Grilled Lamb Shoulder with Black Pepper Sauce</li>
    </ul>
  </div>
  
  <div class="menu-section">
    <h2>Inclusive</h2>
    <ul>
      <li>Melamine ware & stainless Steel</li>
      <li>1 server : 4 Tables</li>
      <li>Tissue Napkin & Table No Stand</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Dessert</h2>
    <ul>
      <li>Assorted Tropical Fruits</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Beverage</h2>
    <ul>
      <li>Cordial Juice</li>
    </ul>
  </div>
</div>
</div>
<br>
    <br>
    <br>
    <br>
    <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>Dome Premium RM588* per table</h1>
        <p>Price inclusive of servers & basic table setup with melamine & stainless steel cutleries</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Carb</h2>
    <ul>
      <li>Steamed White Rice</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Vegetables (select one)</h2>
    <ul>
      <li>Acar Jelata</li>
      <li>Stir Fried Seasonal Mixed Vegetables</li>
      <li>Garlic Butter Seasonal Vegetables</li>
      <li>Egg Drop Japanese Tofu</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Chicken (select one)</h2>
    <ul>
      <li>Classic Chicken Rendang</li>
      <li>Ayam Masak Merah</li>
      <li>Chicken Curry w Potato</li>
      <li>Sweet & Sour Chicken</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Fish (select one)</h2>
    <ul>
      <li>Kam Heong Fish Fillet</li>
      <li>Fish Fillet w Thai sauce </li>
      <li>Deep Fried Fish Fillet with Red Sauce</li>
      <li>Sweet & Sour Fish Fillet</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Seafood (select one)</h2>
    <ul>
      <li>Sambal Sotong</li>
      <li>Sotong Masak Kicap Berempah</li>
      <li>Thai Style Spicy Squid</li>
      <li>Spicy Kam Heong Mixed Seafood</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Premium (select one)</h2>
    <ul>
      <li>Lamb Curry</li>
      <li>Sambal Prawn</li>
      <li>Thai Style Prawn</li>
      <li>Grilled Lamb Shoulder with Black Pepper Sauce</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Side (select one)</h2>
    <ul>
      <li>Steamed Dime Sum Siew Mai</li>
      <li>Signature Curry Puffs</li>
      <li>Fried Spring Rolls with Thai Sauce</li>
      <li>Deep Fried Gyoza w Lemon Mayo Dip</li>
    </ul>
  </div>
  
  <div class="menu-section">
    <h2>Inclusive</h2>
    <ul>
      <li>Melamine ware & stainless Steel</li>
      <li>1 server : 4 Tables</li>
      <li>Tissue Napkin & Table No Stand</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Dessert</h2>
    <ul>
      <li>Assorted Tropical Fruits</li>
      <li>Assorted Kuih</li>
      <li>Assorted Mini Western Cakes</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Drink</h2>
    <ul>
      <li>Cordial Juice</li>
      <li>Bottled Mineral water</li>
    </ul>
  </div>
</div>
</div>
<br>
    <br>
    <br>
    <br>
     <div class="second-content">
        <h1>WEDDING</h1>
    </div>
    <br>
    <br>
    <br>
    <br>
     <div class="image-grid">
  <div class="grid-item"><img src="image/wed1.jpg" alt="Image 1 description"></div>
  <div class="grid-item"><img src="image/wed2.jpg" alt="Image 2 description"></div>
  <div class="grid-item"><img src="image/wed3.jpg" alt="Image 3 description"></div>
  <div class="grid-item"><img src="image/wed4.jpg" alt="Image 4 description"></div>
  <div class="grid-item"><img src="image/wed5.jpg" alt="Image 5 description"></div>
  <div class="grid-item"><img src="image/wed6.jpg" alt="Image 6 description"></div>
</div>
 <br>
    <br>
    <br>
    <br>
     <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>Wedding Buffet A (RM78.00)</h1>
        <p>Price inclusive of buffet setup and standard manpower arrangement</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Carb (select one)</h2>
    <ul>
      <li>Steamed White Rice</li>
      <li>Nasi Tomato with Raisins & Cashewnuts</li>
      <li>Olive Herb Rice</li>
      <li>Mee Mamak</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Vegetables (select one)</h2>
    <ul>
      <li>Garden Salad</li>
      <li>Stir Fried Seasonal Mixed Vegetables</li>
      <li>Egg Drop Japanese Tofu</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Chicken (select one)</h2>
    <ul>
      <li>Classic Chicken Rendang</li>
      <li>Ayam Masak Merah</li>
      <li>Roasted Chicken Chop with Mushroom Au Jus</li>
      <li>Ayam Goreng Berempah</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Fish/Seafood (select one)</h2>
    <ul>
      <li>Sweet & Sour Fish Fillet</li>
      <li>Sotong Masak Kicap Berempah</li>
      <li>Deep Fried Fish Fillet with Red Sauce</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Premium (select one)</h2>
    <ul>
      <li>Sambal Sotong</li>
      <li>Authentic Beef Rendang</li>
      <li>Thai Style Prawn</li>
      <li>Steamed Dim Sum Siew Mai</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Live Station (50% portion)</h2>
    <ul>
      <li>Live Carving - Herb Lamb Leg with Rosemary Jus</li>
      <li>Inclusive Chef on Site</li>
    </ul>
  </div>
  
  <div class="menu-section">
    <h2>Deep Fried on site</h2>
    <ul>
      <li>signature Curry Puff</li>
      <li>Deep Fried Gyoza with Dip</li>
      <li>Deep Fried Potato Wedges with Dip</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Light Bite pre-dinner (50% portion)</h2>
    <ul>
      <li>Chicken Katsu Mantou w Caramelized Onion</li>
      <li>Assorted Nyonya Kuih (available after 3pm)</li>
      <li>Assorted Mini French Danish</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Dessert (select two)</h2>
    <ul>
      <li>Chilled Sea Coconut with Longan</li>
      <li>Honey Dew Sago (Cold)</li>
      <li>Crispy Chinese Pancake</li>
      <li>Assorted Mini Western Cakes</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Drink (select one)</h2>
    <ul>
      <li>Iced Detox Water with Fruit Slices </li>
      <li>Hot Coffee & Tea</li>
      <li>Ice Lemon Tea</li>
      <li>Tropical Cordial Punch with Fruit Slices</li>
    </ul>
  </div>
</div>
</div>

<br>
    <br>
    <br>
    <br>
     <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>Wedding Buffet B (RM128.00)</h1>
        <p>Price inclusive of buffet setup and standard manpower arrangement</p>
        <p>1 dedicated server for 1 VIP Table (10 pax)</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Carb (select one)</h2>
    <ul>
      <li>Steamed White Rice</li>
      <li>Nasi Tomato with Raisins & Cashewnuts</li>
      <li>Olive Herb Rice</li>
      <li>Mee Mamak</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Vegetables (select one)</h2>
    <ul>
      <li>Garden Salad</li>
      <li>Stir Fried Seasonal Mixed Vegetables</li>
      <li>Egg Drop Japanese Tofu</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Chicken (select one)</h2>
    <ul>
      <li>Classic Chicken Rendang</li>
      <li>Ayam Masak Merah</li>
      <li>Roasted Chicken Chop with Mushroom Au Jus</li>
      <li>Ayam Goreng Berempah</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Fish/Seafood (select one)</h2>
    <ul>
      <li>Sweet & Sour Fish Fillet</li>
      <li>Sotong Masak Kicap Berempah</li>
      <li>Deep Fried Fish Fillet with Red Sauce</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Premium (select one)</h2>
    <ul>
      <li>Sambal Sotong</li>
      <li>Authentic Beef Rendang</li>
      <li>Thai Style Prawn</li>
      <li>Steamed Dim Sum Siew Mai</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Soup (select one)</h2>
    <ul>
      <li>Cream of Chicken & Corn Soup</li>
      <li>Clear Soup</li>
      <li>Wild Mushroom Soup</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Live Station 1</h2>
    <ul>
      <li>Live Carving - Herb Lamb Leg with Rosemary Jus</li>
      <li>Sous Vide Ribeye Steak</li>
    </ul>
  </div>
   <div class="menu-section">
    <h2>Live Station 2</h2>
    <ul>
      <li>Chicken/Beef Satay</li>
      <li>Live Pasta Station</li>
    </ul>
  </div>
  
  <div class="menu-section">
    <h2>Deep Fried on site</h2>
    <ul>
      <li>signature Curry Puff</li>
      <li>Deep Fried Gyoza with Dip</li>
      <li>Deep Fried Potato Wedges with Dip</li>
      <li>Deep Fried Samsosa</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Light Bite pre-dinner (50% portion)</h2>
    <ul>
      <li>Chicken Katsu Mantou w Caramelized Onion</li>
      <li>Assorted Nyonya Kuih (available after 3pm)</li>
      <li>Assorted Mini French Danish</li>
    </ul>
  </div>
   <div class="menu-section">
    <h2>Canape</h2>
    <ul>
      <li>Potato Croquette with Sour Cream</li>
      <li>Seafood & Prawn tartlet</li>
      <li>Complimentary 2 x Add-on from List below</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Dessert (select two)</h2>
    <ul>
      <li>Chilled Sea Coconut with Longan</li>
      <li>Honey Dew Sago (Cold)</li>
      <li>Crispy Chinese Pancake</li>
      <li>Assorted Mini Western Cakes</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Drink (select one)</h2>
    <ul>
      <li>Iced Detox Water with Fruit Slices </li>
      <li>Hot Coffee & Tea</li>
      <li>Ice Lemon Tea</li>
      <li>Tropical Cordial Punch with Fruit Slices</li>
    </ul>
  </div>
</div>
</div>

  <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>Add Ons</h1>
        <p>only capables for wedding buffet</p>
        </div>

<div class="menu-grid">
  <div class="menu-item">
    <img src="image/addon1.jpg" alt="Beverage Counter">
    <h2>Add - On 1</h2>
    <p>Beverage Counter</p>
    <p>2x Mocktail Selection (Glass/Pax)</p>
    <p>Whole Coconut (1ea)</p>
    <p>Chilled Fresh Juice (160ml/Pax)</p>
    <p class="price">RM2500/100pax Ala Carte</p>
  </div>
  <div class="menu-item">
    <img src="image/addon2.jpg" alt="Dessert Station">
    <h2>Add - On 2</h2>
    <p>Dessert Station</p>
    <p>Ice Kacang/Chendol on site</p>
    <p>Assorted Kuih Platter</p>
    <p>Assorted Fruits & Berries Platter</p>
    <p>Assorted Mini Cheesecakes</p>
    <p class="price">RM2500/100pax Ala Carte</p>
  </div>
  <div class="menu-item">
    <img src="image/addon3.jpg" alt="Pre Dinner Canape Upgrade">
    <h2>Add - On 3</h2>
    <p>Pre Dinner Canape Upgrade</p>
    <p>Angus Beef Toasties (1pc)</p>
    <p>Creamy Garlic Scallop with Salmon Roe (1pc)</p>
    <p>Caviar Bites (1pc)</p>
    <p class="price">RM2500/100pax Ala Carte</p>
  </div>

  <div class="menu-item">
    <img src="image/addon4.jpg" alt="Pre Dinner Canape Upgrade">
    <h2>Add - On 4</h2>
    <p>Appetizer Corner</p>
    <p>Assorted Fruits and berries platter</p>
    <p>Cheese Platter</p>
    <p>Green Salad & Spread (with pesticide free greens)</p>
    <p class="price">RM2500/100pax Ala Carte</p>
  </div>
  <div class="menu-item">
    <img src="image/addon5.jpg" alt="Pre Dinner Canape Upgrade">
    <h2>Add - On 5</h2>
    <p>BBQ Station</p>
    <p> Sausage</p>
    <p>Lamb Shoulder</p>
    <p>Squid</p>
    <p>Condiments</p>
    <p class="price">RM3000/100 pax ala carte</p>
  </div>
</div>
</div>
<br>
<br>
<br>
<br>
 <div class="second-content">
        <h1>WESTERN PLATED</h1>
    </div>
    <br>
    <br>
    <br>
    <br>

    <div class="image-grid">
  <div class="grid-item"><img src="image/western1.jpg" alt="Image 1 description"></div>
  <div class="grid-item"><img src="image/western2.jpg" alt="Image 2 description"></div>
  <div class="grid-item"><img src="image/western3.jpg" alt="Image 3 description"></div>
  <div class="grid-item"><img src="image/western4.jpg" alt="Image 4 description"></div>
  <div class="grid-item"><img src="image/western5.jpg" alt="Image 5 description"></div>
  <div class="grid-item"><img src="image/western6.jpg" alt="Image 6 description"></div>
</div>
 <br>
    <br>
    <br>
    <br>
      <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>A Dainty 4-Course Meal</h1>
        <p>RM120.00* Per Pax</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Starter (select one)</h2>
    <ul>
      <li>Honey & Oregano Rubbed Chicken Salad</li>
      <li>Deep Fried Crabstick Cake with Salad</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Appertizer</h2>
    <ul>
      <li>Creamy Mushroom Soup with Crispy Garlic Herb Croutons </li>
      <li>Complimentary Soft Rolls & Butter</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Main Course (select one)</h2>
    <ul>
      <li>Crispy Norwegian Salmon with Spring Pea Puree & Lemon Butter Sauce</li>
      <li>Sous Vide Chicken Roulade with Creamed Spinach & Roasted Potatoes</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Dessert</h2>
    <ul>
      <li>Panna Cotta with Mix Berries</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Beverages</h2>
    <ul>
      <li>Iced Detox Water with Fruit Slices </li>
      <li>Cold Brew Peach Flavored Iced Tea</li>
    </ul>
  </div>
</div>
</div>
<br>
    <br>
    <br>
      <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>A Lucious 4-Course Meal </h1>
        <p>RM150.00* Per Pax</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Starter (select one)</h2>
    <ul>
      <li>Honey & Oregano Rubbed Chicken Salad</li>
      <li>Deep Fried Crabstick Cake with Salad</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Appertizer</h2>
    <ul>
      <li>Creamy Mushroom Soup with Crispy Garlic Herb Croutons </li>
      <li>Complimentary Soft Rolls & Butter</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Main Course (select one)</h2>
    <ul>
      <li>Braised Lamb Osso Buco with Cauliflower Puree & Gremolata </li>
      <li>Pan Fried Halibut, Broccoli-Parmesan Puree, Pan-Roasted Vegetables & Lemon Cream Sauce</li>
      <li>Pan-Seared Angus Striploin with Cauliflower Puree & Roasted Potatoes (Medium)</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Dessert</h2>
    <ul>
      <li>Premium Chocolate Truffle Slice Cake</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Beverages</h2>
    <ul>
      <li>Iced Detox Water with Fruit Slices </li>
      <li>Cold Brew Peach Flavored Iced Tea</li>
    </ul>
  </div>
</div>
</div>
<br>
    <br>
    <br>
      <div class="lunch" data-aos='fade-up'>
   <div class="content-h">
    <h1>The Vegetarian Favourite</h1>
        <p>RM120.00* Per Pax</p>
        </div>

<div class="menu-container">
  <div class="menu-section">
    <h2>Starter (select one)</h2>
    <ul>
      <li>Chick Pea Salad with Roasted Honey Glaze Pumpkin</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Appertizer</h2>
    <ul>
      <li>Creamy 4-Mushroom Soup with Crispy Garlic Herb Croutons  </li>
      <li>Complimentary Soft Rolls & Butter</li>
    </ul>
  </div>

  <div class="menu-section">
    <h2>Main Course</h2>
    <ul>
      <li>B Stuffed Portobello Mushrooms with Marinara (V) (contains dairy)</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Dessert</h2>
    <ul>
      <li>Panna Cotta with Mix Berries</li>
    </ul>
  </div>
  <div class="menu-section">
    <h2>Beverages</h2>
    <ul>
      <li>Iced Detox Water with Fruit Slices </li>
      <li>Cold Brew Peach Flavored Iced Tea</li>
    </ul>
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
                    <li><i class="fa fa-file" style="font-size:16px"></i> <a href="menu.php">MENUS</a></li> 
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
     // Slideshow Function
var slideIndex = 0;
showSlides();

function showSlides() {
    var i;
    var slides = document.getElementsByClassName("mySlides");
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }
    slideIndex++;
    if (slideIndex > slides.length) {
        slideIndex = 1;
    }
    slides[slideIndex - 1].style.display = "block";
    setTimeout(showSlides, 2000); // Change image every 2 seconds
}

// Initialize AOS Animation Library
AOS.init();

    AOS.refresh();

    </script>
</body>
</html>
