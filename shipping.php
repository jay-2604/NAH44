<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>shipping - NAH44</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap (already used in navbar.php, but safe to include here) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome (optional if not already loaded) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Your main stylesheet -->
  <link href="css/style.css" rel="stylesheet">
  
  <link href="css/footer.css" rel="stylesheet">

  <style>
    /* Small adjustments specifically for shipping page */
    .shipping-hero {
      background: #23272b;
      color: #fff;
      padding: 44px 0;
      text-align: center;
    }
    .shipping-hero h1 { font-size: 48px; margin: 0 0 8px; font-weight:700; letter-spacing:0.6px; }
    .shipping-hero p { color: rgba(255,255,255,0.85); margin:0; font-size:16px; }

    body { background:#fff; color:#1f2937; }
    .shipping-section { padding-top:120px; padding-bottom:80px; }
    .shipping-section h1, .shipping-section h2, .shipping-section h3 {
      font-weight:700; color:#111827;
      margin-top:48px;
      margin-bottom:16px;
    }
    .shipping-section h1 { font-size:2rem; }
    .shipping-section h2 { font-size:1.4rem; }
    .shipping-section h3 { font-size:1.25rem; }
    .shipping-section p {
      color:#4b5563;
      line-height:1.7;
      margin-bottom:1rem;
    }
    .shipping-section ul { margin-left:20px; }
    .shipping-section li { color:#4b5563; margin-bottom:0.5rem; }

   
  </style>
</head>
<body>

<!-- Hero / Title -->
<section class="shipping-hero">
  <div class="container">
    <h1>Shipping</h1>
    
  </div>
</section>


<section class="shipping-section">
  <div class="container">

  <p>We will ship the order within 6 hrs of order confirmation, The delivery is usually by Delhivery, Shadowfax or bluedart. The courier company takes about 3 days for delivery. The Delivery is free of cost from NAH44.</p>
    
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