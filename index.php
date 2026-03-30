<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Shubh Palace</title>
    <!-- Force Cache Refresh with ?v=4 -->
    <link rel="stylesheet" href="css/style.css?v=4">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <!-- TOP INFO BAR -->
    <div class="top-bar">
        <div class="time-info">
            <i class="fas fa-clock" style="color: #d4af37;"></i> <span id="clock" style="font-weight: bold;"></span> | <span id="date"></span>
        </div>
        <div class="check-times" style="font-weight: bold; color: #d4af37; text-transform: uppercase; font-size: 0.8rem;">
            Check-in: 12:00 PM | Check-out: 11:00 AM
        </div>
        <div class="weather-widget">
            <a class="weatherwidget-io" href="https://forecast7.com/en/24d4886d70/deoghar/" data-label_1="DEOGHAR" data-label_2="WEATHER" data-theme="original" >DEOGHAR</a>
            <script>
            !function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0];if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src='https://weatherwidget.io/js/widget.min.js';fjs.parentNode.insertBefore(js,fjs);}}(document,'script','weatherwidget-io-js');
            </script>
        </div>
    </div>

    <!-- NAVIGATION -->
    <div class="nav-container">
        <div class="logo">
            <div class="logo-circle">S</div>
            <div>THE <span>SHUBH PALACE</span></div>
        </div>
        <nav>
            <ul>
                <li><a href="index.php" class="active">HOME</a></li>
                <li><a href="#rooms_and_rates">ROOMS</a></li>
                <li><a href="image_gallery.php">GALLERY</a></li>
                <li><a href="user_login.php">LOGIN</a></li>
                <li><a href="admin_login.php">ADMIN</a></li>
                <li><a href="#contact">CONTACT</a></li>
            </ul>
        </nav>
    </div>

    <!-- HERO SLIDESHOW -->
    <div class="hero">
        <div class="slideshow-container">
            <div class="mySlides fade">
                <img src="Images/1.jpg" alt="Hotel View 1">
                <div class="details-overlay">
                    <h2>Enjoy The Dream Experience</h2>
                </div>
            </div>
            <div class="mySlides fade">
                <img src="Images/2.jpg" alt="Hotel View 2">
                <div class="details-overlay">
                    <h2>Redefine Luxury</h2>
                </div>
            </div>
            <div class="mySlides fade">
                <img src="Images/3.jpg" alt="Hotel View 3">
                <div class="details-overlay">
                    <h2>Savour Every Service</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- WELCOME SECTION -->
    <section class="welcome">
        <h2>Experience A Royal Stay</h2>
        <p>Find our friendly welcoming reception and enjoy fantastic offers.</p>
        <a href="user_login.php" class="cta-button">RESERVE A ROOM NOW</a>
    </section>

    <!-- ROOMS GRID -->
    <section id="rooms_and_rates" class="rooms-section">
        <div style="text-align:center;"><h2 class="section-title">OUR ROOMS</h2></div>
        
        <div class="room-grid">
            <!-- Room 1 -->
            <div class="room-card">
                <img src="images/1.jpg" alt="Deluxe Room">
                <div class="room-info">
                    <h3>Deluxe Room</h3>
                    <p>Perfect for couples. Luxury amenities included.</p>
                </div>
            </div>
            <!-- Room 2 -->
            <div class="room-card">
                <img src="images/2.jpg" alt="Executive Room">
                <div class="room-info">
                    <h3>Executive Room</h3>
                    <p>Spacious and elegant design for business travelers.</p>
                </div>
            </div>
            <!-- Room 3 -->
            <div class="room-card">
                <img src="images/3.jpg" alt="Standard Room">
                <div class="room-info">
                    <h3>Standard Room</h3>
                    <p>Comfortable and affordable stay for everyone.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER / CONTACT -->
    <footer id="contact">
        <div class="footer-content">
            <div class="contact-info">
                <h2>Contact Us</h2>
                <hr style="width: 50px; border: 2px solid #ffeb3b; margin: 10px 0;">
                <p class="foot-text"><i class="fas fa-envelope"></i> rajput08shubham@gmail.com</p>
                <p class="foot-text"><i class="fas fa-phone"></i> 8877403759</p>
                <p class="foot-text"><i class="fas fa-map-marker-alt"></i> Baithnathpur, Deoghar, Jharkhand</p>
            </div>
            
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14518.730303254593!2d86.6669!3d24.4851!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f1165030000001%3A0x4000000000000000!2sBaidyanathpur%2C%20Deoghar%2C%20Jharkhand!5e0!3m2!1sen!2sin!4v1707141000000!5m2!1sen!2sin" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
        <div style="text-align: center; margin-top: 20px; font-size: 0.8rem;">
            &copy; 2026 The Shubh Palace. All Rights Reserved. | Developed by Shubham Kumar
        </div>
    </footer>

    <!-- CLOCK SCRIPT -->
    <script>
        function updateClock() {
            var now = new Date();
            var days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            
            var timeString = now.toLocaleTimeString();
            var dateString = days[now.getDay()] + ', ' + months[now.getMonth()] + ' ' + now.getDate() + ', ' + now.getFullYear();
            
            document.getElementById('clock').textContent = timeString;
            document.getElementById('date').textContent = dateString;
        }
        setInterval(updateClock, 1000);
        updateClock(); 
    </script>

    <!-- SLIDESHOW SCRIPT -->
    <script>
        var slideIndex = 0;
        showSlides();

        function showSlides() {
            var i;
            var slides = document.getElementsByClassName("mySlides");
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";  
            }
            slideIndex++;
            if (slideIndex > slides.length) {slideIndex = 1}    
            slides[slideIndex-1].style.display = "block";  
            setTimeout(showSlides, 4500); 
        }
    </script>
</body>
</html>
