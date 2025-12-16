<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Q BUS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="style.css">
</head>
<body data-bs-spy="scroll" data-bs-target=".navbar" data-bs-offset="50">



 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
   <script src="script.js"></script> 
   <script>
     AOS.init({
       duration: 1200,
       once: true
     });
   </script>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="#home" >Q Bus</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link fw-bold" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link fw-bold" href="#book">Book</a></li>
        <li class="nav-item"><a class="nav-link fw-bold" href="#offers">Offers</a></li>
        <li class="nav-item"><a class="nav-link fw-bold" href="#feedback">Feedback</a></li>
        <li class="nav-item"><a class="nav-link fw-bold" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>
  

<!-- Hero Section -->
<section id="home" class="text-center text-white d-flex align-items-center" style="height:100vh; background:url('assets/bus\ 2.jpg') center/cover no-repeat;">
  <div class="container">
    <h1 class="fw-bold display-4 " data-aos="fade-down">Book Your Bus Tickets</h1>
    <p class="lead mb-4  fw-bold" data-aos="fade-up" data-aos-delay="200">Fast • Safe • Affordable</p>
    <a href="#book" class="btn btn-danger btn-lg btn-animate" data-aos="zoom-in" data-aos-delay="400">Search Buses</a>
  </div>
</section>


<!-- Bus Results -->
<section id="book" class="py-5">
  <div class="container">
    <h2 class="mb-4 fw-bold text-center">Available Buses</h2>
    <div class="row g-4">
      <!-- Bus Card 1 -->
      <div class="col-md-4">
        <div class="card bus-card p-3">
          <h5 class="fw-bold">KPN Travels</h5>
          <p>Departure: 9:00 AM | Arrival: 2:00 PM</p>
          <p>Seats Available: 15</p>
          <span class="price-badge">₹ 650</span>
          <button class="btn btn-primary w-100 mt-3" data-bs-toggle="modal" data-bs-target="#bookingModal">Book Now</button>
        </div>
      </div>
      <!-- Bus Card 2 -->
      <div class="col-md-4">
        <div class="card bus-card p-3">
          <h5 class="fw-bold">SRS Travels</h5>
          <p>Departure: 10:30 AM | Arrival: 3:30 PM</p>
          <p>Seats Available: 20</p>
          <span class="price-badge">₹ 720</span>
          <button class="btn btn-primary w-100 mt-3" data-bs-toggle="modal" data-bs-target="#bookingModal">Book Now</button>
        </div>
      </div>
      <!-- Bus Card 3 -->
      <div class="col-md-4">
        <div class="card bus-card p-3">
          <h5 class="fw-bold">GreenLine Travels</h5>
          <p>Departure: 11:00 AM | Arrival: 4:30 PM</p>
          <p>Seats Available: 10</p>
          <span class="price-badge">₹ 800</span>
          <button class="btn btn-primary w-100 mt-3" data-bs-toggle="modal" data-bs-target="#bookingModal">Book Now</button>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Booking Modal Trigger -->


<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow-lg border-0 rounded-4">
      <div class="modal-header bg-primary text-white rounded-top-4">
        <h5 class="modal-title" id="bookingModalLabel">Book Your Ticket</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form class="row g-3 p-3 needs-validation" action="index.php" method="POST" novalidate>

        <!-- From -->
        <div class="col-md-6">
          <label for="from" class="form-label">From</label>
         <input type="text" class="form-control" name="from_city" id="from" required>
          <div class="invalid-feedback">Please enter departure city</div>
        </div>
        
        <!-- To -->
        <div class="col-md-6">
          <label for="to" class="form-label">To</label>
          <input type="text" class="form-control" name="to_city" id="to" required>
          <div class="invalid-feedback">Please enter destination city</div>
        </div>

        <!-- Date -->
        <div class="col-md-6">
          <label for="date" class="form-label">Journey Date</label>
         <input type="date" class="form-control" name="journey_date" id="date" required>
          <div class="invalid-feedback">Select a journey date</div>
        </div>

        <!-- Seats -->
        <div class="col-md-6">
          <label for="seats" class="form-label">Seats</label>
         <input type="number" class="form-control" name="seats" id="seats" min="1" max="10" value="1" required>
          <div class="invalid-feedback">Enter seat count (1-10)</div>
        </div>

        <!-- Passenger Name -->
        <div class="col-md-6">
          <label for="name" class="form-label">Passenger Name</label>
          <input type="text" class="form-control" name="passenger_name" id="name" required>
        </div>

        <!-- Contact Number -->
        <div class="col-md-6">
          <label for="phone" class="form-label">Contact Number</label>
          <input type="tel" class="form-control" name="phone" id="phone" required>
        </div>

        <!-- gmail -->
        <div class="col-md-6">
          <label for="email" class="form-label">Gmail</label>
          <input type="email" class="form-control" name="email" id="email" required>
        </div>

        <!-- Footer -->
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success" name="confirm">Confirm Booking</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!------offers---->
<section id="offers" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Exclusive Offers & Discounts</h2>
    <div class="row g-4">

      <!-- Offer 1 -->
      <div class="col-md-4">
        <div class="card shadow-lg border-0 offer-card h-100">
          <div class="card-body text-center p-4">
            <span class="badge bg-danger px-3 py-2 mb-3 rounded-pill">50% OFF</span>
            <h5 class="card-title fw-bold">Student Special</h5>
            <p class="card-text">Get flat 50% off on all routes for students. Valid ID required.</p>
            <button class="btn btn-outline-danger btn-sm">Book Now</button>
          </div>
        </div>
      </div>

      <!-- Offer 2 -->
      <div class="col-md-4">
        <div class="card shadow-lg border-0 offer-card h-100">
          <div class="card-body text-center p-4">
            <span class="badge bg-success px-3 py-2 mb-3 rounded-pill">Save ₹200</span>
            <h5 class="card-title fw-bold">Weekend Bonanza</h5>
            <p class="card-text">Book tickets on Friday–Sunday and save ₹200 instantly.</p>
            <button class="btn btn-outline-success btn-sm">Grab Offer</button>
          </div>
        </div>
      </div>

      <!-- Offer 3 -->
      <div class="col-md-4">
        <div class="card shadow-lg border-0 offer-card h-100">
          <div class="card-body text-center p-4">
            <span class="badge bg-primary px-3 py-2 mb-3 rounded-pill">20% Cashback</span>
            <h5 class="card-title fw-bold">First Time Users</h5>
            <p class="card-text">Sign up & book your first trip to get 20% cashback.</p>
            <button class="btn btn-outline-primary btn-sm">Sign Up & Save</button>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



<!----Feedback------>
<section id="feedback" class="py-5 bg-light"> 
  <div class="container"> 
    <h2 class="text-center mb-5">What Our Customers Say</h2>
     <div class="row g-4"> 
      
      <!-- Card 1 --> 
      <div class="col-md-4">
         <div class="card h-100 shadow-lg feedback-card"> 
          <div class="card-body text-center"> 
            <img src="assets/ramesh.jpg" class="rounded-circle mb-3" alt="customer1"> 
            <h5 class="card-title">Ramesh Kumar</h5> 
            <p class="card-text">"The bus was clean and comfortable. Booking was super easy and quick!"</p>
            <div class="text-warning"> ⭐⭐⭐⭐⭐
               </div>
               </div> 
              </div> 
            </div> 
            <!-- Card 2 -->
              <div class="col-md-4">
                 <div class="card h-100 shadow-lg feedback-card"> 
                  <div class="card-body text-center"> 
                    <img src="assets/priya.png" class="rounded-circle mb-3" alt="customer2"> 
                    <h5 class="card-title">Priya Sharma</h5> 
                    <p class="card-text">"Amazing experience! The booking system was very smooth and fast."</p> 
                    <div class="text-warning"> ⭐⭐⭐⭐☆ 
                    </div> 
                  </div> 
                </div> 
              </div> 
              
              <!-- Card 3 --> 
               <div class="col-md-4"> 
                <div class="card h-100 shadow-lg feedback-card"> 
                  <div class="card-body text-center"> 
                    <img src="assets/arjun.jpg" class="rounded-circle mb-3" alt="customer3"> 
                    <h5 class="card-title">Arjun Patel</h5> 
                    <p class="card-text">"Affordable tickets and excellent customer service. Highly recommended!"</p> 
                    <div class="text-warning"> ⭐⭐⭐⭐⭐
                  </div> 
                </div> 
              </div> 
            </div> 
          </div> 
        </div>
 </section>

 <!------FAQ------>
  <section id="faq" class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center fw-bold mb-4">Frequently Asked Questions</h2>
    <div class="accordion" id="faqAccordion">

      <div class="accordion-item">
        <h2 class="accordion-header" id="faqOne">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
            How do I cancel my booking?
          </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            You can cancel anytime before departure in the "My Bookings" section. Refunds are processed within 3–5 days.
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h2 class="accordion-header" id="faqTwo">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
            Can I change my journey date?
          </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes, you can reschedule your booking up to 24 hours before departure.
          </div>
        </div>
      </div>

      <div class="accordion-item">
        <h2 class="accordion-header" id="faqThree">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
            What documents are required while traveling?
          </button>
        </h2>
        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Carry a valid government-issued ID and your e-ticket (SMS or PDF).
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Contact Section -->
<section id="contact" class="py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-4">Contact Us</h2>
    <div class="row g-4">
      <!-- Contact Form -->
      <div class="col-lg-7">
        <div class="contact-card">
          <h4 class="mb-4 fw-bold">Send us a Message</h4>
          <form>
            <div class="row g-3">
              <div class="col-md-6">
                <input type="text" class="form-control" placeholder="Your Name" required>
              </div>
              <div class="col-md-6">
                <input type="email" class="form-control" placeholder="Your Email" required>
              </div>
              <div class="col-12">
                <input type="text" class="form-control" placeholder="Subject" required>
              </div>
              <div class="col-12">
                <textarea class="form-control" rows="5" placeholder="Your Message" required></textarea>
              </div>
            </div>
            <div class="mt-3 d-grid">
              <button class="btn btn-danger btn-lg">Send Message</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="col-lg-5">
        <div class="contact-card">
          <h4 class="mb-4 fw-bold">Contact Information</h4>
          <p><strong>Address:</strong> 123 Main Street, Chennai, India</p>
          <p><strong>Phone:</strong> +91 98765 43210</p>
          <p><strong>Email:</strong> support@qbus.com</p>
          <hr>
          <h5 class="fw-bold mb-3">Find us on Map</h5>
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.478257524679!2d80.27071801533455!3d13.082680290783522!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a5265e0b1a2b9a5%3A0x2c3c0d1c1e6af7db!2sChennai%2C%20Tamil%20Nadu%2C%20India!5e0!3m2!1sen!2sin!4v1611733422123!5m2!1sen!2sin" 
            width="100%" height="250" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="text-center text-white p-4" style="background:#111;" data-aos="fade-up">
  <div class="container">
    <div class="row">

      <!-- Brand / About -->
      <div class="col-lg-4 col-md-6 mb-4">
        <p class="mb-0">© 2025 Q Bus. All Rights Reserved.</p>
        <p>Fast, secure & reliable bus booking platform. Travel made easy with comfort and safety.</p>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6 mb-4">
        <h5 class="fw-bold">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#home" class="text-white text-decoration-none">Home</a></li>
          <li><a href="#book" class="text-white text-decoration-none">Bookings</a></li>
          <li><a href="#offers" class="text-white text-decoration-none">Offers</a></li>
          <li><a href="#feedback" class="text-white text-decoration-none">Feedback</a></li>
          <li><a href="#contact" class="text-white text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5 class="fw-bold">Stay Updated</h5>
        <form class="d-flex">
          <input type="email" class="form-control me-2" placeholder="Enter email" required>
          <button class="btn btn-warning">Subscribe</button>
        </form>
      </div>

      <!-- Social Media -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h5 class="fw-bold">Follow Us</h5>
        <div class="d-flex gap-3">
          <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-white fs-4"><i class="bi bi-twitter"></i></a>
          <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-white fs-4"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>

    </div>
    <hr class="border-light">
    <p class="text-center mb-0">&copy; 2025 Q Bus. All Rights Reserved.</p>
  </div>
</footer>


<?php
    if(isset($_POST['confirm']))
      {

    $from_city = $_POST['from_city'];
    $to_city = $_POST['to_city'];
    $journey_date = $_POST['journey_date'];
    $seats = $_POST['seats'];
    $passenger_name = $_POST['passenger_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    
    


    $servername = "localhost";
    $username = "u913997673_vishnu";
    $password = "Ko%a/2klklcoj]@o";
    $dbname = "u913997673_vishnu";

    $conn = new mysqli($servername,$username,$password,$dbname);


    if ($conn->connect_error) {
      die("Connection failed:".$conn->connect_error);
    }

    $sql = "INSERT INTO bookings(from_city,to_city,journey_date,seats,passenger_name,phone,email)VALUES('".$from_city."','".$to_city."','".$journey_date."','".$seats."','".$passenger_name."','".$phone."','".$email."')";

    if ($conn->query($sql)===TRUE) {
      echo "<script>alert('Booking Confirmed!');</script>";
    } 
    
     else {
      echo "Error:".$sql."<br>".$conn->error;
    }

     // Send Email
          $to = $email;
          $subject = "Your Bus Booking Confirmation";
          $message = "Hello $passenger_name,\n\nThank you for booking with us!\n\n".
                     "Name: $passenger_name\nEmail: $email\nPhone: $phone\nFrom_city:$from_city\nTo_city:$to_city\nSeats: $seats\njourney_date: $journey_date\n\n".
                     "We will contact you soon.\n\nRegards,\nQBus Team";

          $headers = "From: no-reply@vishnu.techmerise.com";

          if (mail($to, $subject, $message, $headers)) {
              echo "<script>alert('Confirmation email sent to $email');</script>";
          } else {
              echo "<script>alert('Failed to send confirmation email');</script>";
          }
          


    $conn->close();
  
  }
?>




</body>
</html>
