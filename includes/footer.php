<footer class="travel-footer">
<div class="footer-div"> 
<div class="contact-section-container">
   
        
        <div class="contact-item-footer location-section">
            <h3 class="footer-title">Location</h3>
            <div class="details-group">
                <div class="icon-circle">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="text-details">
                    <p class="company-name">Devraj Travels</p>
                    <p class="address">
                        Pune
                    </p>
                </div>
            </div>
        </div>
        
        <div class="contact-item-footer contact-details-section">
            <h3 class="footer-title">Contact Us</h3>
            <div class="details-group">
                <div class="icon-circle">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div class="text-details">
                    <p class="email-text">booking@Devrajtravels.com</p>
                    <p class="phone-text">+91 9922624357</p>
                  
                </div>
            </div>
        </div>

        <div class="contact-item-footer booking-button-section">
            <a href="https://wa.me/919922624357" target="_blank" class="text-light text-decoration-none booking-button">BOOKING NOW</a>
        </div>

    </div>
    </div>
        <div class="footer-container">

            <div class="footer-section contact-us">
                <h3 class="section-title">CALL US NOW</h3>
                <div class="contact-item">
                    <i class="fas fa-location-dot"></i>
                    <div class="contact-details">
                        <h4>Address</h4>
                        <p>Pune</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div class="contact-details">
                        <h4>Email</h4>
                        <p>booking@Devrajtravels.com</p>
                    </div>
                </div>
                <div class="contact-item call-us-numbers">
                    <i class="fas fa-phone"></i>
                    <div class="contact-details">
                        <h4>Call Us</h4>
                        <p>+91 9922624357</p>
                       
                    </div>
                </div>
            </div>

            <div class="footer-section routes">
                <h3 class="section-title">Services</h3>
                <ul>
                    <li><a href="13-seater-tempotraveller-hire-in-pune.php"><i class="fas fa-car"></i> 13 Seater Tempo Traveller On Rent In Pune</a></li>
                    <li><a href="17-seater-tempotraveller-hire-in-pune.php"><i class="fas fa-car"></i> 17 Seater Tempo Traveller On Rent In Pune</a></li>
                    <li><a href="45-seater-bus-on-rent-in-pune.php"><i class="fas fa-car"></i> 45 Seater Bus on Rent in Pune In Pune</a></li>
                    <li><a href="50-Seater-Bus-Rent-in-Pune.php"><i class="fas fa-car"></i> 50 Seater Bus on Rent in Pune In Pune</a></li>
                    <li><a href="pune-to-kolhapur-tempo-traveller.php"><i class="fas fa-car"></i> Pune to Kolhapur Tempo Traveller</a></li>
                    <li><a href="Pune-to-Alibaug-Tempo-Traveller.php"><i class="fas fa-car"></i> Pune to Alibaug Tempo Traveller</a></li>


                 
                </ul>
            </div>

            <div class="footer-section routes">
                <h3 class="section-title">Services</h3> <ul>
                    
                    <li><a href="20-seater-tempotraveller-hire-in-pune.php"><i class="fas fa-car"></i> 20 Seater Tempo Traveller On Rent In Pune</a></li>
                    <li><a href="25-seater-tempotraveller-hire-in-pune.php"><i class="fas fa-car"></i> 25 Seater Tempo Traveller On Rent In Pune</a></li>
                    <li><a href="force-urbania-on-rent.php"><i class="fas fa-car"></i> Force urbania on rent in pune</a></li>
                    <li><a href="pune-to-mumbai-cab.php"><i class="fas fa-car"></i> Pune To Mumbai Cab</a></li>
                    <li><a href="car-rental-service-in-pune.php"><i class="fas fa-car"></i> Car Rental Service In Pune</a></li>



                </ul>
            </div>

          

        </div>
        <a href="tel:+919922624357" class="float-button phone"><i class="fas fa-phone-alt"></i></a>
<a  href="https://wa.me/919922624357" class="float-button whatsapp"><i class="fab fa-whatsapp"></i></a>

    </footer>
    <script>
    const toggle = document.getElementById("menu-toggle");
    const navLinks = document.getElementById("nav-links");

    toggle.addEventListener("click", () => {
      toggle.classList.toggle("active");
      navLinks.classList.toggle("active");
    });
    const dropdownToggle = document.querySelector(".dropdown");
const dropdownMenu = document.querySelector(".dropdown-menu");
if(dropdownToggle){
dropdownToggle.addEventListener("click", (e) => {
  // Only apply this behavior on mobile
  if (window.innerWidth <= 768) {
    e.stopPropagation(); // prevent unwanted bubbling
    dropdownMenu.classList.toggle("open");
  }
});}
        let index = 0;
        const slides = document.getElementById('slides');
        const total = document.querySelectorAll('.slide').length;
        function moveSlide() {
            index = (index + 1) % total;
            slides.style.transform = `translateX(-${index * 100}%)`;
        }
        setInterval(moveSlide, 4000);

        // 💬 Testimonials (3 at a time)
        const container = document.getElementById("testimonialContainer");
        const cards = document.querySelectorAll(".testimonial-card");
        const dotsContainer = document.getElementById("dots");
        const cardsPerSlide = 3;
        let currentIndex = 0;
        const totalSlides = Math.ceil(cards.length / cardsPerSlide);

        // Create dots
        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement("div");
            dot.classList.add("dot");
            dot.addEventListener("click", () => showSlide(i));
            dotsContainer.appendChild(dot);
        }
        const dots = document.querySelectorAll(".dot");
        dots[0].classList.add("active");

        function showSlide(index) {
            currentIndex = index;
            container.style.transform = `translateX(-${index * 100}%)`;
            dots.forEach(dot => dot.classList.remove("active"));
            dots[index].classList.add("active");
        }

        setInterval(() => {
            currentIndex = (currentIndex + 1) % totalSlides;
            showSlide(currentIndex);
        }, 5000);
    </script>
</body>

</html>