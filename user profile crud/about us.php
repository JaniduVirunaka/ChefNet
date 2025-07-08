<!DOCTYPE html>
<html>
  <head>
    <link rel="stylesheet" href="about us.css" />
  </head>
  <body>
<header>
    <nav class="navbar">
        <!-- Site logo on the left -->
        <div class="logo">
            <img src="style\images\Chef net logo transparant.png" alt="Site Logo">
        </div>

        <!-- Navigation links and Search bar -->
        <div class="nav-container">
            <!-- Navigation links -->
            <ul class="nav-links">
                <li><a href="Homepage.php">Home</a></li>
                <li><a href="#">My Recipes</a></li>
                <li><a href="#">Articles</a></li>
                <li><a href="sign-up.php">Register</a></li>
                <li><a href="about us.php">About Us</a></li>
            </ul>

            <!-- Search bar -->
            <div class="search">
                <form action="##" method="get" class="search-form">
                <input type="text"name="keywords" placeholder="Search Recipes" class="serch-input" >
                <button type="Search" class="serch-button">Search</button>
            </form>
            </div>
        </div>

        

        
        <!-- Login and Sign Up buttons -->
        <div class="auth-buttons">
            
            <button onclick="window.location.href='Login_Page.php'" class="login-btn">Login</button>
            <button onclick="window.location.href='sign-up.php'" class="signup-btn">Sign Up</button>

            
            
        </div>
      
            <form action="" method="post">
            <button type="button" name="logout" onclick="window.location.href='user-profile.php'" class="login-btn">EDIT PROFILE</button>
            <button class="signup-btn" name="logout">LOG OUT</button>

            </form>
        <div class="auth-buttons">
            
        </div>
        
    </nav>
</header>
    <object data="../Common/header.html" width="100%"></object>
    <div class="about">
      <br />
      <h1>About Us</h1>
      <p style="font-size: 10px">
        <b><center>Welcome to our Recipe Management System!</center></b>
      </p>
      <p>
        <b
          ><center>
            We are passionate about cooking and believe that everyone should
            have access to delicious and healthy recipes.
          </center></b
        >
      </p>

      <div class="description">
        <p>
          ChefNet is not just another recipe management system; it's your
          personal sous chef, your culinary advisor, and your kitchen confidant,
          all rolled into one intuitive platform.<br />
          Whether you're a seasoned chef or just starting your culinary journey,
          ChefNet is here to inspire, organize, and elevate your cooking
          adventures.
        </p>
        <p>
          Our mission is simple: to empower you to explore, create, and share
          delicious meals with confidence. With ChefNet, you can discover a
          world of mouthwatering recipes curated from top chefs, <br />
          home cooks, and culinary experts around the globe. From quick weekday
          dinners to gourmet feasts for special occasions, we've got you covered
          with a diverse range of recipes to suit every taste and occasion.
        </p>
        <p>
          But ChefNet is more than just a recipe repository. It's a dynamic
          platform designed to streamline every aspect of your cooking
          experience. With powerful search and filtering capabilities, <br />
          you can easily find the perfect recipe for any craving or dietary
          preference. Our smart meal planning tools help you organize your
          week's meals with ease, while interactive shopping lists ensure you
          never forget an ingredient at the store.
        </p>
        <p>
          And the best part? ChefNet is a community-driven platform where food
          lovers like you can connect, collaborate, and share their culinary
          creations. Join discussions, swap cooking tips, and showcase your own
          recipes to inspire others on their cooking journey.
        </p>
        <p>
          So whether you're whipping up a quick breakfast, hosting a dinner
          party, or tackling a new culinary challenge, let ChefNet be your
          trusted companion in the kitchen. Happy cooking!
        </p>
      </div>
      <hr />
    </div>

    <br />
    <h2>Our Team</h2>

    <div class="team-member">
      <img src="" alt="Team Member 1" />
      <div>
        <h3>Chanuka Thalawaththa</h3>
        <p><b>Founder </b></p>
        <p>
          Chanuka is our group leader and founder of ChefNet.He is dedicated to
          sharing his love for cooking with the world.
        </p>
      </div>
    </div>

    <div class="team-member">
      <img src="../Images/janidu.jpg" alt="Team Member 2" />
      <div>
        <h3>Janidu Weerasekara</h3>
        <p><b>Community Manager</b></p>
        <p>
          Janidu is a data analyst and social service worker who communicate
          with users to solve their problems, reply to user reviews and also
          manages articles uploaded by users.
        </p>
      </div>
    </div>

    <div class="team-member">
      <img src="../Images/akila.jpg" alt="Team Member 3" />
      <div>
        <h3>Akila Senevirathne</h3>
        <p><b>Tester</b></p>
        <p>Akila tests the webpage for bugs and fixes them.</p>
      </div>
    </div>

    <div class="team-member">
      <img src="../Images/Sulakshi.jpg" alt="Team Member 4" />
      <div>
        <h3>Sulakshi Serasinghe</h3>
        <p><b>Admin</b></p>
        <p>
          Sulakshi is the Admin of the ChefNet website. She moderates all the
          features.
        </p>
      </div>
    </div>

    <div class="team-member">
      <img src="../Images/samadhi.jpg" alt="Team Member 5" />
      <div>
        <h3>Samadhi Nawarathna</h3>
        <p><b>Chef</b></p>
        <p>
          Samadhi is a professional chef with over 10 years of experience in the
          culinary industry.She creates delicious and nutritious recipes that
          cater to various dietary needs and preferences.
        </p>
      </div>
    </div>
    <div style="height: 100px"></div>

    <object data="../Common/footer.html" width="100%" height="230px"></object>

    <!-- Footer Section -->
<footer class="footer">
  <div class="footer-content">
      <!-- Left corner social media links -->
      <div class="footer-left">
          <p>Follow us on:</p>
          <div class="social-links">
              <a href="https://facebook.com" target="_blank">Facebook</a> |<br>
              <a href="https://instagram.com" target="_blank">Instagram</a> 
              |
              <a href="https://twitter.com" target="_blank">Twitter</a>
          </div>
      </div>

      <!-- Center section with additional links -->
      <div class="footer-center">
          <p>
              Explore |
              <a href="/about.html">About Us</a> |
              <a href="/contact.html">Contact</a>
          </p>
          <p>
              Services |
              <a href="/recipes.html">My Recipes</a> |
              <a href="/articles.html">Articles</a> |
              <a href="/register.html">Register</a>
          </p>
          <p>
              Support |
              <a href="/help.html">Help</a>
          </p>
      </div>

      <!-- Right section with logo and additional text -->
      <div class="footer-right">
          <img src="C:\Users\USER\Downloads\Chef net logo new2.png" alt="Site Logo" width="60" height="60">
          <p><b>DO YOU NEED ANY SUPPORT?</b><br>For any inquiries, contact us at support@chefnet.com.</p>
      </div>
  </div>
  <hr class="hr-color">
  <!-- Footer Bottom Section (Copyright) -->
  <div class="footer-bottom">
      <p>&copy; 2024 ChefNet.com. All rights reserved. | Copyright 2022</p>
  </div>
</footer>
  </body>
</html>
