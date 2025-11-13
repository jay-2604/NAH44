<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Contact - NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap (already used in navbar.php, but safe to include here) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome (optional if not already loaded) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Your main stylesheet -->
  <link href="css/style.css" rel="stylesheet">
  
  <link href="css/footer.css" rel="stylesheet">

  <style>
    /* Small adjustments specifically for Reseller page */
    .Reseller-hero {
      background: #23272b;
      color: #fff;
      padding: 44px 0;
      text-align: center;
    }
    .Reseller-hero h1 { font-size: 48px; margin: 0 0 8px; font-weight:700; letter-spacing:0.6px; }
    .Reseller-hero p { color: rgba(255,255,255,0.85); margin:0; font-size:16px; }

    body { background:#fff; color:#1f2937; }
    .Reseller-section { padding-top:120px; padding-bottom:80px; }
    

    .contact-section {
      background: #f9fafb;
      padding: 80px 0 60px;
    }
    .contact-card {
      background: #fff;
      border-radius: 18px;
      padding: 50px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.08);
      overflow: hidden;
      position: relative;
    }
    .contact-card::before {
      content: "";
      position: absolute;
      left: -50px; top: 0;
      width: 200%; height: 200%;
      background: repeating-linear-gradient(
        -45deg,
        #ffd400 0 50px,
        transparent 50px 100px
      );
      opacity: 0.2;
      z-index: 0;
    }
    .contact-inner { position: relative; z-index: 1; }
    .contact-img {
      border-radius: 10px;
      box-shadow: 0 8px 22px rgba(2,6,23,0.12);
      width: 100%;
      height: auto;
    }
    .contact-title {
      font-size: 36px; font-weight: 700; color: #1f2937;
      margin-bottom: 20px;
    }
    .contact-text {
      font-size: 1.05rem;
      color: #475569;
      line-height: 1.8;
      margin-bottom: 28px;
    }
    .join-btn {
      background-color: #ffd400; border: none; color: #111827;
      font-weight: 600; padding: 12px 32px;
      border-radius: 50px; transition: all 0.25s ease;
      box-shadow: 0 4px 12px rgba(255,212,0,0.25);
    }
    .join-btn:hover {
      background-color: #ffce00; transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(255,212,0,0.35);
    }

    /* --- Contact form section --- */
    .contact-form-section {
      padding: 60px 0 100px;
      background: #fff;
    }
    .contact-form-card {
      background: #fff;
      border-radius: 12px;
      border: 1px solid rgba(0,0,0,0.05);
      box-shadow: 0 4px 14px rgba(0,0,0,0.04);
      padding: 40px 50px;
    }
    .form-control, .form-select {
      border-radius: 8px;
      padding: 14px 18px;
      font-size: 0.95rem;
    }
    .form-control:focus, .form-select:focus {
      box-shadow: none;
      border-color: #ffd400;
    }
    .form-check-input:checked {
      background-color: #ffd400; border-color: #ffd400;
    }
    .send-btn {
      background-color: #ffd400; border: none;
      color: #111827; font-weight: 600;
      padding: 12px 38px; border-radius: 12px;
      transition: 0.25s;
    }
    .send-btn:hover {
      background-color: #ffcd00; transform: translateY(-2px);
    }
    .whatsapp-btn {
      display: inline-flex; align-items: center; justify-content: center;
      gap: 8px; border: 2px solid #111; border-radius: 10px;
      padding: 10px 26px; font-weight: 600; color: #111;
      background: transparent; transition: 0.25s;
    }
    .whatsapp-btn:hover { background: #25D366; color: #fff; border-color: #25D366; }

    .contact-info h5 {
      font-weight: 700; margin-top: 20px;
    }
    .contact-info p {
      margin-bottom: 8px; color: #475569;
    }
    .social-links a {
      display: inline-block;
      margin-right: 12px;
      color: #4b5563;
      font-size: 1.2rem;
    }
    .social-links a:hover { color: #ffd400; }

    @media (max-width: 991px) {
      .contact-card { padding: 30px; }
      .contact-title { font-size: 28px; text-align: center; }
      .contact-text { text-align: center; }
      .join-btn { display: block; margin: 0 auto; }
      .contact-form-card { padding: 30px 25px; }
    }
   
  </style>
</head>
<body>

<!-- Hero / Title -->
<section class="Reseller-hero">
  <div class="container">
    <h1>Contact</h1>
    
  </div>
</section>

<!-- Top “Let’s Talk” Section -->
<section class="contact-section">
  <div class="container">
    <div class="contact-card">
      <div class="contact-inner">
        <div class="row align-items-center gy-4">
          <!-- Left: Image -->
          <div class="col-lg-6">
            <img src="images/contact-poster.jpg" alt="Scan code to contact vehicle owner" class="contact-img">
          </div>

          <!-- Right: Text -->
          <div class="col-lg-6">
            <h2 class="contact-title">Let’s Talk</h2>
            <p class="contact-text">
              We would love to make our Streets Safer and quieter for all.
              Started in 2020 with an idea of a simple solution — how to contact a vehicle owner
              in case of need. While on this journey, we realized there’s more to be done on the streets.
              One important message — please don’t give us wrong feedback, we have a habit of updating them :p
            </p>
            <a href="https://wa.me/919032677853" class="btn join-btn">
              Join Us
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Form + Info -->
<section class="contact-form-section">
  <div class="container">
    <div class="row g-4 align-items-start">

      <!-- Left Column: Form -->
      <div class="col-lg-8">
        <div class="contact-form-card">
          <form action="send_mail.php" method="POST">
            <div class="row g-3">
              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
              </div>
              <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
              </div>
              <div class="col-md-4">
                <input type="text" class="form-control" value="India +91" readonly>
              </div>
              <div class="col-md-4">
                <input type="text" name="phone" class="form-control" placeholder="Phone" required>
              </div>
              <div class="col-md-4">
                <select name="subject" class="form-select">
                  <option>General Question</option>
                  <option>Complain</option>
                  <option>Feedback</option>
                  <option>Job / Career</option>
                  <option>Legal</option>
                  <option>Investment</option>
                </select>
              </div>
              <div class="col-12">
                <textarea name="message" class="form-control" rows="4" placeholder="Your Message"></textarea>
              </div>
              <div class="col-md-6">
                <!-- Google reCAPTCHA placeholder -->
                <div class="form-control py-2 text-center">
                  <p style="margin:0;">[ reCAPTCHA placeholder ]</p>
                </div>
              </div>
              <div class="col-12 mt-2">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="termsCheck" required>
                  <label class="form-check-label" for="termsCheck">
                    I agree to the <a href="terms.php" class="text-primary">Terms & Conditions</a>
                  </label>
                </div>
                <p class="small mt-2 mb-3 text-muted">
                  We will not spam or bother you, we may contact you for any further questions.
                </p>
              </div>
              <div class="col-md-6">
                <button type="submit" class="btn send-btn w-100">Send Message</button>
              </div>
              <div class="col-md-6 d-flex align-items-center justify-content-md-end">
                <a href="https://wa.me/919032677853" class="whatsapp-btn">
                  <i class="fa-brands fa-whatsapp"></i> WhatsApp us
                </a>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Right Column: Contact Info -->
      <div class="col-lg-4">
        <div class="contact-info ps-lg-4">
          <h5><i class="fa-solid fa-location-dot text-warning me-2"></i>Address</h5>
          <p>9-1-125/124 ,Kattedan, Rajendrangar ,Laxmi Guda ,Hyderabad ,Rangareddy ,Telangana ,500077 .</p>

          <h5><i class="fa-solid fa-phone text-warning me-2"></i>Phone</h5>
          <p>+91 9032 6778 53</p>
          <p><i class="fa-brands fa-whatsapp text-success me-1"></i> +91 9032 6778 53</p>
          <p>For Business: +91 9032 6778 53</p>

          <h5><i class="fa-solid fa-envelope text-warning me-2"></i>E-mail</h5>
          <p><a href="mailto:Info@nah44.com" class="text-dark text-decoration-none">Info@nah44.com</a></p>

          <h5 class="mt-4">Follow Us</h5>
          <div class="social-links">
            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-twitter"></i></a>
            <a href="#"><i class="fa-brands fa-youtube"></i></a>
            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<a href="https://wa.me/919032677853" class="float-wa" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
  <i class="fa-brands fa-whatsapp"></i>
</a>

<?php include 'footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>
</html>