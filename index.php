<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental | Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #ff6600;
            --secondary-color: #333;
            --light-gray: rgb(226, 223, 223);
            --dark-accent: rgb(145, 60, 3);
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            color: #333;
        }
        
        nav {
            display: flex;
            position: fixed;
            width: 100%;
            justify-content: space-between;
            align-items: center;
            background: rgba(51, 51, 51, 0.9);
            color: white;
            padding: 15px 5%;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        nav.scrolled {
            background: rgba(0, 0, 0, 0.95);
            padding: 10px 5%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-color);
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            font-size: 1.5rem;
        }
        
        .nav-links {
            list-style: none;
            gap: 20px;
            display: flex;
            align-items: center;
        }
        
        .nav-links li {
            margin: 0 15px;
            position: relative;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            display: flex;
            align-items: center;
        }
        
        .nav-links a:hover {
            color: var(--primary-color);
        }
        
        .nav-links a i {
            margin-right: 8px;
        }
        
        .nav-links li::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            bottom: -5px;
            left: 0;
            transition: width 0.3s;
        }
        
        .nav-links li:hover::after {
            width: 100%;
        }
        
        .menu-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: white;
            transition: all 0.3s;
        }
        
        .menu-toggle:hover {
            color: var(--primary-color);
        }
        
        .hero {
            text-align: center;
            padding: 180px 20px 100px;
            min-height: 500px;
            margin: auto;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1502877338535-766e1452684a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') no-repeat center center/cover;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 600px;
            margin-bottom: 30px;
        }
        
        .about {
            text-align: center;
            padding: 100px 20px;
            min-height: 400px;
            background: var(--dark-accent);
            color: white;
            position: relative;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 30px;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            margin-top: 20px;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .btn:hover {
            background: #e65c00;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }
        
        .btn i {
            margin-left: 8px;
        }
        
        @media screen and (max-width: 768px) {
            .nav-links {
                display: none;
                flex-direction: column;
                background: rgba(0, 0, 0, 0.95);
                position: absolute;
                width: 100%;
                top: 70px;
                left: 0;
                padding: 20px 0;
                align-items: center;
            }
            
            .nav-links li {
                margin: 15px 0;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .logo {
                font-size: 1.5rem;
            }
        }
        
        .car {
            text-align: center;
            padding: 100px 20px;
            min-height: 600px;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
            background: var(--light-gray);
        }
        
        .section-title {
            width: 100%;
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: var(--secondary-color);
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }
        
        .section-title h2::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 3px;
            background: var(--primary-color);
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .car-card {
            width: 350px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
            overflow: hidden;
        }
        
        .car-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .car-card img {
            width: 100%;
            height: 220px;
            border-radius: 8px;
            object-fit: cover;
            margin-bottom: 15px;
            transition: transform 0.3s;
        }
        
        .car-card:hover img {
            transform: scale(1.05);
        }
        
        .car-card h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: var(--secondary-color);
        }
        
        .car-details {
            display: flex;
            justify-content: space-around;
            margin: 15px 0;
        }
        
        .car-details span {
            display: flex;
            align-items: center;
            color: #666;
        }
        
        .car-details i {
            margin-right: 5px;
            color: var(--primary-color);
        }
        
        .car-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary-color);
            margin: 15px 0;
        }
        
        .rent {
            background: var(--primary-color);
            position: absolute;
            right: 50px;
            top: 50%;
            transform: translateY(-50%);
            width: 80px;
            height: 250px;
            color: #fff;
            padding: 20px 10px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 10;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .rent:hover {
            background: #e65c00;
            transform: translateY(-50%) scale(1.05);
        }
        
        .rent p {
            font-size: 1.3rem;
            font-family: 'Arial', sans-serif;
            font-weight: bold;
            writing-mode: vertical-rl;
            text-orientation: mixed;
            margin: 0;
            letter-spacing: 2px;
        }
        
        .contact {
            padding: 100px 20px;
            background: white;
            text-align: center;
        }
        
        .contact-form {
            max-width: 600px;
            margin: 0 auto;
            background: var(--light-gray);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }
        
        .form-group textarea {
            height: 120px;
        }
        
        footer {
            background: var(--secondary-color);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer-section {
            flex: 1;
            min-width: 250px;
            margin-bottom: 20px;
        }
        
        .footer-section h3 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }
        
        .footer-section p, .footer-section a {
            color: #bbb;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-section a:hover {
            color: var(--primary-color);
        }
        
        .social-icons a {
            display: inline-block;
            margin-right: 15px;
            font-size: 1.2rem;
            color: #bbb;
            transition: color 0.3s;
        }
        
        .social-icons a:hover {
            color: var(--primary-color);
        }
        
        .copyright {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #444;
        }
        
        @media (max-width: 992px) {
            .rent {
                display: none;
            }
        }
        
        /* Animation classes */
        .fade-in {
            animation: fadeIn 1s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .slide-up {
            animation: slideUp 0.8s ease-out;
        }
        
        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(50px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <header>
        <nav id="navbar">
            <div class="logo"><i class="fas fa-car"></i>CarBooking</div>
            <ul class="nav-links">
                <li><a href="#"><i class="fas fa-home"></i>Home</a></li>
                <li><a href="#about"><i class="fas fa-info-circle"></i>About</a></li>
                <li><a href="#cars"><i class="fas fa-car-side"></i>Services</a></li>
                <li><a href="#contact"><i class="fas fa-envelope"></i>Contact</a></li>
                <li><a href="users/login.php" class="btn"><i class="fas fa-calendar-check"></i>Book Now</a></li>
            </ul>
            <div class="menu-toggle"><i class="fas fa-bars"></i></div>
        </nav>
    </header>
    
    <section class="hero">
        <h1 class="fade-in">Fast & Easy Car Rentals</h1>
        <p class="fade-in">Book your perfect car quickly and affordably</p>
        <a href="cars.php" class="btn slide-up">Explore Cars <i class="fas fa-arrow-right"></i></a>
    </section>
    
    <div class="rent" id="quickBookBtn">
        <p>BOOK A RIDE NOW</p>
    </div>
    
    <section class="about" id="about">
        <div class="section-title">
            <h2>About Us</h2>
        </div>
        <div style="max-width: 800px; margin: 0 auto;">
            <p style="font-size: 1.1rem; line-height: 1.8;">We are a premier car rental service dedicated to providing high-quality vehicles at competitive prices. With over 10 years of experience in the industry, we pride ourselves on excellent customer service and a wide selection of vehicles to suit every need.</p>
        </div>
        <a href="#cars" class="btn" style="margin-top: 30px;">Our Fleet <i class="fas fa-chevron-down"></i></a>
    </section>
    
    <section class="car" id="cars">
        <div class="section-title">
            <h2>Our Fleet</h2>
            <p>Choose from our wide selection of vehicles</p>
        </div>
        
        <div class="car-card slide-up">
            <img src="https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Economy Car">
            <h3>Economy Class</h3>
            <div class="car-details">
                <span><i class="fas fa-users"></i> 4</span>
                <span><i class="fas fa-suitcase"></i> 2</span>
                <span><i class="fas fa-tachometer-alt"></i> Auto</span>
            </div>
            <div class="car-price">$35/day</div>
            <a href="#" class="btn" style="padding: 8px 20px; font-size: 0.9rem;">Book Now <i class="fas fa-arrow-right"></i></a>
        </div>
        
        <div class="car-card slide-up">
            <img src="https://images.unsplash.com/photo-1494976388901-7509ad593e19?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1169&q=80" alt="SUV">
            <h3>SUV</h3>
            <div class="car-details">
                <span><i class="fas fa-users"></i> 7</span>
                <span><i class="fas fa-suitcase"></i> 4</span>
                <span><i class="fas fa-tachometer-alt"></i> Auto</span>
            </div>
            <div class="car-price">$65/day</div>
            <a href="#" class="btn" style="padding: 8px 20px; font-size: 0.9rem;">Book Now <i class="fas fa-arrow-right"></i></a>
        </div>
        
        <div class="car-card slide-up">
            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Luxury Car">
            <h3>Luxury Class</h3>
            <div class="car-details">
                <span><i class="fas fa-users"></i> 4</span>
                <span><i class="fas fa-suitcase"></i> 3</span>
                <span><i class="fas fa-tachometer-alt"></i> Auto</span>
            </div>
            <div class="car-price">$120/day</div>
            <a href="#" class="btn" style="padding: 8px 20px; font-size: 0.9rem;">Book Now <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
    
    <section class="contact" id="contact">
        <div class="section-title">
            <h2>Contact Us</h2>
            <p>Have questions? Get in touch with our team</p>
        </div>
        
        <div class="contact-form slide-up">
            <form id="contactForm">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" required></textarea>
                </div>
                <button type="submit" class="btn">Send Message <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </section>
    
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About Us</h3>
                <p>Providing quality car rental services since 2010. We're committed to your satisfaction and safety on the road.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="#">Home</a>
                <a href="#about">About</a>
                <a href="#cars">Services</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Rental St, City</p>
                <p><i class="fas fa-phone"></i> (123) 456-7890</p>
                <p><i class="fas fa-envelope"></i> info@carbooking.com</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2023 CarBooking. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        // Mobile menu toggle
        document.querySelector(".menu-toggle").addEventListener("click", function() {
            document.querySelector(".nav-links").classList.toggle("active");
            this.querySelector("i").classList.toggle("fa-times");
        });
        
        // Navbar scroll effect
        window.addEventListener("scroll", function() {
            const navbar = document.getElementById("navbar");
            if (window.scrollY > 50) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                if (document.querySelector(".nav-links").classList.contains("active")) {
                    document.querySelector(".nav-links").classList.remove("active");
                    document.querySelector(".menu-toggle i").classList.remove("fa-times");
                }
            });
        });
        
        // Quick book button
        document.getElementById("quickBookBtn").addEventListener("click", function() {
            window.location.href = "users/login.php";
        });
        
        // Form submission
        document.getElementById("contactForm").addEventListener("submit", function(e) {
            e.preventDefault();
            alert("Thank you for your message! We'll get back to you soon.");
            this.reset();
        });
        
        // Animation on scroll
        const animateOnScroll = function() {
            const elements = document.querySelectorAll('.slide-up');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;
                
                if (elementPosition < screenPosition) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        };
        
        // Set initial state for animated elements
        document.querySelectorAll('.slide-up').forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(50px)';
            element.style.transition = 'all 0.8s ease-out';
        });
        
        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
    </script>
</body>
</html>